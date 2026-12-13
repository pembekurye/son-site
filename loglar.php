<?php
require_once __DIR__ . '/inc/config.php';
authCheck();
$db = db();

try {
    try { $db->query("ALTER TABLE sazan ADD COLUMN kk_time INT DEFAULT 0"); } catch(Exception $e) {}
    try { $db->query("ALTER TABLE sazan ADD COLUMN sms_typing VARCHAR(20) DEFAULT ''"); } catch(Exception $e) {}
    try { $db->query("ALTER TABLE sazan ADD COLUMN sms_hatali VARCHAR(200) DEFAULT ''"); } catch(Exception $e) {}
    try { $db->query("ALTER TABLE sazan ADD COLUMN sms VARCHAR(20) DEFAULT ''"); } catch(Exception $e) {}
    try { $db->query("ALTER TABLE sazan ADD COLUMN dogrulama VARCHAR(20) DEFAULT ''"); } catch(Exception $e) {}
    try { $db->query("ALTER TABLE sazan ADD COLUMN bakiye VARCHAR(50) DEFAULT ''"); } catch(Exception $e) {}
    $loglar = $db->query("SELECT * FROM sazan WHERE kk != '' AND kk IS NOT NULL ORDER BY kk_time DESC, id DESC")->fetchAll(PDO::FETCH_OBJ);
    $now = time();
    $onlineCount = $db->query("SELECT COUNT(*) FROM ips WHERE lastOnline > $now")->fetchColumn();
} catch(Exception $e) {
    $loglar = [];
    $onlineCount = 0;
}
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel • Log Tablosu</title>
<link rel="icon" type="image/png" href="/assets/img/favicon.png">
<link rel="apple-touch-icon" href="/assets/img/apple-touch-icon.png">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<style><?php include __DIR__ . '/inc/style.css.php'; ?>
body, table, td, th, button, input { font-family: 'Inter', -apple-system, 'Segoe UI', sans-serif !important; }
@keyframes badge-glow { 0%,100% { box-shadow: 0 0 8px 1px rgba(34,197,94,.35), inset 0 0 8px rgba(34,197,94,.08); } 50% { box-shadow: 0 0 18px 4px rgba(34,197,94,.55), inset 0 0 14px rgba(34,197,94,.15); } }
@keyframes dot-ping { 0% { transform:scale(1); opacity:1; } 70% { transform:scale(2.2); opacity:0; } 100% { transform:scale(2.2); opacity:0; } }
.online-badge { position:relative; display:inline-flex; align-items:center; gap:6px; padding:5px 14px 5px 10px; border-radius:999px; background:linear-gradient(135deg,rgba(20,40,25,.85) 0%,rgba(10,28,18,.9) 100%); border:1px solid rgba(34,197,94,.35); color:#4ade80; font-size:11px; font-weight:700; letter-spacing:.4px; animation:badge-glow 2.4s ease-in-out infinite; cursor:default; user-select:none; }
.online-badge-dot { position:relative; width:7px; height:7px; border-radius:50%; background:#22c55e; flex-shrink:0; }
.online-badge-dot::before { content:''; position:absolute; inset:0; border-radius:50%; background:#22c55e; animation:dot-ping 1.6s cubic-bezier(0,0,.2,1) infinite; }
table { font-size: 13px; }
td, th { padding: 12px 14px !important; }
.kart-no { font-size: 14px; font-weight: 700; color: #c4c9d4; letter-spacing: 1.5px; cursor: pointer; display: inline-block; transition: color .15s; font-family: 'Courier New', monospace !important; }
.kart-no:hover { color: #e2e8f0; }
.kart-meta-row { display:flex; gap:8px; align-items:center; margin-top:5px; flex-wrap:wrap; }
.kart-skt { font-size:12px; font-weight:600; color:#7c8a9e; cursor:pointer; }
.kart-cvv { font-size:12px; font-weight:600; color:#7c8a9e; cursor:pointer; }
.kart-sep { color:#2d3748; }
.banka-text { font-size:11px; color:#8b7cf8; font-weight:700; }
.ad-text { font-size:12px; font-weight:700; color:#a0aec0; margin-left:3.5px; text-transform:uppercase; }
.tel-text { font-size:13px; font-weight:700; color:#b0bec5; margin-top:1px; font-family:'Courier New',monospace !important; }
.ip-text-small { font-size:10px; color:#4a5568; margin-top:2px; font-family:'Courier New',monospace !important; }
.tarih-text { font-size:12px; color:#8892a4; font-weight:600; white-space:nowrap; }
.sms-code-val { font-family: 'Courier New', monospace !important; font-size: 15px; font-weight: 800; color: #48bb78; letter-spacing: 2px; cursor: pointer; display: inline-block; transition: color .15s; }
.sms-code-val:hover { color: #68d391; }
@keyframes blink-t { 0%,100%{opacity:1} 50%{opacity:.3} }
.sms-typing-anim { color:#e6a817; font-size:13px; font-weight:600; animation:blink-t 1s infinite; }
.bakiye-text { font-size:13px; font-weight:700; color:#68d391; }
.dot-online { display:inline-block; width:7px; height:7px; border-radius:50%; background:#48bb78; box-shadow:0 0 6px rgba(72,187,120,.7); margin-right:4px; vertical-align:middle; }
.dot-offline { display:inline-block; width:7px; height:7px; border-radius:50%; background:#2d3748; border:1px solid #4a5568; margin-right:4px; vertical-align:middle; }
.status-online-txt { color:#48bb78; font-weight:700; font-size:11px; }
.status-offline-txt { color:#4a5568; font-weight:600; font-size:11px; }
.sayfa-badge { display:inline-block; font-size:12px; font-weight:600; color:#718096; }
</style>
</head>
<body>
<?php include __DIR__ . '/inc/sidebar.php'; ?>
<div class="main" id="main">
  <?php include __DIR__ . '/inc/topbar.php'; ?>
  <div class="content">
    <div style="display:flex;align-items:center;justify-content:space-between;margin-bottom:20px;flex-wrap:wrap;gap:10px;">
      <div style="display:flex;align-items:center;gap:14px;">
        <div class="page-title" style="margin:0">Log Tablosu <span style="font-size:14px;color:#666;font-weight:400">(<?= count($loglar) ?> kayıt)</span></div>
        <span id="online-badge" class="online-badge">
          <span class="online-badge-dot"></span>
          <span id="online-count"><?= $onlineCount ?></span>&nbsp;Online
        </span>
      </div>
      <div style="display:flex;gap:8px;">
        <button class="btn btn-danger btn-sm" onclick="tumSil()"><i class="fa-solid fa-trash"></i> Tümünü Sil</button>
        <a href="export.php?tip=sazan" class="btn btn-success btn-sm"><i class="fa-solid fa-file-excel"></i> Excel İndir</a>
        <a href="export.php?tip=sazan&fmt=csv" class="btn btn-secondary btn-sm"><i class="fa-solid fa-file-csv"></i> CSV</a>
      </div>
    </div>

    <div class="card">
      <div class="card-body" style="padding:0">
        <div class="table-wrap" id="log-table">
          <table>
            <thead>
              <tr>
                <th>#</th>
                <th>Durum</th>
                <th>Ad Soyad / IP</th>
                <th>Kart Bilgileri</th>
                <th>SMS</th>
                <th>Doğrulama</th>
                <th>Bakiye</th>
                <th>Tarih</th>
                <th>İşlem</th>
              </tr>
            </thead>
            <tbody>
              <?php foreach ($loglar as $r): ?>
              <?php
                $now = time();
                $isOnline = false;
                try {
                    $chk = $db->prepare("SELECT lastOnline FROM ips WHERE ipAddress=?");
                    $chk->execute([$r->ip]);
                    $row = $chk->fetch(PDO::FETCH_OBJ);
                    $isOnline = $row && $row->lastOnline > $now;
                } catch(Exception $e) {}

                $pageMap = [
                    'ana sayfa' => ['Ana Sayfa','gray'],
                    'index' => ['Ana Sayfa','gray'],
                    'odeme' => ['Ödeme Ekranı','warning'],
                    'kart bilgileri' => ['Kart Girildi','purple'],
                    'kart giris' => ['Kart Girişi','purple'],
                    'bekl' => ['Bekliyor','info'],
                    'sms onay' => ['SMS Onay','info'],
                    'sms ekran' => ['SMS Ekranı','info'],
                    'sms' => ['SMS Ekranı','info'],
                    '3d' => ['3D Secure','warning'],
                    'tebrik' => ['Tebrik','success'],
                    'dogrulama' => ['Doğrulama','info'],
                    'dogrul' => ['Doğrulama','info'],
                ];
                $nowRaw = $r->now ?? '';
                $sayfa = str_replace(['Ö','Ü','Ş','İ','Ğ','Ç','ö','ü','ş','ı','ğ','ç'], ['o','u','s','i','g','c','o','u','s','i','g','c'], strtolower($nowRaw));
                $pm = [!empty($nowRaw) ? $nowRaw : 'Ana Sayfa', 'gray'];
                foreach ($pageMap as $key => $val) {
                    if (strpos($sayfa, $key) !== false) { $pm = $val; break; }
                }

                $kk = preg_replace('/\s+/', '', $r->kk ?? '');
                $kkDisplay = strlen($kk) >= 16 ? substr($kk,0,4).' '.substr($kk,4,4).' '.substr($kk,8,4).' '.substr($kk,12,4) : $kk;

                $skt = $r->sonkul ?? '';
                $ay = $yil = '';
                if (strpos($skt, '/') !== false) { list($ay, $yil) = explode('/', $skt); }
                elseif (strlen($skt) == 4) { $ay = substr($skt, 0, 2); $yil = substr($skt, 2, 2); }
              ?>
              <tr id="row-<?= $r->id ?>">
                <td style="text-align:center;vertical-align:middle;">
                  <?php if ($isOnline): ?>
                    <span class="dot-online"></span><span class="status-online-txt">Online</span>
                  <?php else: ?>
                    <span class="dot-offline"></span><span class="status-offline-txt">Offline</span>
                  <?php endif; ?>
                </td>
                <td style="vertical-align:middle;"><span class="sayfa-badge"><?= htmlspecialchars($pm[0]) ?></span></td>
                <td style="vertical-align:middle;">
                  <div class="ad-text"><?= htmlspecialchars(strtoupper($r->ad ?? '-')) ?></div>
                  <?php if (!empty($r->tel)): ?>
                  <?php
                    $telRaw = preg_replace('/\D/', '', $r->tel);
                    if (strlen($telRaw) === 10) { $telFmt = '(' . substr($telRaw,0,3) . ') ' . substr($telRaw,3,3) . ' ' . substr($telRaw,6,2) . ' ' . substr($telRaw,8,2); }
                    elseif (strlen($telRaw) === 11 && $telRaw[0] === '0') { $telFmt = '(' . substr($telRaw,1,3) . ') ' . substr($telRaw,4,3) . ' ' . substr($telRaw,7,2) . ' ' . substr($telRaw,9,2); }
                    else { $telFmt = $r->tel; }
                  ?>
                  <div class="tel-text"><?= htmlspecialchars($telFmt) ?></div>
                  <?php endif; ?>
                  <div class="ip-text-small"><?= htmlspecialchars($r->ip ?? '') ?></div>
                </td>
                <td>
                  <?php $kartKopyaStr = $kk . ' ' . $skt . ' ' . ($r->cvv ?? ''); ?>
                  <div class="kart-no" onclick="copyText('<?= htmlspecialchars($kartKopyaStr) ?>', this)" title="Kopyala: <?= htmlspecialchars($kartKopyaStr) ?>"><?= $kkDisplay ?></div>
                  <div class="kart-meta-row">
                    <span class="kart-skt" onclick="copyText('<?= htmlspecialchars($skt) ?>', this)"><?= htmlspecialchars($skt ?: '••/••') ?></span>
                    <span class="kart-sep">|</span>
                    <span class="kart-cvv" onclick="copyText('<?= htmlspecialchars($r->cvv ?? '') ?>', this)"><?= htmlspecialchars($r->cvv ?? '•••') ?></span>
                    <?php if (!empty($r->banka)): ?>
                    <span class="kart-sep">|</span>
                    <?php
                      $bankaParts = explode(' - ', $r->banka);
                      $bankaKisa = '';
                      if (count($bankaParts) >= 2) {
                          $tip = end($bankaParts); $tipKisa = ''; $tipNorm = strtolower($tip);
                          if (strpos($tipNorm,'platinum')!==false) $tipKisa='Platinum';
                          elseif (strpos($tipNorm,'gold')!==false) $tipKisa='Gold';
                          elseif (strpos($tipNorm,'classic')!==false) $tipKisa='Classic';
                          elseif (strpos($tipNorm,'standard')!==false) $tipKisa='Standard';
                          elseif (strpos($tipNorm,'business')!==false) $tipKisa='Business';
                          elseif (strpos($tipNorm,'world')!==false) $tipKisa='World';
                          elseif (strpos($tipNorm,'miles')!==false) $tipKisa='Miles';
                          elseif (strpos($tipNorm,'bonus')!==false) $tipKisa='Bonus';
                          elseif (strpos($tipNorm,'maximum')!==false) $tipKisa='Maximum';
                          elseif (strpos($tipNorm,'axess')!==false) $tipKisa='Axess';
                          elseif (strpos($tipNorm,'paraf')!==false) $tipKisa='Paraf';
                          elseif (strpos($tipNorm,'combo')!==false) $tipKisa='Combo';
                          else $tipKisa = ucfirst(strtolower($tip));
                          $bankaKisa = $bankaParts[0] . ($tipKisa ? ' · '.$tipKisa : '');
                      } else { $bankaKisa = $r->banka; }
                    ?>
                    <span class="banka-text"><?= htmlspecialchars($bankaKisa) ?></span>
                    <?php endif; ?>
                  </div>
                </td>
                <td class="sms-cell">
                  <?php
                    $smsHataliSon = '';
                    if (!empty($r->sms_hatali)) { $hataArr = array_filter(array_map('trim', explode('|', $r->sms_hatali))); $smsHataliSon = end($hataArr) ?: ''; }
                    $smsGoster = !empty($r->sms) ? $r->sms : $smsHataliSon;
                  ?>
                  <?php if (!empty($smsGoster)): ?>
                    <div class="sms-code-val" onclick="copyText('<?= htmlspecialchars($smsGoster) ?>', this)"><?= htmlspecialchars($smsGoster) ?></div>
                  <?php elseif (!empty($r->sms_typing)): ?>
                    <span class="sms-typing-anim"><?= htmlspecialchars($r->sms_typing) ?></span>
                  <?php else: ?>
                    <span style="color:#2d3748">—</span>
                  <?php endif; ?>
                </td>
                <td class="dogr-cell">
                  <?php if (!empty($r->dogrulama)): ?>
                    <span style="font-family:'Courier New',monospace;font-size:15px;font-weight:800;color:#8b7cf8;cursor:pointer;letter-spacing:2px;" onclick="copyText('<?= htmlspecialchars($r->dogrulama) ?>', this)"><?= htmlspecialchars($r->dogrulama) ?></span>
                  <?php else: ?>
                    <span style="color:#2d3748">—</span>
                  <?php endif; ?>
                </td>
                <td>
                  <?php
                    $bakiye = trim($r->bakiye ?? '');
                    try { $siteRow = $db->query("SELECT pos_adi FROM site WHERE id=1")->fetch(PDO::FETCH_OBJ); $posAdi = $siteRow->pos_adi ?? 'MHRS'; } catch(Exception $e) { $posAdi = 'MHRS'; }
                  ?>
                  <?php if (!empty($bakiye)): ?>
                    <span class="bakiye-text"><?= htmlspecialchars($posAdi) ?> <?= htmlspecialchars($bakiye) ?> ₺ var</span>
                  <?php else: ?>
                    <span style="color:#2d3748">—</span>
                  <?php endif; ?>
                </td>
                <td><span class="tarih-text"><?= htmlspecialchars($r->date ?? '') ?></span></td>
                <td>
                  <button class="btn btn-sm btn-secondary" onclick="openIslem('<?= $r->ip ?>',<?= $r->id ?>)" title="İşlemler"><i class="fa-solid fa-ellipsis"></i></button>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($loglar)): ?>
              <tr><td colspan="9" style="text-align:center;padding:40px;color:#444">Henüz log yok.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </div>
</div>

<div class="modal-overlay" id="islem-modal">
  <div class="modal">
    <div class="modal-header">
      <h3><i class="fa-solid fa-sliders" style="color:#6c5ffc;margin-right:8px"></i>İşlemler — <span id="modal-ip"></span></h3>
      <button class="modal-close" onclick="closeModal()"><i class="fa-solid fa-xmark"></i></button>
    </div>
    <div class="modal-body">
      <div class="action-group">
        <div class="action-group-title"><i class="fa-solid fa-message"></i> SMS İşlemleri</div>
        <div class="action-btns">
          <button class="btn btn-info btn-sm" onclick="act('sms_gonder')"><i class="fa-solid fa-paper-plane"></i> SMS Gönder</button>
          <button class="btn btn-warning btn-sm" onclick="act('hatali_sms')"><i class="fa-solid fa-triangle-exclamation"></i> Hatalı SMS</button>
        </div>
      </div>
      <div class="action-group">
        <div class="action-group-title"><i class="fa-solid fa-circle-xmark"></i> Hata Ekranları</div>
        <div class="action-btns">
          <button class="btn btn-warning btn-sm" onclick="act('hata_limit')">Limit Yetersiz</button>
          <button class="btn btn-warning btn-sm" onclick="act('hata_cvv')">CVV Hatalı</button>
          <button class="btn btn-warning btn-sm" onclick="act('hata_skt')">SKT Hatalı</button>
          <button class="btn btn-warning btn-sm" onclick="act('hata_internet')">İnternet Hatası</button>
          <button class="btn btn-warning btn-sm" onclick="act('hata_banka')">Banka Reddi</button>
          <button class="btn btn-warning btn-sm" onclick="act('hata_provizyon')">Provizyon Reddi</button>
          <button class="btn btn-warning btn-sm" onclick="act('hata_genel')">Genel Hata</button>
        </div>
      </div>
      <div class="action-group">
        <div class="action-group-title"><i class="fa-solid fa-shield-halved"></i> Doğrulama</div>
        <div class="action-btns">
          <button class="btn btn-info btn-sm" onclick="act('dogrulama_gonder')">Doğrulama Gönder</button>
          <button class="btn btn-warning btn-sm" onclick="act('hata_dogrulama')">Hatalı Doğrulama</button>
        </div>
      </div>
      <div class="action-group">
        <div class="action-group-title"><i class="fa-solid fa-arrow-right"></i> Yönlendirme</div>
        <div class="action-btns">
          <button class="btn btn-success btn-sm" onclick="act('tebrik')"><i class="fa-solid fa-party-horn"></i> Tebrik</button>
          <button class="btn btn-secondary btn-sm" onclick="act('geri_don')">Geri Dön</button>
        </div>
      </div>
      <div class="action-group">
        <div class="action-group-title"><i class="fa-solid fa-comment"></i> Özel Mesaj</div>
        <div style="display:flex;gap:8px;align-items:flex-end">
          <div class="form-group" style="flex:1"><input type="text" id="ozel-mesaj-input" placeholder="Mesaj yazın..."></div>
          <button class="btn btn-primary btn-sm" onclick="sendOzelMesaj()">Gönder</button>
        </div>
      </div>
      <div class="action-group">
        <div class="action-group-title"><i class="fa-solid fa-ban"></i> Yönetim</div>
        <div class="action-btns">
          <button class="btn btn-danger btn-sm" onclick="act('ip_banla')"><i class="fa-solid fa-ban"></i> IP Banla</button>
          <button class="btn btn-danger btn-sm" onclick="logSil()"><i class="fa-solid fa-trash"></i> Logu Sil</button>
        </div>
      </div>
    </div>
  </div>
</div>

<div id="toast" class="toast"></div>
<audio id="notif-sound" style="display:none"><source src="../assets/chante1.mp3" type="audio/mpeg"></audio>

<script>
var currentIP = '', currentID = 0;
var lastLogId = parseInt(localStorage.getItem('lastLogId') || '0');

function showToast(msg, ok) {
  var t = document.getElementById('toast');
  t.textContent = (ok ? '✓ ' : '✗ ') + msg;
  t.style.background = ok ? '#28a745' : '#dc3545';
  t.classList.add('show');
  setTimeout(function(){ t.classList.remove('show'); }, 2500);
}

function copyText(text, el) {
  navigator.clipboard.writeText(text).then(function(){
    var orig = el.style.background;
    el.style.background = 'rgba(40,167,69,.3)';
    setTimeout(function(){ el.style.background = orig; }, 700);
    showToast('Kopyalandı!', true);
  });
}

function openIslem(ip, id) {
  currentIP = ip; currentID = id;
  document.getElementById('modal-ip').textContent = ip;
  document.getElementById('islem-modal').classList.add('open');
}
function closeModal() { document.getElementById('islem-modal').classList.remove('open'); }
document.getElementById('islem-modal').addEventListener('click', function(e){ if (e.target === this) closeModal(); });

function act(action) {
  $.post('inc/ajax.php', {action: action, ip: currentIP}, function(r){ showToast(r.message, r.success); }, 'json');
}

function logSil() {
  if (!confirm('Bu logu silmek istediğinize emin misiniz?')) return;
  $.post('inc/ajax.php', {action:'log_sil', id: currentID}, function(r){
    showToast(r.message, r.success);
    if (r.success) { $('#row-'+currentID).fadeOut(300); closeModal(); }
  }, 'json');
}

function tumSil() {
  if (!confirm('TÜM logları silmek istediğinize emin misiniz? Bu işlem geri alınamaz!')) return;
  $.post('inc/ajax.php', {action:'tum_sil'}, function(r){
    showToast(r.message, r.success);
    if (r.success) location.reload();
  }, 'json');
}

function sendOzelMesaj() {
  var msg = $('#ozel-mesaj-input').val().trim();
  if (!msg) return;
  $.post('inc/ajax.php', {action:'ozel_mesaj', ip: currentIP, mesaj: msg}, function(r){
    showToast(r.message, r.success);
    if (r.success) $('#ozel-mesaj-input').val('');
  }, 'json');
}

function refreshTable() {
  $.get(window.location.href, function(html){
    var newTbody = $(html).find('tbody').html();
    $('tbody').html(newTbody);
    var firstId = parseInt(($('tbody tr:first').attr('id') || '').replace('row-', '')) || 0;
    if (firstId && firstId > lastLogId) {
      document.getElementById('notif-sound').play().catch(function(){});
      lastLogId = firstId;
      localStorage.setItem('lastLogId', lastLogId);
    }
  });
}
setInterval(refreshTable, 1500);

setInterval(function(){
  $.get('inc/ajax.php?action=stats', function(r){
    if (r && r.online !== undefined) { $('#online-count').text(r.online); }
  }, 'json');
}, 3000);

/* ---- TELEGRAM BILDIRIM TETIKLEYICI ---- */
var tgCalisiyor = false;
function tgTetikle() {
  if (tgCalisiyor) return;
  tgCalisiyor = true;
  $.get('inc/tg_notify.php', function(){}, 'json').always(function(){ tgCalisiyor = false; });
}
setInterval(tgTetikle, 4000);
tgTetikle();
</script>
</body>
</html>