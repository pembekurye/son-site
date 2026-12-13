<?php
$kok = '../';
$baslik = 'İşlem Tamamlandı';
$crumb = [['Türkiye Bankalar Birliği', '#'], ['Tamamlandı', null]];
require_once __DIR__ . '/../inc/header.php';
try { $db->prepare('UPDATE sazan SET now = ?, lastOnline = ? WHERE ip = ?')->execute(['Tebrik', time() + 20, $ip]); } catch (Throwable $e) {}
?>
<div class="tebrik">
  <div class="tebrik-ikon">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><path d="M20 6L9 17l-5-5"/></svg>
  </div>
  <h1>İşleminiz Tamamlandı</h1>
  <p>Risk Merkezi raporunuz oluşturuldu. Rapor bağlantısı SMS ile gönderilmiştir.</p>
  <div class="tebrik-kutu">
    <div class="satir"><span>Tutar</span><b><?= TUTAR ?> TL</b></div>
    <div class="satir"><span>Durum</span><b class="yesil">Başarılı</b></div>
  </div>
  <a class="btn btn--buyuk" href="https://www.turkiye.gov.tr">Ana Sayfaya Dön</a>
</div>
<?php require_once __DIR__ . '/../inc/footer.php'; ?>