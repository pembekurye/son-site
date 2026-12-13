<?php
declare(strict_types=1);

define('ADMIN_ROOT', dirname(__DIR__));
require_once dirname(__DIR__, 2) . '/inc/config.php';

if (session_status() === PHP_SESSION_NONE) session_start();

if (!function_exists('authCheck')) {
    function authCheck(): void {
        if (empty($_SESSION['admin_login'])) {
            header('Location: ../giris.php');
            exit;
        }
    }
}