<?php
/* ============================================================
   ARGOLINK — Data layer (FIXED v3.2.1)
   Driver ganda: MySQL (PDO) bila tersedia, atau JSON fallback
   (folder data/) bila MySQL belum dikonfigurasi / down.
   API yang sama untuk kedua mode:
     data_all($t)  data_one($t, $slug)  data_where($t, $field, $val)
     service_categories()  svc_featured()  svc_related()  svc_priced()
     svc_industri()  kbli_sections()  kbli_neighbors()  kbli_sibs()
     setting($k)
   ---
   PERBAIKAN (bug shared hosting):
   - Cache per-request: tabel besar (services ±10.9rb, kbli ±1.5rb)
     tidak lagi di-load berulang-ulang dalam satu request.
   - Query slim: listing hanya mengambil kolom yang dibutuhkan
     (menghemat ±50–100 MB memori per request dibanding SELECT *).
   - prev/next & saudara-sektor KBLI kini via query WHERE/LIMIT,
     bukan memuat seluruh tabel.
   - DB_FALLBACK_JSON = false kini dihormati (tidak lagi diam-diam
     memakai JSON bila MySQL gagal).
   ============================================================ */
require_once __DIR__ . '/config.php';

$GLOBALS['ARGO_DB'] = null;        // PDO|null
$GLOBALS['ARGO_MODE'] = 'json';
$GLOBALS['ARGO_JSON'] = [];        // cache JSON per tabel
$GLOBALS['ARGO_ROWCACHE'] = [];    // cache hasil query per request

function db_mode(): string { return $GLOBALS['ARGO_MODE']; }

function db_init(): void {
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
        if (!DB_FALLBACK_JSON) {
            /* kredensial salah & fallback dimatikan → pesan jelas, bukan putih */
            http_response_code(500);
            echo '<!DOCTYPE html><html lang="id"><meta charset="utf-8"><title>Koneksi database gagal</title>' .
                '<body style="font-family:sans-serif;max-width:640px;margin:60px auto">' .
                '<h1>Koneksi database gagal</h1><p>Situs tidak bisa terhubung ke MySQL dan mode fallback JSON dimatikan (DB_FALLBACK_JSON = false).</p>' .
                '<p>Periksa <b>DB_NAME</b>, <b>DB_USER</b>, <b>DB_PASS</b> di <code>includes/config.php</code>, ' .
                'atau set <code>DB_FALLBACK_JSON</code> ke <code>true</code> agar situs tetap jalan tanpa MySQL.</p></body></html>';
            exit;
        }
    }
}

function cached(string $k, callable $gen) {
    if (array_key_exists($k, $GLOBALS['ARGO_ROWCACHE'])) return $GLOBALS['ARGO_ROWCACHE'][$k];
    $v = $gen();
    $GLOBALS['ARGO_ROWCACHE'][$k] = $v;
    return $v;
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
/* data_all(): daftar slim per tabel (kolom secukupnya untuk listing,
   cukup ringan utk tabel besar & tersimpan di cache per-request) */
function data_all(string $t): array {
    if ($GLOBALS['ARGO_DB']) {
        return cached('all:' . $t, function () use ($t) {
            $table = safe_table($t);
            switch ($table) {
                case 'services':
                    return $GLOBALS['ARGO_DB']->query(
                        'SELECT slug,title,category,summary,price_text,price_num,duration FROM services ORDER BY id')->fetchAll();
                case 'kbli':
                    return $GLOBALS['ARGO_DB']->query(
                        'SELECT kode,slug,judul,section,keywords FROM kbli ORDER BY kode')->fetchAll();
                case 'faqs':
                    return $GLOBALS['ARGO_DB']->query(
                        'SELECT id,category,question,answer,sort FROM faqs ORDER BY sort ASC, id ASC')->fetchAll();
                default:
                    return $GLOBALS['ARGO_DB']->query("SELECT * FROM `$table`")->fetchAll();
            }
        });
    }
    return json_table($t);
}
function data_one(string $t, string $slug): ?array {
    if ($t === 'services' && !$GLOBALS['ARGO_DB']) {
        $clean = preg_replace('/[^a-z0-9\-]/', '', $slug);
        /* Detail layanan dibaca dari shard gzip (data/services-shards/<ab>.jsonl.gz).
           Satu shard = semua slug berawalan 2 huruf sama; dibaca & di-cache sesuai
           permintaan — hemat memori dibanding memuat semua detail sekaligus.
           Fallback: file per-slug lama (data/services/<slug>.json) bila ada. */
        $shardName = preg_replace('/[^a-z0-9]/', '', substr($clean, 0, 2));
        if ($shardName === '') $shardName = 'xx';
        if (!isset($GLOBALS['ARGO_SVC_SHARD'][$shardName])) {
            $GLOBALS['ARGO_SVC_SHARD'][$shardName] = [];
            $f = dirname(__DIR__) . '/data/services-shards/' . $shardName . '.jsonl.gz';
            if (is_file($f)) {
                foreach (gzfile($f) as $ln) {
                    $r = json_decode(trim($ln), true);
                    if (is_array($r) && !empty($r['slug'])) $GLOBALS['ARGO_SVC_SHARD'][$shardName][$r['slug']] = $r;
                }
            }
        }
        if (isset($GLOBALS['ARGO_SVC_SHARD'][$shardName][$clean])) return $GLOBALS['ARGO_SVC_SHARD'][$shardName][$clean];
        $f = dirname(__DIR__) . '/data/services/' . $clean . '.json'; /* fallback lama */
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
    if ($GLOBALS['ARGO_DB']) {
        return (int)cached('count:' . $t, function () use ($t) {
            $table = safe_table($t);
            return $GLOBALS['ARGO_DB']->query("SELECT COUNT(*) c FROM `$table`")->fetch()['c'];
        });
    }
    return count(json_table($t));
}
function data_search_services(string $q, int $limit = 60): array {
    $q = trim($q); if ($q === '') return [];
    $SLIM = 'slug,title,category,summary,price_text,price_num,duration';
    if ($GLOBALS['ARGO_DB']) {
        return cached('search:' . md5($q) . ':' . $limit, function () use ($q, $limit, $SLIM) {
            $st = $GLOBALS['ARGO_DB']->prepare(
                "SELECT $SLIM FROM services WHERE title LIKE ? OR category LIKE ? OR summary LIKE ? ORDER BY price_num>0 DESC, id LIMIT " . (int)$limit);
            $like = '%' . $q . '%';
            $st->execute([$like, $like, $like]);
            return $st->fetchAll();
        });
    }
    $ql = function_exists('mb_strtolower') ? mb_strtolower($q) : strtolower($q); $out = [];
    foreach (json_table('services') as $r) {
        if (stripos($r['title'] . ' ' . ($r['category'] ?? '') . ' ' . ($r['summary'] ?? ''), $q) !== false) {
            $out[] = $r; if (count($out) >= $limit) break;
        }
    }
    return $out;
}
function kbli_search(?string $q, ?string $sec, int $limit = 120): array {
    $rows = data_all('kbli');
    $ql = $q !== null ? trim($q) : null;
    $out = [];
    foreach ($rows as $r) {
        if ($sec && $sec !== 'Semua' && ($r['section'] ?? '') !== $sec) continue;
        if ($ql !== null && $ql !== '') {
            $hay = ($r['kode'] ?? '') . ' ' . ($r['judul'] ?? '') . ' ' . ($r['keywords'] ?? '');
            if (stripos($hay, $ql) === false) continue;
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
    foreach (json_table('kbli') as $r) if (($r['kode'] ?? '') === $kodeOrSlug || ($r['slug'] ?? '') === $kodeOrSlug) return $r;
    return null;
}
function kbli_sections(): array {
    if ($GLOBALS['ARGO_DB']) {
        return cached('kbli:secs', function () {
            $rows = $GLOBALS['ARGO_DB']->query(
                "SELECT section s, COUNT(*) n FROM kbli GROUP BY section ORDER BY s")->fetchAll();
            $secs = [];
            foreach ($rows as $r) if ($r['s'] !== '') $secs[$r['s']] = (int)$r['n'];
            return $secs;
        });
    }
    $secs = [];
    foreach (data_all('kbli') as $r) {
        $s = $r['section'] ?? '';
        if ($s !== '') $secs[$s] = ($secs[$s] ?? 0) + 1;
    }
    ksort($secs); return $secs;
}
function kbli_neighbors(string $kode): array {
    if ($GLOBALS['ARGO_DB']) {
        return cached('kbli:nb:' . $kode, function () use ($kode) {
            $COLS = 'kode,slug,judul,section,keywords';
            $p = $GLOBALS['ARGO_DB']->prepare("SELECT $COLS FROM kbli WHERE kode < ? ORDER BY kode DESC LIMIT 1");
            $p->execute([$kode]); $prev = $p->fetch() ?: null;
            $n = $GLOBALS['ARGO_DB']->prepare("SELECT $COLS FROM kbli WHERE kode > ? ORDER BY kode ASC LIMIT 1");
            $n->execute([$kode]); $next = $n->fetch() ?: null;
            return [$prev, $next];
        });
    }
    $rows = data_all('kbli'); $prev = null; $next = null; $i = null;
    foreach ($rows as $k => $r) if (($r['kode'] ?? '') === $kode) { $i = $k; break; }
    if ($i === null) return [null, null];
    return [$rows[$i - 1] ?? null, $rows[$i + 1] ?? null];
}
function kbli_sibs(string $section, string $kode, int $limit = 8): array {
    if ($GLOBALS['ARGO_DB']) {
        return cached('kbli:sibs:' . $section . ':' . $kode, function () use ($section, $kode, $limit) {
            $st = $GLOBALS['ARGO_DB']->prepare(
                'SELECT kode,slug,judul,section,keywords FROM kbli WHERE section=? AND kode<>? ORDER BY kode LIMIT ' . (int)$limit);
            $st->execute([$section, $kode]);
            return $st->fetchAll();
        });
    }
    return array_slice(array_values(array_filter(data_all('kbli'),
        fn($x) => ($x['section'] ?? '') === $section && ($x['kode'] ?? '') !== $kode)), 0, $limit);
}
function service_categories(): array {
    if ($GLOBALS['ARGO_DB']) {
        return cached('svc:cats', function () {
            $rows = $GLOBALS['ARGO_DB']->query(
                "SELECT COALESCE(NULLIF(category,''),'Layanan Umum') name, COUNT(*) n FROM services GROUP BY name ORDER BY n DESC")->fetchAll();
            $cats = [];
            foreach ($rows as $r) $cats[$r['name']] = ['name' => $r['name'], 'n' => (int)$r['n']];
            return $cats;
        });
    }
    $cats = [];
    foreach (data_all('services') as $r) {
        $c = ($r['category'] ?? '') ?: 'Layanan Umum';
        if (!isset($cats[$c])) $cats[$c] = ['name' => $c, 'n' => 0];
        $cats[$c]['n']++;
    }
    uasort($cats, fn($a, $b) => $b['n'] <=> $a['n']);
    return $cats;
}
function svc_featured(array $slugs): array {
    /* layanan unggulan per daftar slug — urutan mengikuti daftar */
    if ($GLOBALS['ARGO_DB']) {
        $rows = cached('svc:featured:' . md5(implode(',', $slugs)), function () use ($slugs) {
            $in = implode(',', array_fill(0, count($slugs), '?'));
            $st = $GLOBALS['ARGO_DB']->prepare(
                "SELECT slug,title,category,summary,price_text,price_num,duration FROM services WHERE slug IN ($in)");
            $st->execute($slugs);
            return $st->fetchAll();
        });
        $by = [];
        foreach ($rows as $r) $by[$r['slug']] = $r;
        $out = [];
        foreach ($slugs as $s) if (isset($by[$s])) $out[] = $by[$s];
        return $out;
    }
    $want = array_flip($slugs); $out = [];
    foreach (data_all('services') as $r) if (isset($want[$r['slug'] ?? ''])) $out[] = $r;
    return $out;
}
function svc_related(string $category, string $excludeSlug, int $limit = 8): array {
    if ($GLOBALS['ARGO_DB']) {
        return cached('svc:rel:' . md5($category . '|' . $excludeSlug), function () use ($category, $excludeSlug, $limit) {
            $st = $GLOBALS['ARGO_DB']->prepare(
                'SELECT slug,title,category,summary,price_text,price_num,duration FROM services WHERE category=? AND slug<>? ORDER BY id LIMIT ' . (int)$limit);
            $st->execute([$category, $excludeSlug]);
            return $st->fetchAll();
        });
    }
    return array_slice(array_values(array_filter(data_all('services'),
        fn($r) => ($r['category'] ?? '') === $category && ($r['slug'] ?? '') !== $excludeSlug)), 0, $limit);
}
function svc_priced(): array {
    /* semua layanan ber-harga, urut termurah — untuk halaman /biaya */
    if ($GLOBALS['ARGO_DB']) {
        return cached('svc:priced', function () {
            return $GLOBALS['ARGO_DB']->query(
                'SELECT slug,title,category,summary,price_text,price_num,duration FROM services WHERE price_num>0 ORDER BY price_num ASC')->fetchAll();
        });
    }
    $out = array_values(array_filter(data_all('services'), fn($s) => (int)($s['price_num'] ?? 0) > 0));
    usort($out, fn($a, $b) => ($a['price_num'] ?? 0) <=> ($b['price_num'] ?? 0));
    return $out;
}
function svc_industri(): array {
    if ($GLOBALS['ARGO_DB']) {
        return cached('svc:industri', function () {
            return $GLOBALS['ARGO_DB']->query(
                "SELECT slug,title,category,summary,price_text,price_num,duration FROM services WHERE slug LIKE 'industri%' OR slug LIKE 'nib-industri%' ORDER BY id")->fetchAll();
        });
    }
    return array_values(array_filter(data_all('services'), fn($s) =>
        strpos($s['slug'] ?? '', 'industri') === 0 || strpos($s['slug'] ?? '', 'nib-industri') === 0));
}
function sitemap_slugs(string $t): array {
    /* hanya kolom slug (± type utk posts) — ringan utk sitemap besar */
    if ($GLOBALS['ARGO_DB']) {
        return cached('smap:' . $t, function () use ($t) {
            $table = safe_table($t);
            $col = $table === 'posts' ? 'slug,type' : 'slug';
            return $GLOBALS['ARGO_DB']->query("SELECT $col FROM `$table`")->fetchAll(PDO::FETCH_ASSOC);
        });
    }
    return json_table($t);
}
function setting(string $k, string $def = ''): string {
    if ($GLOBALS['ARGO_DB']) {
        return cached('set:' . $k, function () use ($k, $def) {
            $st = $GLOBALS['ARGO_DB']->prepare('SELECT v FROM settings WHERE k=? LIMIT 1');
            $st->execute([$k]);
            $r = $st->fetch();
            return $r ? (string)$r['v'] : $def;
        });
    }
    foreach (json_table('settings') as $r) if (($r['k'] ?? '') === $k) return (string)$r['v'];
    return $def;
}
function safe_table(string $t): string {
    if (!preg_match('/^[a-z_]+$/', $t)) throw new RuntimeException('Bad table');
    return $t;
}

db_init();
