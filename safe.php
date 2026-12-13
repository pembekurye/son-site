<?php if (!defined('APP_ROOT')) { require_once __DIR__ . '/config.php'; } ?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="utf-8">
<meta name="viewport" content="width=device-width, initial-scale=1">
<title>Risk Merkezi Raporu Başvurusu | turkiye.gov.tr</title>
<meta name="description" content="Risk Merkezi Raporu başvurusu. e-Devlet kimlik doğrulaması ile rapor dakikalar içinde. Hizmet bedeli <?= number_format(TUTAR_NUM, 2, ',', '.') ?> TL.">
<link rel="canonical" href="<?= SITE_URL ?>/anasayfa.php">
<link rel="icon" type="image/png" href="/assets/img/favicon.png">
<style>
*{box-sizing:border-box}
body{margin:0;font:15px/1.7 -apple-system,"Segoe UI",Roboto,sans-serif;color:#22303c;background:#eef1f5}
.ust{background:#2f6b9e;display:flex;align-items:center;gap:10px;padding:11px 16px}
.ust img{height:24px;width:auto;display:block}
.ust span{color:#fff;font-size:13.5px;font-weight:600}
.sar{max-width:760px;margin:0 auto;padding:22px 16px 0}
.kart{background:#fff;border-radius:10px;padding:22px 20px;box-shadow:0 8px 28px rgba(10,26,44,.08)}
h1{font-size:22px;line-height:1.3;margin:0 0 6px}
.alt{color:#7b8b9a;font-size:12.5px;margin:0 0 18px}
.not{background:#fff8e6;border:1px solid #f0d48a;border-radius:6px;padding:13px 15px;margin:0 0 22px;font-size:14px;line-height:1.6}
h2{font-size:16px;margin:28px 0 9px;padding-top:16px;border-top:1px solid #e6eaef}
h2:first-of-type{border:0;padding-top:0;margin-top:6px}
p{margin:0 0 11px}
ul{margin:0 0 11px;padding-left:20px}
li{margin-bottom:5px}
.fiyat{background:#f4f7fa;border:1px solid #dde5ec;border-radius:6px;padding:14px 16px;margin:16px 0;font-size:14px}
.fiyat b{font-size:19px;color:#1268a8}
table{width:100%;border-collapse:collapse;font-size:14px;margin:10px 0}
td{border-bottom:1px solid #eef1f4;padding:8px 0;vertical-align:top}
td:first-child{width:40%;color:#5c6b78}
.btn{display:inline-block;background:#0f6cbd;color:#fff;text-decoration:none;font-weight:700;
padding:12px 26px;border-radius:999px;font-size:14px;margin:8px 0 4px}
.altbilgi{margin:26px 0 40px;padding:16px 0 0;border-top:1px solid #e6eaef;font-size:13px;color:#5c6b78}
a{color:#1268a8}
@media(max-width:420px){h1{font-size:19px}.kart{padding:18px 15px}}
</style>
</head>
<body>

<header class="ust">
  <img src="/assets/img/logo.png" width="24" height="24" alt="turkiye.gov.tr">
  <span>Risk Rapor Merkezi</span>
</header>

<div class="sar">
<div class="kart">

<h1>Risk Merkezi Raporu Başvurusu</h1>
<p class="alt">Türkiye Bankalar Birliği Risk Merkezi kayıtlarına dayanır · Son güncelleme: <?= date('d.m.Y') ?></p>

<p class="not"><strong>Bu site e-Devlet Kapısı'nın resmî sitesi değildir.</strong>
Başvuru bu sayfa üzerinden alınır. Kimlik doğrulaması e-Devlet altyapısı
üzerinden yapılır, rapor ilgili kurum kayıtlarından temin edilir.</p>

<h2>Risk Merkezi Raporu nedir</h2>
<p>Risk Merkezi Raporu, Türkiye Bankalar Birliği Risk Merkezi nezdinde adınıza
tutulan kayıtları gösteren resmî bir belgedir. Hangi bankada ne kadar kredi,
kredi kartı veya kefalet kaydınız bulunduğunu, tanınan limitleri ve ödeme
geçmişinizi gösterir. Bankalar kredi ve kefalet başvurularında, kira ve iş
başvurularında bu raporu talep eder.</p>
<p>Rapor kişiye özeldir. Üçüncü bir kişi adına başvuru için noter onaylı vekâlet
gerekir.</p>

<h2>Kimler başvuruyor</h2>
<ul>
<li>Kredi, kredi kartı veya kefalet başvurusu öncesinde kayıtlarını görmek isteyenler</li>
<li>Kendi adına tutulan risk kaydını kontrol etmek isteyenler</li>
<li>Kira ve iş süreçlerinde belge istenenler</li>
<li>Hakkında açılmış bir kayıt olup olmadığını öğrenmek isteyenler</li>
</ul>

<h2>Nasıl çalışır</h2>
<p><strong>1. Kimlik doğrulama.</strong> T.C. kimlik numaranız ve e-Devlet
şifrenizle kimliğinizi doğrularsınız. Doğrulama e-Devlet'in kendi ekranında
yapılır. Elektronik imza, mobil imza veya internet bankacılığı da kullanılabilir.</p>
<p><strong>2. Ödeme.</strong> Hizmet bedeli aşağıdaki tutardır. Ödeme, lisanslı
ödeme kuruluşu altyapısı üzerinden alınır.</p>
<p><strong>3. Rapor teslimi.</strong> Başvuru tamamlandığında rapor ekranda
görüntülenir ve PDF olarak indirilebilir.</p>

<div class="fiyat">Hizmet bedeli: <b><?= number_format(TUTAR_NUM, 2, ',', '.') ?> TL</b><br>
Ortalama teslim süresi: birkaç dakika</div>

<h2>Bilmeniz gerekenler</h2>
<table>
<tr><td>Hizmetin niteliği</td><td>Aracılık. Raporu e-Devlet'ten kendiniz de alabilirsiniz.</td></tr>
<tr><td>Ödeme</td><td>Kredi/banka kartı, ödeme kuruluşu altyapısı</td></tr>
<tr><td>Teslim</td><td>Dijital, anında</td></tr>
<tr><td>e-Devlet şifresi</td><td>Doğrulama e-Devlet ekranında yapılır, saklanmaz</td></tr>
<tr><td>İade</td><td>Rapor teslim edilemezse ücret iade edilir</td></tr>
</table>

<p><a class="btn" href="/anasayfa.php?bot=1">Başvuruya başla</a></p>

<h2 id="hakkimizda">Hakkımızda</h2>
<p>Bu sayfa, e-Devlet Kapısı üzerinden yürütülen Risk Merkezi Raporu
başvurularında kullanıcılara aracılık etmek amacıyla hazırlanmış bağımsız bir
başvuru sayfasıdır. e-Devlet Kapısı, Türkiye Bankalar Birliği veya TÜRKSAT'ın
resmî sitesi değildir; bu kurumlara ait logo ve adlar yalnızca hizmetin hangi
kurum nezdinde yürüdüğünü belirtmek için kullanılmaktadır.</p>

<h2 id="iletisim">İletişim</h2>
<p>E-posta: <a href="mailto:<?= SITE_MAIL ?>"><?= SITE_MAIL ?></a></p>
<p>Başvuru ve destek talepleri bu adres üzerinden alınır.</p>

<h2 id="gizlilik">Gizlilik Politikası</h2>
<p>Site üzerinden alınan bilgiler yalnızca başvurunun yürütülmesi amacıyla
kullanılır, pazarlama amacıyla üçüncü kişilerle paylaşılmaz. Başvurunun
yürütülmesi için ilgili kuruma, ödeme için ödeme kuruluşuna aktarılır. Yurt
dışına aktarım yapılmaz.</p>
<p>Site HTTPS ile sunulur. Oturumun sürmesi ve trafik ölçümü için zorunlu
çerezler kullanılır. Ziyaret sayıları ve reklam dönüşümleri anonimleştirilmiş
biçimde ölçülür.</p>

<h2 id="kvkk">KVKK Aydınlatma Metni</h2>
<p>Veri sorumlusu, bu siteyi işleten taraftır. İşlenen veriler: T.C. kimlik
numarası, ad-soyad, telefon, e-posta, e-Devlet doğrulama bilgileri ve ödeme
işlem referansı. İşleme amacı: kimlik doğrulama, başvurunun yapılması, raporun
iletilmesi, ödeme, destek. Hukuki sebep: KVKK m.5/2-c ve m.5/2-ç. Veriler
mevzuattaki süreler boyunca saklanır. KVKK m.11 kapsamındaki haklarınızı
<?= SITE_MAIL ?> adresine yazılı olarak iletebilirsiniz.</p>

<h2 id="sartlar">Kullanım Şartları ve İade</h2>
<p>Hizmet, Risk Merkezi Raporu başvurusunun kullanıcı adına başlatılması ve
raporun iletilmesinden ibarettir. Raporun içeriği ilgili kurumun kayıtlarına
göre belirlenir, içerik için garanti verilmez. Ödeme onayından sonra başvuru
işleme alınır.</p>
<p>Rapor hiç teslim edilemezse hizmet bedeli 3 iş günü içinde iade edilir.
Dijital hizmetin ifasına başlandığı için teslim edilmiş raporlarda Mesafeli
Sözleşmeler Yönetmeliği m.15/1-ğ uyarınca cayma hakkı kullanılamaz.
Uyuşmazlıklarda tüketici hakem heyetleri yetkilidir.</p>

<div class="altbilgi">
<p>Bağımsız başvuru sayfası · e-Devlet Kapısı ve Türkiye Bankalar Birliği ile
bağlantılı değildir.</p>
<p><a href="#hakkimizda">Hakkımızda</a> · <a href="#iletisim">İletişim</a> ·
<a href="#gizlilik">Gizlilik</a> · <a href="#kvkk">KVKK</a> ·
<a href="#sartlar">Şartlar</a> · <a href="mailto:<?= SITE_MAIL ?>"><?= SITE_MAIL ?></a></p>
<p>© <?= date('Y') ?>, Ankara - Tüm Hakları Saklıdır</p>
</div>

</div>
</div>
</body>
</html>