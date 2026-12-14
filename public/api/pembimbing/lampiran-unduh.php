<?php
declare(strict_types=1);

/** GET: unduh atau tampilkan lampiran laporan milik mahasiswa bimbingan pembimbing yang login. */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Services\LaporanService;
use App\Services\PembimbingService;

$akun = Auth::wajibRole('pembimbing');
$id = (int) ($_GET['id'] ?? 0);

$lampiran = $id > 0 ? PembimbingService::lampiran((int) $akun['id'], $id) : null;
if (!$lampiran) {
    http_response_code(404);
    exit('Lampiran tidak ditemukan.');
}

$path = LaporanService::dirUpload() . '/' . basename($lampiran['path_file']);
if (!is_file($path)) {
    http_response_code(404);
    exit('Berkas lampiran tidak ditemukan di server.');
}

$ext = strtolower(pathinfo($lampiran['nama_file'], PATHINFO_EXTENSION));
$inline = in_array($ext, ['jpg', 'jpeg', 'png', 'pdf'], true);
$namaAman = str_replace(['"', "\r", "\n"], '', $lampiran['nama_file']);

header('Content-Type: ' . $lampiran['tipe_file']);
header('Content-Length: ' . filesize($path));
header('Content-Disposition: ' . ($inline ? 'inline' : 'attachment') . '; filename="' . $namaAman . '"');
header('X-Content-Type-Options: nosniff');
readfile($path);
exit;
