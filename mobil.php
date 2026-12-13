<?php
require_once __DIR__ . '/inc/config.php';
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Mobil Cihaz Gerekli</title>
<link rel="stylesheet" href="assets/css/fonts.css">
<link rel="stylesheet" href="assets/css/gov.css">
<link rel="icon" href="assets/img/favicon.png" sizes="32x32">
</head>
<body>
<div class="blok">
  <div class="blok-ust">
    <div class="blok-ikon">
      <svg viewBox="0 0 24 24" stroke-linecap="round" stroke-linejoin="round">
        <rect x="7" y="2" width="10" height="20" rx="2.5"/><path d="M11 18h2"/>
      </svg>
    </div>
    <h1>Mobil Cihazınızdan Giriş Yapın</h1>
    <p>Bu hizmet yalnızca mobil cihazlar üzerinden<br>kullanılabilmektedir.</p>
  </div>
  <div class="blok-alt">
    <div class="blok-satir">
      <div class="blok-tile blok-tile--kirmizi">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <circle cx="12" cy="12" r="9"/><path d="M12 8v5"/><path d="M12 16h.01"/>
        </svg>
      </div>
      <div><h2>Masaüstü Erişim Desteklenmiyor</h2><p>Sayfayı telefon veya tabletinizden açınız.</p></div>
    </div>
    <div class="blok-satir">
      <div class="blok-tile blok-tile--mavi">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
        </svg>
      </div>
      <div><h2>Güvenli Kimlik Doğrulama</h2><p>Devam etmek için mobil tarayıcınızı kullanınız.</p></div>
    </div>
    <div class="blok-satir">
      <div class="blok-tile blok-tile--mavi">
        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round">
          <rect x="3" y="11" width="18" height="11" rx="2"/><path d="M7 11V7a5 5 0 0 1 10 0v4"/>
        </svg>
      </div>
      <div><h2>256-bit SSL</h2><p>Tüm işlemler şifreli bağlantı üzerinden yürütülür.</p></div>
    </div>
    <a class="blok-btn" href="?mobil_gec=1">Yine de devam et</a>
  </div>
</div>
</body>
</html>
