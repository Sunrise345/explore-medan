<?php

declare(strict_types=1);

/*
|--------------------------------------------------------------------------
| EXPLORE MEDAN
| Tahap 3 - Autentikasi dan Hak Akses
|--------------------------------------------------------------------------
*/

ini_set('display_errors', '0');

require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/../config/database.php';

if (!defined('BASE')) {
    define('BASE', '');
}

/*
|--------------------------------------------------------------------------
| Penanganan Kesalahan
|--------------------------------------------------------------------------
*/

set_exception_handler(function (Throwable $error) {

    error_log((string) $error);

    http_response_code(500);

    exit(
        'Terjadi kesalahan pada sistem. '
        . 'Silakan coba kembali.'
    );
});

/*
|--------------------------------------------------------------------------
| Konfigurasi Session
|--------------------------------------------------------------------------
*/

if (session_status() !== PHP_SESSION_ACTIVE) {

    ini_set('session.use_strict_mode', '1');
    ini_set('session.use_only_cookies', '1');

    session_name('ExploreMedanAuthV3');

    session_set_cookie_params([
        'lifetime' => 0,
        'path' => '/',
        'httponly' => true,
        'samesite' => 'Lax',
        'secure' => !empty($_SERVER['HTTPS'])
            && $_SERVER['HTTPS'] !== 'off'
    ]);

    session_start();
}

/*
|--------------------------------------------------------------------------
| Mencegah Cache Halaman Terproteksi
|--------------------------------------------------------------------------
*/

header(
    'Cache-Control: no-store, no-cache, '
    . 'must-revalidate, max-age=0'
);

header('Pragma: no-cache');
header('Expires: 0');

/*
|--------------------------------------------------------------------------
| Pemeriksaan Status Login
|--------------------------------------------------------------------------
*/

function isLoggedIn(): bool
{
    return isset(
        $_SESSION['user_id'],
        $_SESSION['role']
    )
    && in_array(
        $_SESSION['role'],
        ['admin', 'visitor'],
        true
    );
}

/*
|--------------------------------------------------------------------------
| Pemeriksaan Administrator
|--------------------------------------------------------------------------
*/

function isAdmin(): bool
{
    return isLoggedIn()
        && $_SESSION['role'] === 'admin';
}

/*
|--------------------------------------------------------------------------
| Pemeriksaan Pengunjung
|--------------------------------------------------------------------------
*/

function isVisitor(): bool
{
    return isLoggedIn()
        && $_SESSION['role'] === 'visitor';
}

/*
|--------------------------------------------------------------------------
| Proteksi Halaman Pengguna
|--------------------------------------------------------------------------
*/

function requireLogin(): void
{
    if (!isLoggedIn()) {

        header(
            'Location: ' . BASE . 'login.php'
        );

        exit;
    }
}

/*
|--------------------------------------------------------------------------
| Proteksi Halaman Administrator
|--------------------------------------------------------------------------
*/

function requireAdmin(): void
{
    requireLogin();

    if (!isAdmin()) {

        http_response_code(403);

        exit(
            'Akses ditolak. Anda tidak memiliki '
            . 'hak akses administrator.'
        );
    }
}

/*
|--------------------------------------------------------------------------
| Validasi Session dengan Database
|--------------------------------------------------------------------------
*/

if (isset($_SESSION['user_id'])) {

    $role = queryDB(
        'SELECT role
         FROM users
         WHERE id = ?
         LIMIT 1',
        [$_SESSION['user_id']]
    )->fetchColumn();

    if (
        !in_array(
            $role,
            ['admin', 'visitor'],
            true
        )
        ||
        $role !== ($_SESSION['role'] ?? null)
    ) {

        $_SESSION = [];

        session_regenerate_id(true);

        header(
            'Location: ' . BASE . 'login.php'
        );

        exit;
    }
}

/*
|--------------------------------------------------------------------------
| Pembuatan CSRF Token
|--------------------------------------------------------------------------
*/

if (empty($_SESSION['token'])) {

    $_SESSION['token'] = bin2hex(
        random_bytes(32)
    );
}

/*
|--------------------------------------------------------------------------
| Pemeriksaan Metode Request
|--------------------------------------------------------------------------
*/

define(
    'POST',
    ($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST'
);

/*
|--------------------------------------------------------------------------
| Validasi CSRF Token
|--------------------------------------------------------------------------
*/

if (POST) {

    if (!hash_equals(
        $_SESSION['token'],
        input('token')
    )) {

        http_response_code(403);

        exit(
            'Sesi formulir tidak valid. '
            . 'Silakan muat ulang halaman.'
        );
    }
}