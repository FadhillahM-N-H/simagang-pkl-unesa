<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;

$akun = Auth::wajibRole('pembimbing');
$judulModul = 'Modul Pembimbing Magang';
$pemilik = 'pemegang modul belum ditentukan';
require __DIR__ . '/../../templates/modul-kosong.php';
