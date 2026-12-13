<?php
require_once __DIR__ . '/inc/config.php';
require_once APP_ROOT . '/core/BotGuard.php';
if (session_status() === PHP_SESSION_NONE) session_start();
if (!empty($_SESSION['admin_login'])) { header('Location: panel/index.php'); exit; }

$err = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (!BotGuard::hpKontrol($_POST)) {
        $err = 'Doğrulama başarısız, tekrar deneyin.';
    } elseif (!csrfKontrol()) {
        $err = 'Oturum doğrulaması başarısız, tekrar deneyin.';
    } else {
        $kul  = trim($_POST['kul'] ?? '');
        $pass = (string)($_POST['pass'] ?? '');
        if ($kul !== '' && $pass !== '') {
            $s = db()->prepare('SELECT * FROM admin_users WHERE kullanici_adi = ?');
            $s->execute([$kul]);
            $u = $s->fetch();
            if ($u && sifreDogrula($pass, (string)$u->sifre)) {
                $kayitli = (string)$u->sifre;
                if (!hashBicimiMi($kayitli) || password_needs_rehash($kayitli, PASSWORD_DEFAULT)) {
                    try { db()->prepare('UPDATE admin_users SET sifre = ? WHERE id = ?')->execute([sifreHash($pass), $u->id]); } catch (Throwable $e) {}
                }
                session_regenerate_id(true);
                $_SESSION['admin_login'] = true;
                $_SESSION['admin_user']  = $kul;
                $_SESSION['admin_ip']    = realIP();
                header('Location: panel/index.php');
                exit;
            }
            $err = 'Kullanıcı adı veya şifre hatalı!';
        } else {
            $err = 'Tüm alanları doldurun!';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Yönetim Girişi</title>
<link rel="stylesheet" href="/assets/css/fonts.css">
<link rel="stylesheet" href="/assets/css/gov.css">
<link rel="icon" href="/assets/img/favicon.png" sizes="32x32">
<style>
body{background:#0d1320;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.kart{background:#151d2c;border:1px solid #23304a;border-radius:14px;padding:34px 26px;width:100%;max-width:360px}
.logo{text-align:center;margin-bottom:22px}
.logo img{width:44px;height:44px;object-fit:contain}
.logo h2{color:#e7ecf3;font:600 17px/1.3 var(--font-gov);margin:10px 0 2px}
.logo p{color:#64748b;font-size:12px;margin:0}
label{display:block;color:#8595a8;font-size:11px;font-weight:600;text-transform:uppercase;letter-spacing:.4px;margin:0 0 6px}
input{width:100%;background:#0f1724;border:1px solid #2a3750;border-radius:8px;padding:11px 12px;color:#e7ecf3;font-size:14px;outline:none;margin-bottom:14px}
input:focus{border-color:#2f6b9e}
button{width:100%;background:#1a5c96;border:0;border-radius:8px;padding:12px;color:#fff;font:600 14px var(--font-body);cursor:pointer}
.hata{background:#3a1a1f;border:1px solid #6b2b33;border-radius:8px;padding:9px 12px;color:#f0857f;font-size:12px;margin-bottom:14px}
</style>
</head>
<body>
<div class="kart">
  <div class="logo"><img src="/assets/img/kalkan.svg" alt="" style="width:44px;height:44px"><h2>Yönetim Paneli</h2><p>Devam etmek için giriş yapın</p></div>
  <?php if ($err): ?><div class="hata"><?= htmlspecialchars($err) ?></div><?php endif; ?>
  <form method="post">
    <?= BotGuard::hpAlani() ?>
    <?= csrfAlan() ?>
    <label>Kullanıcı Adı</label>
    <input type="text" name="kul" autocomplete="off" required>
    <label>Şifre</label>
    <input type="password" name="pass" required>
    <button type="submit">Giriş Yap</button>
  </form>
</div>
</body>
</html>