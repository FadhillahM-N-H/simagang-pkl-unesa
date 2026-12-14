<?php
declare(strict_types=1);

require __DIR__ . '/../bootstrap.php';

use App\Core\Auth;
use App\Core\Session;
use App\Core\Url;

// Logout lewat POST + token CSRF agar tidak bisa dipicu oleh link dari situs lain.
if (($_SERVER['REQUEST_METHOD'] ?? '') === 'POST' && Session::csrfValid($_POST['csrf'] ?? null)) {
    Auth::logout();
}
Url::redirect('/login.php');
