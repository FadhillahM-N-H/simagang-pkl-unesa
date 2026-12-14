<?php
declare(strict_types=1);

/** GET: seluruh data yang dibutuhkan modul mahasiswa (profil magang, laporan, dan nilai). */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Models\Laporan;
use App\Models\Magang;
use App\Models\Nilai;

$akun = Auth::wajibRole('mahasiswa', 'api');
$magang = Magang::cariAktifByMahasiswa($akun['id']);

$profil = [
    'id'     => $akun['id'],
    'nama'   => $akun['nama'],
    'nim'    => $akun['nomor_induk'],
    'email'  => $akun['email'],
    'no_hp'  => $akun['no_hp'],
    'magang' => $magang ? [
        'id'         => $magang['id'],
        'tempat'     => $magang['nama_perusahaan'],
        'divisi'     => $magang['divisi'],
        'periode'    => $magang['nama_periode'],
        'mulai'      => $magang['tanggal_mulai'],
        'selesai'    => $magang['tanggal_selesai'],
        'status'     => $magang['status'],
        'pembimbing' => $magang['nama_pembimbing'],
        'dosen'      => $magang['nama_dosen'],
    ] : null,
];

$reports = $magang ? Laporan::semuaByMagang($magang['id']) : [];
$nilai = $magang ? Nilai::semuaByMagang($magang['id']) : ['pembimbing' => null, 'dosen' => null];

Response::json([
    'profil'  => $profil,
    'reports' => $reports,
    'nilai'   => $nilai,
]);
