<?php
/**
 * ARGOLINK — /api/subscribe untuk shared hosting (PHP).
 * Replika kontrak POST/GET /api/subscribe (kursus email 7 hari)
 * tanpa database: CSV di _data/subscribers.csv (tanpa header,
 * 1 baris = 1 subscriber) + upsert by email (semantik db.upsert).
 */

header("Content-Type: application/json; charset=utf-8");
header("X-Content-Type-Options: nosniff");

const BASELINE = 1200;
const EMAIL_RE = '/^[^\s@]+@[^\s@]+\.[^\s@]{2,}$/';

$dataDir = __DIR__ . "/../_data";
if (!is_dir($dataDir)) {
    @mkdir($dataDir, 0755, true);
}
$file = $dataDir . "/subscribers.csv";

if ($_SERVER["REQUEST_METHOD"] === "GET") {
    $count = BASELINE;
    if (file_exists($file)) {
        $n = count(file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES));
        $count = BASELINE + max(0, $n);
    }
    echo json_encode(["ok" => true, "count" => $count]);
    exit;
}

if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    echo json_encode(["ok" => false, "error" => "Metode tidak diizinkan"]);
    exit;
}

function failSub(string $msg): void
{
    http_response_code(400);
    echo json_encode(["ok" => false, "error" => $msg]);
    exit;
}

$body = json_decode(file_get_contents("php://input"), true);
if (!is_array($body)) {
    failSub("Body JSON tidak valid");
}

$name = isset($body["name"]) ? trim((string) $body["name"]) : "";
$email = isset($body["email"]) ? strtolower(trim((string) $body["email"])) : "";
$waRaw = isset($body["whatsapp"]) ? trim((string) $body["whatsapp"]) : "";

if (mb_strlen($name) < 2) {
    failSub("Nama minimal 2 karakter.");
}
if (!preg_match(EMAIL_RE, $email)) {
    failSub("Format email tidak valid. Contoh: nama@perusahaan.com");
}

$whatsapp = "";
if ($waRaw !== "") {
    $digits = preg_replace("/[^\d+]/", "", $waRaw);
    if (strpos($digits, "+") === 0) {
        $digits = substr($digits, 1);
    }
    if (strpos($digits, "0") === 0) {
        $digits = "62" . substr($digits, 1);
    }
    if (strpos($digits, "62") !== 0) {
        $digits = "62" . $digits;
    }
    if (!preg_match("/^62\d{8,13}$/", $digits)) {
        failSub("Nomor WhatsApp tidak valid (contoh: 081234567890).");
    }
    $whatsapp = $digits;
}

// --- Upsert by email ---
$rows = [];
if (file_exists($file)) {
    $raw = file($file, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    foreach ($raw as $line) {
        $rows[] = str_getcsv($line);
    }
}
$id = "SUB-" . date("Ymd") . "-" . strtoupper(bin2hex(random_bytes(3)));
$updated = false;
foreach ($rows as $i => $row) {
    if (isset($row[1]) && strtolower((string) $row[1]) === $email) {
        $rows[$i][0] = $name;
        if ($whatsapp !== "") {
            $rows[$i][2] = $whatsapp;
        }
        $id = isset($row[3]) && $row[3] !== "" ? $row[3] : $id;
        $updated = true;
        break;
    }
}
if (!$updated) {
    $rows[] = [$name, $email, $whatsapp, $id, date("c"), "email-course"];
}

$fp = fopen($file, "w");
if (!$fp) {
    http_response_code(500);
    echo json_encode(["ok" => false, "error" => "Terjadi kesalahan server. Silakan coba lagi."]);
    exit;
}
flock($fp, LOCK_EX);
foreach ($rows as $row) {
    fputcsv($fp, $row);
}
flock($fp, LOCK_UN);
fclose($fp);

echo json_encode([
    "ok" => true,
    "message" => "Terima kasih, {$name}! Materi Hari 1 sedang meluncur ke {$email}.",
    "id" => $id,
]);
