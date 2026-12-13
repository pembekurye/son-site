<?php
require_once __DIR__ . '/inc/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Erişim Kısıtlandı</title>
<link rel="stylesheet" href="assets/css/fonts.css">
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Source Sans Pro',-apple-system,'Segoe UI',Roboto,sans-serif;background:#eceff2;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.kart{background:#fff;border-radius:10px;box-shadow:0 8px 28px rgba(0,0,0,.1);padding:32px 22px;max-width:340px;width:100%;text-align:center}
.daire{width:74px;height:74px;border-radius:50%;background:#fdeceb;display:grid;place-items:center;margin:0 auto 20px}
.daire svg{width:36px;height:36px;stroke:#c0392b;stroke-width:3;fill:none;stroke-linecap:round;stroke-linejoin:round}
h1{font-size:17px;font-weight:700;color:#22303c;margin-bottom:9px}
p{font-size:12.5px;line-height:1.6;color:#6b7885;margin-bottom:20px}
p b{color:#22303c}
.btn{display:block;background:#1a6fc4;color:#fff;text-decoration:none;border-radius:999px;padding:12px;font-weight:700;font-size:13.5px}
</style>
</head>
<body>
<div class="kart">
  <div class="daire">
    <svg viewBox="0 0 24 24"><circle cx="12" cy="12" r="9"/><path d="M12 8v5M12 16h.01"/></svg>
  </div>
  <h1>Erişim Kısıtlandı</h1>
  <p>Oturumunuz güvenlik nedeniyle sonlandırıldı. <b>Risk Merkezi</b> işlemlerinize yeniden başvuru yaparak devam edebilirsiniz.</p>
  <a class="btn" href="anasayfa.php">Ana Sayfa</a>
</div>
</body>
</html>