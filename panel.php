<?php
require_once __DIR__ . '/inc/config.php';
authCheck();
$db = db();

// İstatistikler
try { $logSayisi  = $db->query("SELECT COUNT(*) FROM sazan WHERE kk != '' AND kk IS NOT NULL")->fetchColumn(); } catch(Exception $e) { $logSayisi = 0; }
try { $banSayisi  = $db->query("SELECT COUNT(*) FROM ban")->fetchColumn(); } catch(Exception $e) { $banSayisi = 0; }
try {
    $onlineSayisi = 0;
    $now = time();
    $ips = $db->query("SELECT lastOnline FROM ips")->fetchAll(PDO::FETCH_COLUMN);
    foreach ($ips as $t) { if ($t > $now) $onlineSayisi++; }
} catch(Exception $e) { $onlineSayisi = 0; }
try { $site = $db->query("SELECT * FROM site WHERE id=1")->fetch(PDO::FETCH_OBJ); } catch(Exception $e) { $site = null; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel • Dashboard</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<style>
<?php include __DIR__ . '/inc/style.css.php'; ?>
</style>
</head>
<body>
<?php include __DIR__ . '/inc/sidebar.php'; ?>
<div class="main" id="main">
  <?php include __DIR__ . '/inc/topbar.php'; ?>
  <div class="content">
    <div class="page-title">Dashboard</div>

    <!-- İstatistik Kartları -->
    <div class="stats-grid">
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(108,95,252,.15);color:#6c5ffc"><i class="fa-solid fa-list"></i></div>
        <div class="stat-info">
          <div class="stat-num" id="stat-log"><?= $logSayisi ?></div>
          <div class="stat-label">Toplam Log</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(40,167,69,.15);color:#28a745"><i class="fa-solid fa-wifi"></i></div>
        <div class="stat-info">
          <div class="stat-num" id="stat-online"><?= $onlineSayisi ?></div>
          <div class="stat-label">Online</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(220,53,69,.15);color:#dc3545"><i class="fa-solid fa-ban"></i></div>
        <div class="stat-info">
          <div class="stat-num" id="stat-ban"><?= $banSayisi ?></div>
          <div class="stat-label">Banlı IP</div>
        </div>
      </div>
      <div class="stat-card">
        <div class="stat-icon" style="background:rgba(253,126,20,.15);color:#fd7e14"><i class="fa-solid fa-globe"></i></div>
        <div class="stat-info">
          <div class="stat-num"><?= htmlspecialchars($_SERVER['HTTP_HOST'] ?? '-') ?></div>
          <div class="stat-label">Domain</div>
        </div>
      </div>
    </div>

    <!-- Telegram Ayarları -->
    <div class="card" style="margin-top:24px">
      <div class="card-header"><i class="fa-brands fa-telegram"></i> Telegram Ayarları</div>
      <div class="card-body">
        <form id="tg-form" class="form-row">
          <div class="form-group">
            <label>Bot Token</label>
            <input type="text" name="telegram_token" id="tg-token" placeholder="123456:ABC-DEF..." value="<?= htmlspecialchars($site->telegram_token ?? '') ?>">
          </div>
          <div class="form-group">
            <label>Chat ID</label>
            <input type="text" name="telegram_chat" id="tg-chat" placeholder="-100123456789" value="<?= htmlspecialchars($site->telegram_chat ?? '') ?>">
          </div>
          <div class="form-group" style="align-self:flex-end">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Kaydet</button>
            <button type="button" class="btn btn-secondary" id="tg-test" style="margin-left:8px"><i class="fa-solid fa-paper-plane"></i> Test</button>
          </div>
        </form>
      </div>
    </div>

    <!-- POS Adı -->
    <div class="card" style="margin-top:16px">
      <div class="card-header"><i class="fa-solid fa-building-columns"></i> POS Ayarları</div>
      <div class="card-body">
        <form id="pos-form" class="form-row">
          <div class="form-group">
            <label>POS Adı (3D Secure sayfasında görünür)</label>
            <input type="text" name="pos_adi" placeholder="Örn: MHRS Randevu" value="<?= htmlspecialchars($site->pos_adi ?? '') ?>">
          </div>
          <div class="form-group" style="align-self:flex-end">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-save"></i> Kaydet</button>
          </div>
        </form>
      </div>
    </div>

  </div>
</div>

<div id="toast" class="toast"></div>

<script>
function showToast(msg, ok) {
  var t = document.getElementById('toast');
  t.textContent = (ok ? '✓ ' : '✗ ') + msg;
  t.style.background = ok ? '#28a745' : '#dc3545';
  t.classList.add('show');
  setTimeout(function(){ t.classList.remove('show'); }, 2500);
}

$('#tg-form').on('submit', function(e){
  e.preventDefault();
  $.post('inc/ajax.php', {action:'tg_kaydet', telegram_token:$('#tg-token').val(), telegram_chat:$('#tg-chat').val()}, function(r){
    showToast(r.message, r.success);
  }, 'json');
});

$('#tg-test').on('click', function(){
  $.post('inc/ajax.php', {action:'tg_test'}, function(r){
    showToast(r.message, r.success);
  }, 'json');
});

$('#pos-form').on('submit', function(e){
  e.preventDefault();
  $.post('inc/ajax.php', {action:'pos_kaydet', pos_adi:$(this).find('[name=pos_adi]').val()}, function(r){
    showToast(r.message, r.success);
  }, 'json');
});

// İstatistikleri güncelle
setInterval(function(){
  $.get('inc/ajax.php', {action:'stats'}, function(r){
    if(r.success){
      $('#stat-log').text(r.log);
      $('#stat-online').text(r.online);
      $('#stat-ban').text(r.ban);
    }
  }, 'json');
}, 5000);
</script>
</body>
</html>
