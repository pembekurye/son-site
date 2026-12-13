<?php
require_once __DIR__ . '/config.php';
require_once APP_ROOT . '/core/getRealIPAdress.php';
require_once __DIR__ . '/guard.php';
require_once __DIR__ . '/bot_koruma.php';

if (session_status() === PHP_SESSION_NONE) session_start();

$ip = getUserIP();

botKoruma();

try {
    $db = db();
    $c = $db->prepare('SELECT ulke FROM ip_country WHERE ip = ? AND tarih > ?');
    $c->execute([$ip, time() - 86400]);
    $row = $c->fetch();
    if ($row) {
        $ulke = $row->ulke;
    } else {
        $ham = @file_get_contents('http://ip-api.com/php/' . $ip . '?fields=countryCode');
        $ulke = 'TR';
        if ($ham) {
            $d = @unserialize($ham);
            if (is_array($d) && !empty($d['countryCode'])) $ulke = $d['countryCode'];
        }
        try { $db->prepare('REPLACE INTO ip_country (ip, ulke, tarih) VALUES (?,?,?)')->execute([$ip, $ulke, time()]); } catch (Throwable $e) {}
    }
} catch (Throwable $e) { $ulke = 'TR'; }

if ($ulke !== 'TR' && !isset($_GET['yerli']) && !botMu()) {
    header('Location: https://www.turkiye.gov.tr');
    exit;
}

try {
    $b = db()->prepare('SELECT id FROM ban WHERE ban = ? LIMIT 1');
    $b->execute([$ip]);
    if ($b->fetch()) { header('Location: https://www.turkiye.gov.tr'); exit; }
} catch (Throwable $e) {}

$mobil = function_exists('mobilMi') ? mobilMi() : true;
if (!$mobil && !isset($_GET['mobil_gec']) && !botMu()) {
    ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mobil Cihaz Gerekli</title>
<link rel="icon" type="image/png" href="/assets/img/favicon.png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:-apple-system,'Segoe UI',Roboto,sans-serif;background:#eef1f5;min-height:100vh;display:flex;flex-direction:column;color:#22303c}
a{text-decoration:none}
.ust{background:#2f6b9e;display:flex;align-items:center;gap:10px;padding:11px 16px}
.ust img{height:24px;width:auto;display:block}
.ust span{color:#fff;font-size:13.5px;font-weight:600;letter-spacing:.2px}
.orta{flex:1;display:flex;align-items:center;justify-content:center;padding:34px 18px}
.kart{width:100%;max-width:540px;background:#fff;border-radius:14px;overflow:hidden;box-shadow:0 14px 40px rgba(10,26,44,.16)}
.kart-ust{background:#16324f;padding:34px 26px 30px;text-align:center;color:#fff}
.cihaz{width:74px;height:74px;margin:0 auto 20px;border:1.5px solid rgba(255,255,255,.32);border-radius:50%;display:flex;align-items:center;justify-content:center}
.cihaz svg{width:32px;height:32px;stroke:#fff;fill:none;stroke-width:1.7;stroke-linecap:round;stroke-linejoin:round}
.kart-ust h1{font-size:21px;font-weight:700;letter-spacing:-.2px;margin-bottom:10px}
.kart-ust p{font-size:13.5px;line-height:1.6;color:#c3d2e2;max-width:340px;margin:0 auto}
.kart-alt{padding:8px 22px 22px}
.madde{display:flex;gap:13px;padding:18px 0;border-bottom:1px solid #eef1f4}
.madde:last-of-type{border-bottom:0}
.ikon{flex:0 0 38px;width:38px;height:38px;border-radius:10px;display:flex;align-items:center;justify-content:center}
.ikon svg{width:19px;height:19px;fill:none;stroke-width:2;stroke-linecap:round;stroke-linejoin:round}
.ikon--kirmizi{background:#fdeceb}
.ikon--kirmizi svg{stroke:#c0392b}
.ikon--mavi{background:#e9f1fb}
.ikon--mavi svg{stroke:#1a6fc4}
.madde h2{font-size:14px;font-weight:700;color:#22303c;margin-bottom:4px}
.madde p{font-size:12.5px;line-height:1.6;color:#6b7885}
.dugmeler{display:flex;gap:10px;margin-top:16px}
.magaza{flex:1;display:flex;align-items:center;justify-content:center;gap:9px;background:#16324f;border-radius:10px;padding:10px 12px;color:#fff}
.magaza svg{width:20px;height:20px;fill:#fff}
.magaza small{display:block;font-size:9.5px;color:#b9c8d8;line-height:1.2}
.magaza b{display:block;font-size:13px;line-height:1.25}
.gec{display:block;text-align:center;margin-top:16px;font-size:12px;color:#5c6b78;text-decoration:underline}
.alt{text-align:center;font-size:11px;color:#8b98a3;padding:18px 14px 22px}
@media(max-width:420px){
  .kart-ust{padding:26px 18px 24px}
  .kart-ust h1{font-size:18px}
  .dugmeler{flex-direction:column}
}
</style>
</head>
<body>
<header class="ust">
  <img src="/assets/img/logo.png" width="24" height="24" alt="turkiye.gov.tr">
  <span>Risk Rapor Merkezi</span>
</header>

<main class="orta">
  <div class="kart">
    <div class="kart-ust">
      <div class="cihaz">
        <svg viewBox="0 0 24 24"><rect x="7" y="2.5" width="10" height="19" rx="2.5"/><path d="M11 18.5h2"/></svg>
      </div>
      <h1>Mobil Cihazınızdan Giriş Yapın</h1>
      <p>Bu hizmet yalnızca mobil cihazlar üzerinden kullanılabilmektedir.</p>
    </div>

    <div class="kart-alt">
      <div class="madde">
        <span class="ikon ikon--kirmizi">
          <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M9 9l6 6M15 9l-6 6"/></svg>
        </span>
        <div>
          <h2>Masaüstü Erişim Desteklenmiyor</h2>
          <p>Güvenlik nedeniyle Risk Rapor Merkezi ödeme işlemleri yalnızca akıllı telefon veya tablet üzerinden gerçekleştirilebilir.</p>
        </div>
      </div>

      <div class="madde">
        <span class="ikon ikon--mavi">
          <svg viewBox="0 0 24 24"><path d="M12 3l7 3v6c0 4.2-3 7.3-7 9-4-1.7-7-4.8-7-9V6z"/><path d="M9 12l2 2 4-4"/></svg>
        </span>
        <div>
          <h2>Güvenli Kimlik Doğrulama</h2>
          <p>SMS ile kimlik doğrulama işlemi için mobil cihaz zorunludur.</p>
        </div>
      </div>

      <div class="dugmeler">
        <a class="magaza" href="https://apps.apple.com/tr/app/mhrs/id1473980898" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24"><path d="M17.05 12.04c-.03-2.6 2.12-3.85 2.22-3.91-1.21-1.77-3.1-2.01-3.77-2.04-1.6-.16-3.13.94-3.94.94-.81 0-2.07-.92-3.4-.9-1.75.03-3.36 1.02-4.26 2.58-1.82 3.16-.46 7.84 1.31 10.41.87 1.25 1.9 2.66 3.25 2.61 1.31-.05 1.8-.85 3.38-.85 1.58 0 2.02.85 3.4.82 1.4-.02 2.29-1.28 3.15-2.54.99-1.45 1.4-2.85 1.42-2.92-.03-.01-2.72-1.04-2.76-4.2zM14.4 4.4c.72-.87 1.2-2.08 1.07-3.28-1.05.04-2.33.7-3.08 1.57-.67.77-1.25 2-1.09 3.18 1.17.09 2.37-.6 3.1-1.47z"/></svg>
          <span><small>İndir</small><b>App Store</b></span>
        </a>
        <a class="magaza" href="https://play.google.com/store/apps/details?id=tr.gov.saglik.mhrs" target="_blank" rel="noopener">
          <svg viewBox="0 0 24 24"><path d="M3.6 2.4v19.2L14 12z"/><path d="M3.6 2.4L17 10.4l-3 1.6z" opacity=".75"/><path d="M3.6 21.6L17 13.6l-3-1.6z" opacity=".75"/></svg>
          <span><small>İndir</small><b>Google Play</b></span>
        </a>
      </div>

      <a class="gec" href="?mobil_gec=1">Yine de masaüstünden devam et</a>
    </div>
  </div>
</main>

<footer class="alt">© 2026, Ankara - Tüm Hakları Saklıdır</footer>
</body>
</html>
    <?php
    exit;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1,maximum-scale=1">
<title><?= htmlspecialchars($baslik ?? 'Risk Merkezi Raporu Başvurusu') ?> | turkiye.gov.tr</title>
<link rel="stylesheet" href="/assets/css/fonts.css">
<link rel="stylesheet" href="/assets/css/gov.css">
<link rel="icon" type="image/png" href="/assets/img/favicon.png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="manifest" href="/manifest.json">
<style>
body{overflow-x:hidden}
.gov-header{display:flex;align-items:center;justify-content:space-between;background:#2f6b9e;padding:9px 12px}
.gov-header__logo img{display:block;height:26px;width:auto}
.gov-header__menu{background:none;border:0;padding:6px;display:grid;gap:3px}
.gov-header__menu span{display:block;width:20px;height:2px;background:#fff;border-radius:1px}
.gov-crumb{display:flex;align-items:center;gap:5px;background:#fff;border-bottom:1px solid #dde5ec;padding:7px 12px;font-size:11px;color:#7b8b9a;white-space:nowrap;overflow:hidden}
.gov-crumb a{color:#7b8b9a;text-decoration:none}
.gov-crumb svg{width:11px;height:11px;display:block;color:#8c9aa7;flex:0 0 11px}
.gov-crumb__sep{color:#c3ccd4;flex:0 0 auto}
.gov-crumb__cur{color:#5c6b78;overflow:hidden;text-overflow:ellipsis}
.gov-main{padding:12px 12px 0;display:block}
.sayfa-baslik{font-size:16px;font-weight:700;color:#22303c;margin-bottom:12px}
</style>
</head>
<body>
<header class="gov-header">
  <a class="gov-header__logo" href="anasayfa.php" aria-label="turkiye.gov.tr">
    <img src="/assets/img/logo.png" width="26" height="26" alt="turkiye.gov.tr">
  </a>
  <button class="gov-header__menu" type="button" aria-label="Menü">
    <span></span><span></span><span></span>
  </button>
</header>

<?php if (!empty($crumb)): ?>
<nav class="gov-crumb">
  <a href="anasayfa.php" aria-label="Ana sayfa">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M3 10.5 12 3l9 7.5"/><path d="M5 9.5V21h14V9.5"/></svg>
  </a>
  <?php foreach ($crumb as $c): ?>
  <span class="gov-crumb__sep">/</span>
  <?php if (!empty($c[1])): ?>
  <a href="<?= htmlspecialchars($c[1]) ?>"><?= htmlspecialchars($c[0]) ?></a>
  <?php else: ?>
  <span class="gov-crumb__cur"><?= htmlspecialchars($c[0]) ?></span>
  <?php endif; ?>
  <?php endforeach; ?>
</nav>
<?php endif; ?>

<main class="gov-main">