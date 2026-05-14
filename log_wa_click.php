<?php
$logFile = __DIR__ . '/wa_clicks_log.csv';

// Set timezone ke WIB
date_default_timezone_set('Asia/Jakarta');

// Tambahkan header kalau belum ada
if (!file_exists($logFile) || strpos(file_get_contents($logFile), 'Tanggal & Waktu') === false) {
    $header = "Tanggal & Waktu;Alamat IP;Halaman Asal;WA\n";
    file_put_contents($logFile, $header, FILE_APPEND);
}

$time = date('Y-m-d H:i:s');
$ip = $_SERVER['REMOTE_ADDR'] ?? 'unknown';
$referer = $_SERVER['HTTP_REFERER'] ?? 'direct';

/// Ambil halaman dari referer (full URL)
$page = $_GET['page'] ?? $referer ?? 'direct';



// Tentukan nomor WA berdasarkan parameter
$wa = $_GET['wa'] ?? 'Unknown';
$no_wa = $wa === 'EN' ? '6281903935525' : '6289674428534';

// Pesan WA sesuai bahasa
$pesan = $wa === 'EN'
    ? "Hi admin, I just visited kotagedejogja.com and would like to ask a question:"
    : "Halo admin, saya barusan cek di kotagedejogja.com dan saya mau tanya-tanya nih...";

// Log klik
$logLine = "$time;$ip;$page;$wa\n";
file_put_contents($logFile, $logLine, FILE_APPEND);

// Redirect ke WA
header("Location: https://wa.me/$no_wa?text=" . urlencode($pesan));
exit;
?>
