<?php
// ============================================================
// ARGOLINK — HELPERS (fungsi utilitas aman shared hosting)
// ============================================================
require_once __DIR__ . '/config.php';

/** Escape HTML */
function e(?string $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8');
}

/** Muat file JSON dari /data dengan cache statis per-request. */
function data_load(string $name) {
    static $cache = [];
    if (isset($cache[$name])) return $cache[$name];
    $file = DATA_DIR . '/' . $name . '.json';
    if (!is_file($file)) return null;
    $raw = file_get_contents($file);
    $cache[$name] = json_decode($raw, true);
    return $cache[$name];
}

/** Format Rupiah deterministik: Rp 1.267.500 */
function fmt_rp($n): string {
    return 'Rp ' . number_format((float)$n, 0, ',', '.');
}

/** Teks harga string dari dataset ("Rp 682,5rb") dilewatkan apa adanya. */
function fmt_price_str(?string $s): string {
    return $s ?: 'Hubungi kami';
}

/** Link WhatsApp dengan pesan terisi. */
function wa_link(string $text): string {
    return 'https://wa.me/' . WA_NUMBER . '?text=' . rawurlencode($text);
}

/** Cari paket berdasarkan id. */
function find_package(string $id): ?array {
    foreach ((array)data_load('packages') as $p) {
        if ($p['id'] === $id) return $p;
    }
    return null;
}

/** Ambil 1 produk flagship berdasarkan slug. */
function find_flagship(string $slug): ?array {
    foreach ((array)data_load('flagship') as $f) {
        if ($f['slug'] === $slug) return $f;
    }
    return null;
}

/** Katalog gabungan v2+v3 (1000 layanan) dengan sumber. */
function catalog_all(): array {
    static $all = null;
    if ($all !== null) return $all;
    $all = [];
    foreach ((array)data_load('katalog_v2') as $item) $all[] = $item + ['src' => 'v2'];
    foreach ((array)data_load('katalog_v3') as $item) $all[] = $item + ['src' => 'v3'];
    return $all;
}

/** Cari item katalog berdasarkan slug. */
function catalog_find(string $slug): ?array {
    foreach (catalog_all() as $item) {
        if ($item['slug'] === $slug) return $item;
    }
    return null;
}

/** Filter katalog: kategori (kode), query, sumber, pagination. */
function catalog_filter(?string $kat, ?string $q, int $page = 1, int $per = 24): array {
    $items = catalog_all();
    if ($kat) {
        $items = array_values(array_filter($items, fn($i) => ($i['categoryCode'] ?? '') === $kat));
    }
    if ($q !== null && $q !== '') {
        $qq = strtolower(trim($q));
        $items = array_values(array_filter($items, function ($i) use ($qq) {
            return str_contains(strtolower($i['name']), $qq)
                || str_contains(strtolower($i['code']), $qq)
                || str_contains(strtolower($i['description'] ?? ''), $qq);
        }));
    }
    $total = count($items);
    $pages = max(1, (int)ceil($total / $per));
    $page = min(max(1, $page), $pages);
    $slice = array_slice($items, ($page - 1) * $per, $per);
    return ['items' => $slice, 'total' => $total, 'pages' => $pages, 'page' => $page];
}

/** Tier badge berdasar harga diskon (selaras tier asli ×1.5). */
function catalog_tier($price): string {
    if ($price < 3_900_000) return 'Entry';
    if ($price < 29_250_000) return 'Mid';
    if ($price < 150_000_000) return 'Premium';
    return 'Enterprise';
}

/** URL rapi untuk halaman detail layanan. */
function service_url(array $item): string {
    return BASE_URL_PATH . '/layanan/' . rawurlencode($item['slug']);
}

/** URL rapi untuk paket. */
function pesan_url(string $paketId = '', string $nama = ''): string {
    $q = [];
    if ($paketId) $q['paket'] = $paketId;
    if ($nama) $q['layanan'] = $nama;
    return BASE_URL_PATH . '/pesan' . ($q ? '?' . http_build_query($q) : '');
}

/** Potong teks aman. */
function excerpt(?string $s, int $len = 150): string {
    $s = trim((string)$s);
    if (mb_strlen($s) <= $len) return $s;
    return mb_substr($s, 0, mb_strrpos(mb_substr($s, 0, $len), ' ') ?: $len) . '…';
}

/** Tahun berjalan. */
function current_year(): string { return date('Y'); }
