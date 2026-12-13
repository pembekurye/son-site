<?php
require_once APP_ROOT . '/core/BotGuard.php';

function botMod(): int {
    static $m = null;
    if ($m !== null) return $m;
    try { $m = (int)(db()->query('SELECT bot_koruma FROM site WHERE id=1')->fetchColumn() ?: 0); }
    catch (Throwable $e) { $m = 0; }
    return $m;
}

function botMu(): bool {
    return !empty($GLOBALS['__bot']);
}

function botKoruma(): void {
    $GLOBALS['__bot'] = false;
    $mod = botMod();

    $yol = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
    foreach (['/assets/', '/panel/', '/inc/', '/core/', '/cron/', '/giris.php', '/ajax.php', '/veri.php', '/track.php'] as $m) {
        if ($yol === $m || strpos($yol, $m) === 0) return;
    }

    if (isset($_GET['bot'])) {
        setcookie('_bg', BotGuard::token(), ['path' => '/', 'expires' => time() + 1800, 'samesite' => 'Lax']);
        setcookie('_bgt', '0', ['path' => '/', 'expires' => time() + 1800, 'samesite' => 'Lax']);
        return;
    }

    [$bot, $sebep] = BotGuard::siniflandir();
    $ip = realIP();
    $GLOBALS['__bot'] = $bot;

    if (!$bot) {
        if (!BotGuard::tokenGecerli()) {
            setcookie('_bg', BotGuard::token(), ['path' => '/', 'expires' => time() + 1800, 'samesite' => 'Lax']);
        }
        return;
    }

    BotGuard::logla($ip, $sebep, $mod);

    /* 4 = botlara dolu safe sayfa, 200 ile */
    if ($mod === 4) BotGuard::safeSayfa();

    if ($mod === 1) return;
    if ($mod === 3) {
        if (BotGuard::tokenGecerli()) return;
        if ((int)($_COOKIE['_bgt'] ?? 0) >= 2) return;
        BotGuard::challenge(htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/'));
    }
    BotGuard::engelle($sebep);
}