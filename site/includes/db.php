<?php
/* ============================================================
   ARGOLINK — Data layer
   Driver ganda: MySQL (PDO) bila tersedia, atau JSON fallback
   (folder data/) bila MySQL belum dikonfigurasi / down.
   API yang sama untuk kedua mode:
     data_all($t)  data_one($t, $slug)  data_where($t, $field, $val)
     data_search_services($q)  kbli_search($q, $sec, $limit)
     setting($k)  settings_all()
   ============================================================ */
require_once __DIR__ . '/config.php';

$GLOBALS['ARGO_DB'] = null;        // PDO|null
$GLOBALS['ARGO_MODE'] = 'json';
$GLOBALS['ARGO_JSON'] = [];        // cache JSON per tabel

function db_mode(): string { return $GLOBALS['ARGO_MODE']; }

function db_init(): void {
    if (!DB_FALLBACK_JSON && !function_exists('fatal_db')) { /* noop */ }
    try {
        $dsn = 'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4';
        $pdo = new PDO($dsn, DB_USER, DB_PASS, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            PDO::ATTR_TIMEOUT => 3,
        ]);
        $pdo->query('SELECT 1');
        $GLOBALS['ARGO_DB'] = $pdo;
        $GLOBALS['ARGO_MODE'] = 'mysql';
    } catch (Throwable $e) {
        $GLOBALS['ARGO_DB'] = null;
        $GLOBALS['ARGO_MODE'] = 'json';
    }
}

function json_table(string $t): array {
    if (isset($GLOBALS['ARGO_JSON'][$t])) return $GLOBALS['ARGO_JSON'][$t];
    /* services: mode JSON memakai index slim (data/services.json) untuk daftar;
       detail per-slug dibaca via file data/services/<slug>.json (lihat data_one) */
    $f = dirname(__DIR__) . '/data/' . $t . '.json';
    if (!is_file($f)) { $GLOBALS['ARGO_JSON'][$t] = []; return []; }
    $raw = file_get_contents($f);
    $GLOBALS['ARGO_JSON'][$t] = json_decode($raw, true) ?: [];
    return $GLOBALS['ARGO_JSON'][$t];
}

/* ---------- API publik ---------- */
function data_all(string $t): array {
    if ($GLOBALS['ARGO_DB']) {
        $table = safe_table($t);
        return $GLOBALS['ARGO_DB']->query("SELECT * FROM `$table`")->fetchAll();
    }
    return json_table($t);
}
function data_one(string $t, string $slug): ?array {
    if ($t === 'services' && !$GLOBALS['ARGO_DB']) {
        $f = dirname(__DIR__) . '/data/services/' . preg_replace('/[^a-z0-9\-]/', '', $slug) . '.json';
        if (is_file($f)) { $r = json_decode(file_get_contents($f), true); return is_array($r) ? $r : null; }
        return null;
    }
    if ($GLOBALS['ARGO_DB']) {
        $table = safe_table($t);
        $st = $GLOBALS['ARGO_DB']->prepare("SELECT * FROM `$table` WHERE slug=? LIMIT 1");
        $st->execute([$slug]);
        $r = $st->fetch();
        return $r ?: null;
    }
    foreach (json_table($t) as $r) if (($r['slug'] ?? '') === $slug) return $r;
    return null;
}
function data_where(string $t, string $field, string $val, string $orderBy = 'id'): array {
    $field = preg_replace('/[^a-z0-9_]/', '', $field);
    $orderBy = preg_replace('/[^a-z0-9_]/', '', $orderBy);
    if ($GLOBALS['ARGO_DB']) {
        $table = safe_table($t);
        $st = $GLOBALS['ARGO_DB']->prepare("SELECT * FROM `$table` WHERE `$field`=? ORDER BY `$orderBy`");
        $st->execute([$val]);
        return $st->fetchAll();
    }
    $out = array_values(array_filter(json_table($t), fn($r) => ($r[$field] ?? '') === $val));
    usort($out, fn($a, $b) => strcmp((string)($a[$orderBy] ?? ''), (string)($b[$orderBy] ?? '')));
    return $out;
}
function data_count(string $t): int {
    if ($GLOBALS['ARGO_DB']) { $table = safe_table($t); return (int)$GLOBALS['ARGO_DB']->query("SELECT COUNT(*) c FROM `$table`")->fetch()['c']; }
    return count(json_table($t));
}
function data_search_services(string $q, int $limit = 60): array {
    $q = trim($q); if ($q === '') return [];
    if ($GLOBALS['ARGO_DB']) {
        $st = $GLOBALS['ARGO_DB']->prepare(
            "SELECT * FROM services WHERE title LIKE ? OR category LIKE ? OR summary LIKE ? ORDER BY price_num>0 DESC, id LIMIT " . (int)$limit);
        $like = '%' . $q . '%';
        $st->execute([$like, $like, $like]);
        return $st->fetchAll();
    }
    $ql = mb_strtolower($q); $out = [];
    foreach (json_table('services') as $r) {
        if (mb_stristr($r['title'] ?? '', $ql) || mb_stristr($r['category'] ?? '', $ql) || mb_stristr($r['summary'] ?? '', $ql)) {
            $out[] = $r; if (count($out) >= $limit) break;
        }
    }
    return $out;
}
function kbli_search(?string $q, ?string $sec, int $limit = 120): array {
    $rows = data_all('kbli');
    $ql = $q !== null ? mb_strtolower(trim($q)) : null;
    $out = [];
    foreach ($rows as $r) {
        if ($sec && $sec !== 'Semua' && ($r['section'] ?? '') !== $sec) continue;
        if ($ql !== null && $ql !== '') {
            $hay = mb_strtolower($r['kode'] . ' ' . $r['judul'] . ' ' . ($r['keywords'] ?? ''));
            if (mb_strpos($hay, $ql) === false) continue;
        }
        $out[] = $r; if (count($out) >= $limit) break;
    }
    return $out;
}
function kbli_one(string $kodeOrSlug): ?array {
    if ($GLOBALS['ARGO_DB']) {
        $st = $GLOBALS['ARGO_DB']->prepare("SELECT * FROM kbli WHERE kode=? OR slug=? LIMIT 1");
        $st->execute([$kodeOrSlug, $kodeOrSlug]);
        $r = $st->fetch(); return $r ?: null;
    }
    foreach (json_table('kbli') as $r) if ($r['kode'] === $kodeOrSlug || $r['slug'] === $kodeOrSlug) return $r;
    return null;
}
function kbli_sections(): array {
    $secs = [];
    foreach (data_all('kbli') as $r) $secs[$r['section']] = ($secs[$r['section']] ?? 0) + 1;
    ksort($secs); return $secs;
}
function kbli_neighbors(string $kode): array {
    $rows = data_all('kbli'); $prev = null; $next = null; $i = null;
    foreach ($rows as $k => $r) if ($r['kode'] === $kode) { $i = $k; break; }
    if ($i === null) return [null, null];
    return [$rows[$i - 1] ?? null, $rows[$i + 1] ?? null];
}
function service_categories(): array {
    $cats = [];
    foreach (data_all('services') as $r) {
        $c = $r['category'] ?: 'Layanan Umum';
        if (!isset($cats[$c])) $cats[$c] = ['name' => $c, 'n' => 0];
        $cats[$c]['n']++;
    }
    uasort($cats, fn($a, $b) => $b['n'] <=> $a['n']);
    return $cats;
}
function setting(string $k, string $def = ''): string {
    foreach (data_all('settings') as $r) if ($r['k'] === $k) return $r['v'];
    return $def;
}
function safe_table(string $t): string {
    if (!preg_match('/^[a-z_]+$/', $t)) throw new RuntimeException('Bad table');
    return $t;
}

db_init();
