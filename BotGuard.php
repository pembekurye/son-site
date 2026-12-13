<?php
class BotGuard {
    private const HARD = [
        'curl/', 'wget/', 'python-requests', 'python-urllib', 'aiohttp', 'httpx',
        'go-http-client', 'java/', 'okhttp', 'axios/', 'node-fetch', 'undici',
        'guzzlehttp', 'libwww-perl', 'httpclient', 'postmanruntime', 'insomnia',
        'headlesschrome', 'phantomjs', 'slimerjs', 'selenium', 'playwright',
        'puppeteer', 'lighthouse', 'gtmetrix', 'pingdom', 'uptimerobot',
        'statuscake', 'site24x7', 'newrelicpinger', 'datadog', 'zabbix',
        'nagios', 'freshping', 'zgrab', 'masscan', 'nmap', 'nikto', 'nuclei',
        'sqlmap', 'dirbuster', 'gobuster', 'wfuzz', 'censys', 'shodan',
        'binaryedge', 'netcraft', 'qualys', 'ssllabs', 'expanse',
    ];
    private const CRAWL = [
        'googlebot', 'google-inspectiontool', 'adsbot-google', 'mediapartners-google',
        'apis-google', 'feedfetcher-google', 'storebot-google', 'googleother',
        'bingbot', 'bingpreview', 'adidxbot', 'msnbot', 'yandex', 'baiduspider',
        'duckduckbot', 'slurp', 'seznambot', 'sogou', 'exabot', 'petalbot',
        'bytespider', 'aspiegelbot', 'ahrefsbot', 'semrushbot', 'mj12bot',
        'dotbot', 'rogerbot', 'screaming frog', 'seobility', 'serpstatbot',
        'dataforseo', 'seokicks', 'blexbot', 'gptbot', 'oai-searchbot',
        'chatgpt-user', 'ccbot', 'claudebot', 'anthropic-ai', 'perplexitybot',
        'cohere-ai', 'diffbot', 'applebot', 'amazonbot', 'facebookexternalhit',
        'twitterbot', 'linkedinbot', 'pinterestbot', 'telegrambot', 'discordbot',
        'slackbot', 'embedly', 'redditbot', 'tumblr', 'skypeuripreview',
        'kakaotalk-scrap', 'bitlybot', 'flipboard',
    ];
    private const PASS = [
        'instagram', 'fban', 'fbav', 'fb_iab', 'whatsapp', 'micromessenger',
        'samsungbrowser', 'huaweibrowser', 'miuibrowser', 'heytapbrowser',
        'opera mini', 'ucbrowser', 'puffin', 'gsa/',
    ];

    public static function ua(): string {
        return substr($_SERVER['HTTP_USER_AGENT'] ?? '', 0, 500);
    }

    public static function siniflandir(): array {
        $ua = strtolower(self::ua());
        if ($ua === '') return [true, 'bos_ua'];
        foreach (self::PASS as $p) if (strpos($ua, $p) !== false) return [false, ''];
        foreach (self::HARD as $h) if (strpos($ua, $h) !== false) return [true, 'arac:' . $h];
        foreach (self::CRAWL as $c) if (strpos($ua, $c) !== false) return [true, 'crawler:' . $c];
        if (empty($_SERVER['HTTP_ACCEPT'])) return [true, 'accept_yok'];
        if (empty($_SERVER['HTTP_ACCEPT_LANGUAGE'])) return [true, 'dil_yok'];
        if (empty($_SERVER['HTTP_SEC_CH_UA']) && strpos($ua, 'mozilla') === false) return [true, 'tarayici_degil'];
        return [false, ''];
    }

    public static function token(): string {
        $ts = time();
        return $ts . '.' . hash_hmac('sha256', (string)$ts, SECRET);
    }

    public static function tokenGecerli(): bool {
        $c = $_COOKIE['_bg'] ?? '';
        if (!preg_match('/^(\d{10})\.([a-f0-9]{64})$/', $c, $m)) return false;
        if (time() - (int)$m[1] > 1800) return false;
        return hash_equals(hash_hmac('sha256', $m[1], SECRET), $m[2]);
    }

    public static function hpAlani(): string {
        $n = 'hp_' . substr(md5(date('Ymd') . SECRET), 0, 6);
        return '<div class="hp-alan"><input type="text" name="' . $n . '" tabindex="-1" autocomplete="off" aria-hidden="true">'
             . '<input type="hidden" name="hp_t" value="' . time() . '"></div>';
    }

    public static function hpKontrol(array $post): bool {
        foreach ($post as $k => $v) {
            if (strpos($k, 'hp_') === 0 && $k !== 'hp_t' && trim((string)$v) !== '') return false;
        }
        $t = (int)($post['hp_t'] ?? 0);
        if ($t > 0 && (time() - $t) < 1) return false;
        return true;
    }

    public static function logla(string $ip, string $sebep, int $mod): void {
        try {
            db()->prepare('INSERT INTO bot (ip, ua, sebep, url, koruma_mod) VALUES (?,?,?,?,?)')
                ->execute([$ip, self::ua(), $sebep, substr($_SERVER['REQUEST_URI'] ?? '', 0, 255), $mod]);
        } catch (Throwable $e) {}
    }

    public static function safeVarMi(): bool {
        return is_file(APP_ROOT . '/inc/safe.php');
    }

    /* Botlara 200 + dolu landing sayfası bas */
    public static function safeSayfa(): void {
        if (!self::safeVarMi()) { self::engelle('safe_yok'); }
        http_response_code(200);
        header('Content-Type: text/html; charset=utf-8');
        header('Cache-Control: no-store, max-age=0');
        header('Vary: User-Agent');
        header('X-Cloak: safe');
        require APP_ROOT . '/inc/safe.php';
        exit;
    }

    public static function engelle(string $sebep): void {
        http_response_code(403);
        header('Content-Type: text/html; charset=utf-8');
        header('X-Robots-Tag: noindex');
        $s = htmlspecialchars($sebep);
        $h = '<!DOCTYPE html><html lang="tr"><head><meta charset="utf-8">'
           . '<meta name="viewport" content="width=device-width,initial-scale=1"><title>Erişim Kontrolü</title><style>'
           . 'html,body{height:100%}body{margin:0;display:flex;align-items:center;justify-content:center;'
           . 'background:#eef2f7;font-family:-apple-system,sans-serif;padding:24px}'
           . '.k{background:#fff;border-radius:14px;padding:28px 22px;max-width:360px;width:100%;text-align:center;'
           . 'box-shadow:0 8px 32px rgba(15,23,42,.1)}.i{font-size:34px;margin-bottom:12px}'
           . 'h1{font-size:17px;color:#0f172a;margin:0 0 8px}p{font-size:13px;color:#64748b;line-height:1.6;margin:0 0 16px}'
           . 'a{display:block;background:#1d4ed8;color:#fff;text-decoration:none;border-radius:10px;padding:12px;font-size:14px;font-weight:600}'
           . 'small{display:block;margin-top:14px;color:#cbd5e1;font-size:10px;font-family:monospace}'
           . '</style></head><body><div class="k"><div class="i">&#129302;</div><h1>Erişim kontrolü</h1>'
           . '<p>Bağlantınız otomatik bir istemci olarak algılandı.</p>'
           . '<a href="' . htmlspecialchars($_SERVER['REQUEST_URI'] ?? '/') . '?bot=0">Devam Et</a>'
           . '<small>' . $s . '</small></div></body></html>';
        echo $h;
        exit;
    }

    public static function challenge(string $donus): void {
        $t = self::token();
        $say = (int)($_COOKIE['_bgt'] ?? 0) + 1;
        $d = htmlspecialchars($donus);
        header('Content-Type: text/html; charset=utf-8');
        header('X-Robots-Tag: noindex');
        header('Set-Cookie: _bgt=' . $say . '; Path=/; Max-Age=1800; SameSite=Lax');
        $h = '<!DOCTYPE html><html lang="tr"><head><meta charset="utf-8">'
           . '<meta name="viewport" content="width=device-width,initial-scale=1"><title>Yükleniyor</title><style>'
           . 'html,body{height:100%}body{margin:0;display:flex;align-items:center;justify-content:center;'
           . 'background:#eef2f7;font-family:-apple-system,sans-serif}.w{text-align:center}'
           . '.r{width:34px;height:34px;border:3px solid #cbd5e1;border-top-color:#1d4ed8;border-radius:50%;'
           . 'margin:0 auto 14px;animation:s .7s linear infinite}@keyframes s{to{transform:rotate(360deg)}}'
           . 'p{font-size:13px;color:#64748b;margin:0}</style></head><body><div class="w"><div class="r"></div>'
           . '<p>Bağlantı doğrulanıyor…</p></div><script>'
           . 'document.cookie="_bg=' . $t . '; Path=/; Max-Age=1800; SameSite=Lax";'
           . 'if(navigator.webdriver===true){document.cookie="_bgw=1; Path=/; Max-Age=1800; SameSite=Lax";}'
           . 'setTimeout(function(){location.replace("' . $d . '");},140);'
           . '</' . 'script></body></html>';
        echo $h;
        exit;
    }
}