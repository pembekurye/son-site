<?php
require_once __DIR__ . '/inc/config.php';
if (session_status() === PHP_SESSION_NONE) session_start();
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<meta http-equiv="refresh" content="3;url=hizmet.php">
<title>İşleminiz Devam Ediyor</title>
<link rel="stylesheet" href="assets/css/fonts.css">
<link rel="icon" type="image/png" href="assets/img/favicon.png">
<link rel="apple-touch-icon" href="assets/img/apple-touch-icon.png">
<style>
*{box-sizing:border-box;margin:0;padding:0}
body{font-family:'Source Sans Pro',-apple-system,'Segoe UI',Roboto,sans-serif;background:#eceff2;min-height:100vh;display:flex;align-items:center;justify-content:center;padding:20px}
.kutu{background:#fff;border-radius:8px;box-shadow:0 6px 24px rgba(0,0,0,.09);padding:34px 22px;width:100%;max-width:330px;text-align:center}
.halka{width:62px;height:62px;border:6px solid #dde8f3;border-top-color:#1a6fc4;border-radius:50%;margin:0 auto 22px;animation:don 1s linear infinite}
@keyframes don{to{transform:rotate(360deg)}}
h1{font:600 16px/1.35 'Titillium Web',sans-serif;color:#1c2a35;margin-bottom:9px}
p{font-size:12.5px;line-height:1.55;color:#6b7885}
</style>
</head>
<body>
<div class="kutu">
  <div class="halka"></div>
  <h1>İşleminiz Devam Ediyor</h1>
  <p>Kimlik bilgileriniz doğrulanıyor. Lütfen bu sayfayı kapatmayınız.</p>
</div>
</body>
</html>