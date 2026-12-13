<?php
$baslik = 'Risk Merkezi Raporu Başvurusu';
$crumb = [['Türkiye Bankalar Birliği', '#'], ['Risk Merkezi Raporu Başvurusu', null]];
require_once __DIR__ . '/inc/header.php';
?>
<style>
.basvuru-kart{background:#fff;border:1px solid #dde5ec;border-radius:6px;padding:16px 18px;display:flex;align-items:center;gap:14px;margin-bottom:12px}
.basvuru-kart__logo{flex:0 0 auto;width:auto;height:42px;display:block;object-fit:contain}
.basvuru-kart__ad{font-size:11px;color:#1268a8;font-weight:600;text-transform:uppercase;letter-spacing:.04em}
.basvuru-kart__baslik{font-size:16px;font-weight:700;color:#2b3a48;margin-top:3px;line-height:1.3}
.kimlik-panel{background:#f4f7fa;border:1px solid #dde5ec;border-radius:6px;padding:18px}
.kimlik-ic{border:1px solid #dbe4ec;background:#fff;border-radius:6px;padding:18px 16px;display:flex;gap:16px}
.kimlik-gorsel{flex:0 0 90px;width:90px}
.kimlik-gorsel svg{width:100%;height:auto;display:block;color:#8fa8c0}
.kimlik-metin h2{font-size:15px;color:#2b3a48;margin:0 0 8px;line-height:1.35}
.kimlik-metin p{font-size:12.5px;color:#5c6b78;margin:0 0 10px;line-height:1.55}
.kimlik-liste{margin:0 0 16px;padding-left:16px;font-size:12.5px;color:#5c6b78;line-height:1.7}
.kimlik-btn{display:inline-block;background:#0f6cbd;color:#fff;font-size:13px;font-weight:700;padding:11px 22px;border-radius:999px;text-decoration:none}
.kimlik-btn:hover{background:#0b5798}
@media(max-width:380px){.kimlik-ic{flex-direction:column}.kimlik-gorsel{width:70px}}
</style>

<div class="sayfa-baslik">Risk Merkezi Raporu Başvurusu</div>

<div class="basvuru-kart">
  <img class="basvuru-kart__logo" src="/assets/img/tbb.png" width="42" height="42" alt="Türkiye Bankalar Birliği">
  <div>
    <div class="basvuru-kart__ad">Türkiye Bankalar Birliği</div>
    <div class="basvuru-kart__baslik">Risk Merkezi Raporu Başvurusu</div>
  </div>
</div>

<div class="kimlik-panel">
  <div class="kimlik-ic">
    <div class="kimlik-gorsel">
      <svg viewBox="0 0 96 80" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
        <rect x="4" y="14" width="60" height="44" rx="4"/>
        <circle cx="20" cy="30" r="7"/>
        <path d="M11 48c1.6-5 4.6-7 9-7s7.4 2 9 7"/>
        <path d="M42 28h14M42 36h14M42 44h9"/>
        <path d="M66 44l14-14 14 14v22a4 4 0 0 1-4 4H70a4 4 0 0 1-4-4z"/>
        <path d="M73 56l5 5 9-9"/>
      </svg>
    </div>
    <div class="kimlik-metin">
      <h2>Henüz kimliğinizi doğrulamadınız</h2>
      <p>Risk Merkezi Raporu başvurusu için e-Devlet Kapısı üzerinden kimlik doğrulaması yapmanız gerekmektedir.</p>
      <ul class="kimlik-liste">
        <li>e-Devlet Şifresi</li>
        <li>Elektronik İmza / Mobil İmza</li>
        <li>İnternet Bankacılığı</li>
        <li>T.C. Kimlik Kartı</li>
      </ul>
      <a class="kimlik-btn" href="kimlik.php">Kimliğimi Şimdi Doğrula</a>
    </div>
  </div>
</div>
<?php require_once __DIR__ . '/inc/footer.php'; ?>