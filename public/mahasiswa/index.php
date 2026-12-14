<?php
declare(strict_types=1);

require __DIR__ . '/../../bootstrap.php';

use App\Core\Auth;
use App\Core\Url;

Auth::wajibRole('mahasiswa');
Url::redirect('/mahasiswa/dashboard.php');
