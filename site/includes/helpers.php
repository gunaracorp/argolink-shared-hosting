<?php
/* Helper kecil: escape, WhatsApp, format, dsb */
function e(?string $s): string { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function wa_link(string $text = ''): string {
    $t = rawurlencode($text ?: 'Halo Argolink, saya ingin konsultasi perizinan usaha.');
    return 'https://wa.me/' . CONTACT_WA . '?text=' . $t;
}
function slugify(string $s): string {
    $s = strtolower(trim($s));
    $s = preg_replace('/[^a-z0-9]+/', '-', $s);
    return trim($s, '-');
}
function fmt_rp($n): string {
    $n = (int)round((float)$n);
    return 'Rp ' . number_format($n, 0, ',', '.');
}
function json_dec_field($v, string $field = '') {
    if (is_array($v)) return $v;
    $a = json_decode((string)$v, true);
    return is_array($a) ? $a : [];
}
/* render struktur sections [{h2, paras[], list[]}] menjadi HTML aman */
function render_sections($sections): string {
    $out = '';
    foreach (json_dec_field($sections) as $s) {
        $h = trim((string)($s['h2'] ?? ''));
        $paras = array_values(array_filter((array)($s['paras'] ?? [])));
        $list = array_values(array_filter((array)($s['list'] ?? [])));
        if (!$h && !$paras && !$list) continue;
        if ($h) $out .= '<h2>' . e($h) . '</h2>';
        foreach ($paras as $p) $out .= '<p>' . e($p) . '</p>';
        if ($list) {
            $out .= '<ul>';
            foreach ($list as $li) $out .= '<li>' . e($li) . '</li>';
            $out .= '</ul>';
        }
    }
    return $out;
}
function faq_details($faqs): string {
    $out = '';
    foreach (json_dec_field($faqs) as $f) {
        $q = trim((string)($f['q'] ?? '')); $a = trim((string)($f['a'] ?? ''));
        if (!$q || !$a) continue;
        $out .= '<details class="acc"><summary>' . e($q) . '</summary><div class="acc-body">' . e($a) . '</div></details>';
    }
    return $out;
}
function section_head(string $kicker, string $title, string $sub = ''): string {
    $h = '<div class="center" style="margin-bottom:34px">';
    if ($kicker) $h .= '<span class="badge badge-green">' . e($kicker) . '</span>';
    $h .= '<h2 style="margin-top:12px">' . $title . '</h2>';
    if ($sub) $h .= '<p style="color:#3f5a4e;max-width:70ch;margin:12px auto 0">' . e($sub) . '</p>';
    return $h . '</div>';
}
