<?php
declare(strict_types=1);

/**
 * Dimuat oleh semua halaman dan endpoint di folder public/.
 * Tugasnya: memuat autoloader Composer, membaca .env, lalu memulai sesi.
 */

$autoload = __DIR__ . '/vendor/autoload.php';
if (!is_file($autoload)) {
    http_response_code(500);
    exit('Folder vendor/ belum ada. Jalankan "composer install" di folder proyek.');
}
require $autoload;

use App\Core\Config;
use App\Core\Session;

Config::load(__DIR__);
date_default_timezone_set('Asia/Jakarta');
Session::start();
