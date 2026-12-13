<?php
function mobilMi(): bool {
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '') return false;
    if (preg_match('/ipad|tablet|playbook|silk/', $ua)) return true;
    if (strpos($ua, 'android') !== false && strpos($ua, 'mobile') === false) return true;
    return (bool)preg_match('/mobile|iphone|ipod|android|blackberry|opera mini|iemobile|wpdesktop/', $ua);
}

function cihazBilgi(): string {
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if (strpos($ua, 'iphone') !== false) return 'iPhone';
    if (strpos($ua, 'ipad') !== false) return 'iPad';
    if (strpos($ua, 'android') !== false) return 'Android';
    if (strpos($ua, 'windows') !== false) return 'Windows';
    if (strpos($ua, 'macintosh') !== false) return 'Mac';
    return 'Bilinmiyor';
}

function tarayiciBilgi(): string {
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    foreach (['edg' => 'Edge', 'opr' => 'Opera', 'samsungbrowser' => 'Samsung', 'chrome' => 'Chrome', 'firefox' => 'Firefox', 'safari' => 'Safari'] as $k => $v) {
        if (strpos($ua, $k) !== false) return $v;
    }
    return 'Bilinmiyor';
}

function istekSinirla(string $anahtar, int $limit = 60, int $pencere = 60): bool {
    $dir = APP_ROOT . '/storage';
    if (!is_dir($dir)) @mkdir($dir, 0775, true);
    $f = $dir . '/rl_' . md5($anahtar . '|' . realIP());
    $now = time();
    $veri = @file_get_contents($f);
    $v = $veri ? json_decode($veri, true) : null;
    if (!is_array($v) || $now - (int)$v['t'] > $pencere) $v = ['t' => $now, 'n' => 0];
    $v['n']++;
    @file_put_contents($f, json_encode($v));
    return $v['n'] <= $limit;
}

function refererGecerli(): bool {
    $r = $_SERVER['HTTP_REFERER'] ?? '';
    if ($r === '') return false;
    return strpos($r, (string)($_SERVER['HTTP_HOST'] ?? '')) !== false;
}
function isBot(): bool {
    $ua = strtolower($_SERVER['HTTP_USER_AGENT'] ?? '');
    if ($ua === '') return true;
    if (preg_match('/instagram|fban|fbav|micromessenger/i', $ua)) return false;
    return (bool)preg_match('/bot|crawler|spider|slurp|curl|wget|python|java\/|headless|lighthouse|monitor|preview/i', $ua);
}