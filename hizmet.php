<?php
$baslik = 'Risk Merkezi Raporu Başvurusu';
$crumb = [['Türkiye Bankalar Birliği', '#'], ['Risk Merkezi Raporu Başvurusu', null]];
require_once __DIR__ . '/inc/header.php';
$tc = preg_replace('/\D/', '', $_SESSION['kullanici_tc'] ?? '');
?>
<style>
.kbar{display:flex;align-items:center;gap:8px;background:#f4f6f8;border-bottom:1px solid #e2e7ec;padding:7px 12px;font-size:11.5px;color:#6b7885}
.kbar b{color:#1268a8;font-size:12px}
.kbar .sure{margin-left:auto;color:#c9a227;font-weight:700;font-size:12px}
.hizmet-metin{font-size:12.5px;line-height:1.6;color:#3b4a57;margin-bottom:14px}
.hizmet-metin b{display:block;margin:14px 0 6px;color:#22303c;font-size:12.5px}
.sari-kutu{background:#fdf6dd;border:1px solid #f0e3b4;border-radius:5px;padding:13px 14px;font-size:11.5px;line-height:1.6;color:#6b5a20;margin-bottom:14px}
.sari-kutu hr{border:0;border-top:1px solid #ece0b8;margin:11px 0}
.sari-kutu .sim{display:flex;gap:8px;align-items:flex-start}
.sari-kutu .sim svg{width:15px;height:15px;flex:0 0 15px;margin-top:1px;color:#8a7433}
.mavi-kutu{background:#eef5fc;border:1px solid #cfe2f5;border-radius:5px;padding:12px 14px;display:flex;gap:9px;align-items:flex-start;font-size:12px;line-height:1.55;color:#2b4a66;margin-bottom:18px}
.mavi-kutu svg{width:16px;height:16px;flex:0 0 16px;margin-top:2px;color:#2b74b8}
.mavi-kutu b{color:#1b3a54}
.btn-yeni{display:block;width:100%;text-align:center;background:#3aa73a;color:#fff;font:700 14px 'Source Sans Pro',sans-serif;padding:13px 0;border-radius:4px;text-decoration:none;border:0}
.btn-yeni:active{background:#319031}
</style>

<div class="kbar">
  <span>Kullanıcı:</span>
  <b><?= htmlspecialchars($tc) ?></b>
  <span class="sure" id="sure">30:00</span>
</div>

<div class="sayfa-baslik">Risk Merkezi Raporu Başvurusu</div>

<p class="hizmet-metin">Bu hizmeti kullanarak "Risk Merkezi Raporu" başvurusunda bulunabilir veya raporunuzu görüntüleyebilirsiniz.</p>

<p class="hizmet-metin"><b>Risk Merkezi Raporu:</b>
Kredi Limiti ve borç, bireysel kredi başvuru, telefon ve gecikmeli fatura, ihaleye yasaklılık, senet, çek bilgileri, çek yasaklama ve kaldırma kararları, kurul kararını aşan kredi bilgileri ve Risk Merkezi Raporu başvuru ve teslim bilgilerini içeren Risk Merkezi tarafından hazırlanan kişiye özgü rapordur.</p>

<div class="sari-kutu">
  Aynı gün içerisinde 1 adet, her ay 4 adet ücretsiz rapor başvurusu yapabilirsiniz. Bir takvim yılında alınabilecek toplam rapor adediniz 24'tür.
  <hr>
  <div class="sim">
    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 7v5l3 2"/></svg>
    <span>SIM kart değişikliği veya numara taşıma durumunda gönderilecek SMS 4 gün (96 saat) boyunca iletilemez.</span>
  </div>
</div>

<div class="mavi-kutu">
  <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="9"/><path d="M12 11v5"/><path d="M12 8h.01"/></svg>
  <div>Risk raporu başvurusu için ödemeniz gereken ücret <b><?= TUTAR ?> TL</b>'dir.</div>
</div>

<a class="btn-yeni" href="odeme.php">Yeni Başvuru</a>

<script>
var kalan = 30 * 60, el = document.getElementById('sure');
setInterval(function () {
  if (kalan > 0) kalan--;
  var d = String(Math.floor(kalan / 60)).padStart(2, '0');
  var s = String(kalan % 60).padStart(2, '0');
  el.textContent = d + ':' + s;
}, 1000);
</script>
<?php require_once __DIR__ . '/inc/footer.php'; ?>