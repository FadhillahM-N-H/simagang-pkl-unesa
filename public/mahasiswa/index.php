<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;

$akun = Auth::wajibRole('mahasiswa');
$judulModul = 'Modul Mahasiswa';
$pemilik = 'dikerjakan Ashilah Zahirah Haq';
require __DIR__ . '/../../templates/modul-kosong.php';
