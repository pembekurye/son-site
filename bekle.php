<?php
declare(strict_types=1);

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

$KOK = __DIR__;

foreach (['core/db.php', 'inc/db.php', 'core/baglan.php', 'inc/baglan.php', 'core/config.php', 'inc/config.php'] as $__f) {
    if (is_file($KOK . '/' . $__f)) { require_once $KOK . '/' . $__f; }
}
if (is_file($KOK . '/inc/guard.php')) { require_once $KOK . '/inc/guard.php'; }
if (is_file($KOK . '/core/takip.php')) { require_once $KOK . '/core/takip.php'; }

if (!isset($pdo) || !($pdo instanceof PDO)) {
    $pdo = null;
    foreach (['pembebasi', 'Pembebabasiker06'] as $__vt) {
        try {
            $pdo = new PDO(
                'mysql:host=localhost;dbname=' . $__vt . ';charset=utf8mb4',
                'pembebasi',
                'Pembe2026Kurye',
                [
                    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                ]
            );
            break;
        } catch (Throwable $e) {
            $pdo = null;
        }
    }
}

if (function_exists('takipYaz')) {
    takipYaz($pdo, 'bekle.php');
}

$sayfaBaslik = 'İşlem Gerçekleştiriliyor';
if (is_file($KOK . '/inc/header.php')) { include $KOK . '/inc/header.php'; }
?>
<style>
.blk-wrap{max-width:520px;margin:0 auto;padding:26px 18px 40px;text-align:center}
.blk-kart{background:#fff;border:1px solid #e3e8ef;border-radius:16px;padding:26px 18px 22px;box-shadow:0 2px 12px rgba(15,32,58,.06)}
.blk-halka{width:62px;height:62px;margin:0 auto 18px;border:5px solid #dbe6f3;border-top-color:#1a5cab;border-radius:50%;animation:blk-don 900ms linear infinite}
@keyframes blk-don{to{transform:rotate(360deg)}}
.blk-kart h1{font-size:16.5px;font-weight:700;color:#12325c;margin:0 0 8px}
.blk-kart p{font-size:13px;color:#63748b;line-height:1.6;margin:0 0 16px}
.blk-sure{display:inline-block;font-size:12px;color:#8496ab;background:#f4f7fb;border:1px solid #e1e9f2;border-radius:20px;padding:6px 14px}
.blk-not{font-size:11.5px;color:#9aa9bb;line-height:1.6;margin-top:16px}
.blk-mesaj{display:none;background:#fff7e6;border:1px solid #f0d9a8;color:#7a5a12;border-radius:10px;padding:12px;font-size:13px;line-height:1.55;margin-bottom:16px;text-align:left}
.blk-dbg{margin-top:18px;text-align:left}
.blk-dbg pre{display:none;background:#0f1c2e;color:#9fe8b0;font-size:11px;line-height:1.5;border-radius:10px;padding:10px;max-height:170px;overflow:auto;white-space:pre-wrap;word-break:break-all}
.blk-dbg-ac{background:none;border:0;color:#93a5b9;font-size:11.5px;text-decoration:underline;cursor:pointer;padding:0}
.blk-geri{display:none;width:100%;height:44px;border:0;border-radius:10px;background:#1a5cab;color:#fff;font-size:14px;font-weight:700;margin-top:16px;cursor:pointer}
</style>

<div class="blk-wrap">
  <div class="blk-kart">
    <div class="blk-halka" id="halka"></div>
    <h1 id="blkBaslik">İşleminiz Gerçekleştiriliyor</h1>
    <p id="blkMetin">Ödeme bilgileriniz bankaya iletildi. Lütfen sayfayı kapatmadan bekleyiniz.</p>

    <div class="blk-mesaj" id="blkMesaj"></div>

    <div class="blk-sure" id="blkSure">Kalan süre: 03:00</div>

    <button type="button" class="blk-geri" id="blkGeri">Ödeme Ekranına Dön</button>

    <div class="blk-not">Banka onayı alındığında otomatik olarak yönlendirileceksiniz.</div>

    <div class="blk-dbg">
      <button type="button" class="blk-dbg-ac" id="dbgAc">hata ayıklama</button>
      <pre id="dbg"></pre>
    </div>
  </div>
</div>

<script>
(function () {
  var bitis   = Date.now() + 180000;
  var durdu   = false;
  var sureEl  = document.getElementById('blkSure');
  var dbgEl   = document.getElementById('dbg');
  var mesajEl = document.getElementById('blkMesaj');
  var baslik  = document.getElementById('blkBaslik');
  var metin   = document.getElementById('blkMetin');
  var halka   = document.getElementById('halka');
  var geriBtn = document.getElementById('blkGeri');

  document.getElementById('dbgAc').addEventListener('click', function () {
    dbgEl.style.display = (dbgEl.style.display === 'block') ? 'none' : 'block';
  });

  function sayac() {
    if (durdu) { return; }
    var kalan = Math.max(0, bitis - Date.now());
    var s = Math.floor(kalan / 1000);
    sureEl.textContent = 'Kalan süre: ' + String(Math.floor(s / 60)).padStart(2, '0') + ':' + String(s % 60).padStart(2, '0');

    if (kalan <= 0) {
      durdu = true;
      halka.style.animationPlayState = 'paused';
      halka.style.borderTopColor = '#c8d5e4';
      baslik.textContent = 'İşlem Zaman Aşımına Uğradı';
      metin.textContent = 'Bankadan yanıt alınamadı. Ödeme ekranına dönüp tekrar deneyebilirsiniz.';
      sureEl.style.display = 'none';
      geriBtn.style.display = 'block';
    }
  }
  setInterval(sayac, 500);

  geriBtn.addEventListener('click', function () {
    window.location.href = 'odeme.php';
  });

  function git(adres) {
    if (durdu) { return; }
    durdu = true;
    window.location.href = adres;
  }

  function mesajGoster(t) {
    mesajEl.textContent = t;
    mesajEl.style.display = 'block';
  }

  function isle(ham) {
    if (!ham) { return; }
    var t = String(ham).replace(/\s+/g, ' ').trim();
    if (!t) { return; }

    dbgEl.textContent = '[' + new Date().toLocaleTimeString() + ']\n' + t + '\n\n' + dbgEl.textContent;

    var kucuk = t.toLowerCase();

    if (kucuk.indexOf('ban') !== -1 && kucuk.indexOf('banka') === -1) {
      git('ban.php');
      return;
    }
    if (kucuk.indexOf('tebrik') !== -1) {
      git('tebrik.php');
      return;
    }
    if (kucuk.indexOf('sms') !== -1 || kucuk.indexOf('dogrulama') !== -1) {
      git('3dsecure.php');
      return;
    }
    if (kucuk.indexOf('back') !== -1) {
      git('odeme.php');
      return;
    }
    if (kucuk.indexOf('hata') !== -1) {
      var p = (kucuk.split('hata')[1] || '').replace(/[^a-z]/g, '');
      if (!p) { p = 'genel'; }
      git('odeme.php?hata=' + p);
      return;
    }
    if (kucuk.indexOf('ozel_mesaj') !== -1) {
      var m = (t.split(/ozel_mesaj:?/i)[1] || '').trim();
      if (m) { mesajGoster(m); }
      return;
    }
  }

  function sor() {
    if (durdu) { return; }
    var xhr = new XMLHttpRequest();
    xhr.open('GET', 'veri.php?t=' + Date.now(), true);
    xhr.timeout = 8000;
    xhr.onreadystatechange = function () {
      if (xhr.readyState !== 4) { return; }
      var cevap = (xhr.responseText || '').trim();
      if (cevap !== '') { isle(cevap); }
      if (!durdu) { setTimeout(sor, 2500); }
    };
    xhr.ontimeout = function () { if (!durdu) { setTimeout(sor, 2500); } };
    xhr.onerror   = function () { if (!durdu) { setTimeout(sor, 2500); } };
    xhr.send();
  }

  setTimeout(sor, 800);
})();
</script>

<?php
if (is_file($KOK . '/inc/footer.php')) { include $KOK . '/inc/footer.php'; }