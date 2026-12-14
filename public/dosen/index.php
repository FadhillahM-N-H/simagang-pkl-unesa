<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;

$akun = Auth::wajibRole('dosen');
$judulModul = 'Modul Dosen';
$pemilik = 'dikerjakan Rafif Edyna Zada Ramadhan';
require __DIR__ . '/../../templates/modul-kosong.php';
