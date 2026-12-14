<?php
declare(strict_types=1);

/** GET: seluruh data yang dibutuhkan halaman admin (akun, periode, assignment). */

require __DIR__ . '/../../../bootstrap.php';

use App\Core\Auth;
use App\Core\Response;
use App\Models\Magang;
use App\Models\Periode;
use App\Models\User;

Auth::wajibRole('admin', 'api');

Response::json([
    'users'   => User::semua(),
    'periode' => Periode::semua(),
    'magang'  => Magang::semua(),
]);
