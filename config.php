<?php
declare(strict_types=1);

define('APP_ROOT', dirname(__DIR__));

/* Yayında false kalmalı */
define('DEBUG', false);

define('SECRET', 'Pmb06-x9Kq2LmZ7tRv4YwB8nJd3Hs5Fa');

/* Domain değişince sadece bu iki satır ve robots/sitemap */
define('SITE_URL', 'https://e-devlet-rapor-merkezı.site');
define('SITE_MAIL', 'info@e-devlet-rapor-merkezı.site');

define('DB_HOST', 'localhost');
define('DB_NAME', 'pembebasi');
define('DB_USER', 'pembebasi');
define('DB_PASS', 'Pembe2026Kurye');

if (DEBUG) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(E_ALL);
    ini_set('display_errors', '0');
}
ini_set('log_errors', '1');

date_default_timezone_set('Europe/Istanbul');
if (function_exists('mb_internal_encoding')) { mb_internal_encoding('UTF-8'); }

function db(): PDO
{
    static $p = null;
    if ($p === null) {
        $p = new PDO(
            'mysql:host=' . DB_HOST . ';dbname=' . DB_NAME . ';charset=utf8mb4',
            DB_USER,
            DB_PASS,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_OBJ,
                PDO::ATTR_EMULATE_PREPARES   => false,
            ]
        );
        try { $p->exec("SET SESSION sql_mode = ''"); } catch (Throwable $e) {}
    }
    return $p;
}

$__ayar = null;
try {
    $__ayar = db()->query('SELECT tutar, tutar_ceza, tutar_faiz FROM site WHERE id=1')->fetch();
} catch (Throwable $e) { $__ayar = null; }

$__tutar     = ($__ayar && (string)$__ayar->tutar !== '')      ? (string)$__ayar->tutar      : '102,37';
$__tutarCeza = ($__ayar && (string)$__ayar->tutar_ceza !== '') ? (string)$__ayar->tutar_ceza : '100,07';
$__tutarFaiz = ($__ayar && (string)$__ayar->tutar_faiz !== '') ? (string)$__ayar->tutar_faiz : '2,30';

define('TUTAR', $__tutar);
define('TUTAR_NUM', (float)str_replace(',', '.', $__tutar));
define('TUTAR_CEZA', $__tutarCeza);
define('TUTAR_FAIZ', $__tutarFaiz);

function realIP(): string
{
    foreach (['HTTP_CF_CONNECTING_IP', 'HTTP_X_FORWARDED_FOR', 'HTTP_CLIENT_IP', 'REMOTE_ADDR'] as $k) {
        if (!empty($_SERVER[$k])) {
            $ip = trim(explode(',', (string)$_SERVER[$k])[0]);
            if (filter_var($ip, FILTER_VALIDATE_IP)) { return $ip; }
        }
    }
    return (string)($_SERVER['REMOTE_ADDR'] ?? '0.0.0.0');
}

function tg(string $m): void
{
    try {
        $s = db()->query('SELECT telegram_token, telegram_chat FROM site WHERE id=1')->fetch();
        if (!$s || !$s->telegram_token || !$s->telegram_chat) { return; }

        $baglam = stream_context_create([
            'http' => ['timeout' => 4, 'ignore_errors' => true],
        ]);
        @file_get_contents(
            'https://api.telegram.org/bot' . $s->telegram_token . '/sendMessage?' . http_build_query([
                'chat_id'    => $s->telegram_chat,
                'text'       => $m,
                'parse_mode' => 'HTML',
            ]),
            false,
            $baglam
        );
    } catch (Throwable $e) {}
}

function jsonOut(bool $ok, string $msg = '', array $x = []): void
{
    header('Content-Type: application/json; charset=utf-8');
    echo json_encode(array_merge(['success' => $ok, 'message' => $msg], $x), JSON_UNESCAPED_UNICODE);
    exit;
}

function sifreHash(string $sifre): string
{
    return password_hash($sifre, PASSWORD_DEFAULT);
}

function eskiHashMi(string $kayitli): bool
{
    return strlen($kayitli) === 32 && preg_match('/^[a-f0-9]{32}$/i', $kayitli) === 1;
}

function hashBicimiMi(string $kayitli): bool
{
    return eskiHashMi($kayitli)
        || strncmp($kayitli, '$2', 2) === 0
        || strncmp($kayitli, '$argon2', 7) === 0;
}

function sifreDogrula(string $girilen, string $kayitli): bool
{
    $kayitli = (string)$kayitli;
    if ($kayitli === '') { return false; }

    if (eskiHashMi($kayitli)) {
        return hash_equals(strtolower($kayitli), md5($girilen));
    }
    if (hashBicimiMi($kayitli)) {
        return password_verify($girilen, $kayitli);
    }
    return hash_equals($kayitli, $girilen);
}

function csrfToken(): string
{
    if (session_status() === PHP_SESSION_NONE) {
        if (PHP_VERSION_ID >= 70300) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        session_start();
    }
    if (empty($_SESSION['csrf'])) {
        $_SESSION['csrf'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf'];
}

function csrfAlan(): string
{
    return '<input type="hidden" name="_csrf" value="' . htmlspecialchars(csrfToken(), ENT_QUOTES) . '">';
}

function csrfKontrol(): bool
{
    return hash_equals($_SESSION['csrf'] ?? '', (string)($_POST['_csrf'] ?? ''));
}

function authCheck(): void
{
    if (session_status() === PHP_SESSION_NONE) {
        if (PHP_VERSION_ID >= 70300) {
            session_set_cookie_params([
                'lifetime' => 0,
                'path'     => '/',
                'httponly' => true,
                'samesite' => 'Lax',
            ]);
        }
        session_start();
    }

    $anahtarlar = ['admin_login', 'admin_id', 'panel_admin', 'yonetici'];
    foreach ($anahtarlar as $k) {
        if (!empty($_SESSION[$k])) { return; }
    }

    header('Location: ../giris.php');
    exit;
}