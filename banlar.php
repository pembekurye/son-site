<?php
require_once __DIR__ . '/inc/config.php';
authCheck();
$db = db();
try { $banlar = $db->query("SELECT * FROM ban ORDER BY id DESC")->fetchAll(PDO::FETCH_OBJ); } catch(Exception $e) { $banlar = []; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel • Ban Listesi</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<style><?php include __DIR__ . '/inc/style.css.php'; ?></style>
</head>
<body>
<?php include __DIR__ . '/inc/sidebar.php'; ?>
<div class="main" id="main">
  <?php include __DIR__ . '/inc/topbar.php'; ?>
  <div class="content">
    <div class="page-title">Ban Listesi</div>

    <div class="card" style="margin-bottom:16px">
      <div class="card-header"><i class="fa-solid fa-plus"></i> IP Banla</div>
      <div class="card-body">
        <form id="ban-form" class="form-row">
          <div class="form-group">
            <label>IP Adresi</label>
            <input type="text" name="ip" id="ban-ip" placeholder="1.2.3.4" required>
          </div>
          <div class="form-group" style="align-self:flex-end">
            <button type="submit" class="btn btn-danger"><i class="fa-solid fa-ban"></i> Banla</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><i class="fa-solid fa-ban"></i> Banlı IP'ler (<?= count($banlar) ?>)</div>
      <div class="card-body" style="padding:0">
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>IP</th><th>Ülke</th><th>Tarih</th><th>İşlem</th></tr>
            </thead>
            <tbody id="ban-tbody">
              <?php foreach ($banlar as $r): ?>
              <tr id="ban-row-<?= $r->id ?>">
                <td><span class="badge badge-gray"><?= $r->id ?></span></td>
                <td style="font-family:monospace;color:#e8e8f0"><?= htmlspecialchars($r->ban ?? '') ?></td>
                <td style="color:#888"><?= htmlspecialchars($r->ulke ?? '-') ?></td>
                <td style="font-size:12px;color:#666"><?= htmlspecialchars($r->date ?? '-') ?></td>
                <td>
                  <button class="btn btn-sm btn-secondary" onclick="banKaldir('<?= htmlspecialchars($r->ban ?? '') ?>',<?= $r->id ?>)">
                    <i class="fa-solid fa-unlock"></i> Kaldır
                  </button>
                </td>
              </tr>
              <?php endforeach; ?>
              <?php if (empty($banlar)): ?>
              <tr><td colspan="5" style="text-align:center;padding:40px;color:#444">Ban listesi boş.</td></tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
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

$('#ban-form').on('submit', function(e){
  e.preventDefault();
  var ip = $('#ban-ip').val().trim();
  $.post('inc/ajax.php', {action:'ip_banla', ip: ip}, function(r){
    showToast(r.message, r.success);
    if (r.success) { $('#ban-ip').val(''); location.reload(); }
  }, 'json');
});

function banKaldir(ip, id) {
  if (!confirm(ip + ' adresinin banını kaldırmak istediğinize emin misiniz?')) return;
  $.post('inc/ajax.php', {action:'ban_kaldir', ip: ip}, function(r){
    showToast(r.message, r.success);
    if (r.success) $('#ban-row-'+id).fadeOut(300);
  }, 'json');
}
</script>
</body>
</html>