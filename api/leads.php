<?php
/**
 * ARGOLINK — /api/leads untuk shared hosting (PHP).
 * Replika kontrak POST /api/leads (Next.js route) tanpa database:
 * validasi identik, penyimpanan CSV di _data/leads.csv (tanpa header,
 * 1 baris = 1 lead; dilindungi _data/.htaccess deny-all).
 * Di-deploy oleh scripts/build-static.mjs.
 */

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["success" => false, "error" => "Metode tidak diizinkan"]);
    exit;
}

$body = json_decode(file_get_contents("php://input"), true);
if (!is_array($body)) {
    http_response_code(400);
    echo json_encode(["success" => false, "error" => "Body JSON tidak valid"]);
    exit;
}

function failLead(string $msg): void
{
    http_response_code(400);
    echo json_encode(["success" => false, "error" => $msg]);
    exit;
}

$name = isset($body["name"]) ? trim((string) $body["name"]) : "";
$whatsapp = isset($body["whatsapp"]) ? trim((string) $body["whatsapp"]) : "";
$email = isset($body["email"]) && is_string($body["email"]) ? trim((string) $body["email"]) : "";
$businessType = isset($body["businessType"]) && is_string($body["businessType"]) ? trim($body["businessType"]) : "";
$businessDesc = isset($body["businessDesc"]) ? mb_substr(trim((string) $body["businessDesc"]), 0, 1000) : "";
$pkg = isset($body["package"]) && is_string($body["package"]) ? $body["package"] : "";
$source = isset($body["source"]) && is_string($body["source"]) && $body["source"] !== "" ? $body["source"] : "landing";

// --- Validasi (kontrak sama persis dengan route Next.js) ---
if (mb_strlen($name) < 2) {
    failLead("Nama wajib diisi (min. 2 karakter)");
}
$wa = preg_replace("/[^0-9]/", "", $whatsapp);
if ($wa === "" || $wa === null) {
    failLead("Nomor WhatsApp wajib diisi");
}
if (strlen($wa) < 9 || strlen($wa) > 15) {
    failLead("Nomor WhatsApp tidak valid");
}
$PACKAGES = ["UMKM", "Bisnis", "Enterprise", "Belum tahu"];
if ($pkg !== "" && !in_array($pkg, $PACKAGES, true)) {
    failLead("Paket tidak valid");
}

// Normalisasi 0xxx → 62xxx (sama dengan db route)
if (strpos($wa, "0") === 0) {
    $wa = "62" . substr($wa, 1);
}

// Estimasi nilai kontrak per paket (sama dengan route Next.js)
$estimatedValue = $pkg === "Enterprise" ? 25000000 : ($pkg === "Bisnis" ? 7500000 : ($pkg === "UMKM" ? 1500000 : 0));

// --- Simpan ke CSV ---
$dataDir = __DIR__ . "/../_data";
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0755, true);
}
$file = $dataDir . "/leads.csv";
$id = "LEAD-" . date("Ymd") . "-" . strtoupper(bin2hex(random_bytes(3)));
$fp = fopen($file, "a");
if (!$fp) {
    http_response_code(500);
    echo json_encode(["success" => false, "error" => "Terjadi kesalahan server. Coba lagi."]);
    exit;
}
flock($fp, LOCK_EX);
fputcsv($fp, [$id, date("c"), $name, $wa, $email, $businessType !== "" ? $businessType : "Lainnya", $businessDesc, $pkg, $source, $estimatedValue]);
flock($fp, LOCK_UN);
fclose($fp);

echo json_encode([
    "success" => true,
    "data" => ["id" => $id],
    "message" => "Terima kasih! Tim konsultan kami akan menghubungi Anda via WhatsApp dalam 1x24 jam (biasanya < 15 menit di jam kerja).",
]);
