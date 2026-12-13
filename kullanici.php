<?php
require_once __DIR__ . '/inc/config.php';
authCheck();
$db = db();
try { $db->query("ALTER TABLE admin_users ADD COLUMN olusturma_tarihi VARCHAR(30) DEFAULT ''"); } catch (Exception $e) {}
try { $db->query("ALTER TABLE admin_users ADD COLUMN son_giris VARCHAR(30) DEFAULT ''"); } catch (Exception $e) {}
try { $kullanicilar = $db->query("SELECT id,kullanici_adi,olusturma_tarihi,son_giris FROM admin_users ORDER BY id")->fetchAll(PDO::FETCH_OBJ); } catch(Exception $e) { $kullanicilar = []; }
?>
<!DOCTYPE html>
<html lang="tr">
<head>
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width,initial-scale=1">
<title>Panel • Kullanıcılar</title>
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.6.3/jquery.min.js"></script>
<style><?php include __DIR__ . '/inc/style.css.php'; ?></style>
</head>
<body>
<?php include __DIR__ . '/inc/sidebar.php'; ?>
<div class="main" id="main">
  <?php include __DIR__ . '/inc/topbar.php'; ?>
  <div class="content">
    <div class="page-title">Kullanıcı Yönetimi</div>

    <div class="card" style="margin-bottom:16px">
      <div class="card-header"><i class="fa-solid fa-user-plus"></i> Yeni Kullanıcı Ekle</div>
      <div class="card-body">
        <form id="ekle-form" class="form-row">
          <div class="form-group">
            <label>Kullanıcı Adı</label>
            <input type="text" name="kul" id="yeni-kul" placeholder="kullanici_adi" required>
          </div>
          <div class="form-group">
            <label>Şifre</label>
            <input type="password" name="pass" id="yeni-pass" placeholder="En az 6 karakter" required>
          </div>
          <div class="form-group" style="align-self:flex-end">
            <button type="submit" class="btn btn-primary"><i class="fa-solid fa-plus"></i> Ekle</button>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header"><i class="fa-solid fa-users"></i> Kullanıcılar</div>
      <div class="card-body" style="padding:0">
        <div class="table-wrap">
          <table>
            <thead>
              <tr><th>#</th><th>Kullanıcı Adı</th><th>Oluşturma</th><th>Son Giriş</th><th>İşlem</th></tr>
            </thead>
            <tbody>
              <?php foreach ($kullanicilar as $u): ?>
              <tr id="kul-row-<?= $u->id ?>">
                <td><span class="badge badge-gray"><?= $u->id ?></span></td>
                <td style="color:#e8e8f0;font-weight:600"><?= htmlspecialchars($u->kullanici_adi) ?></td>
                <td style="font-size:12px;color:#666"><?= htmlspecialchars($u->olusturma_tarihi ?? '-') ?></td>
                <td style="font-size:12px;color:#666"><?= htmlspecialchars($u->son_giris ?? '-') ?></td>
                <td style="display:flex;gap:6px">
                  <button class="btn btn-sm btn-warning" onclick="sifreDegistir(<?= $u->id ?>, '<?= htmlspecialchars($u->kullanici_adi) ?>')">
                    <i class="fa-solid fa-key"></i> Şifre
                  </button>
                  <?php if ($u->id != 1): ?>
                  <button class="btn btn-sm btn-danger" onclick="kulSil(<?= $u->id ?>)">
                    <i class="fa-solid fa-trash"></i>
                  </button>
                  <?php endif; ?>
                </td>
              </tr>
              <?php endforeach; ?>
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

$('#ekle-form').on('submit', function(e){
  e.preventDefault();
  $.post('inc/ajax.php', {action:'kullanici_ekle', kul:$('#yeni-kul').val(), pass:$('#yeni-pass').val()}, function(r){
    showToast(r.message, r.success);
    if (r.success) { $('#yeni-kul').val(''); $('#yeni-pass').val(''); location.reload(); }
  }, 'json');
});

function kulSil(id) {
  if (!confirm('Bu kullanıcıyı silmek istediğinize emin misiniz?')) return;
  $.post('inc/ajax.php', {action:'kullanici_sil', id: id}, function(r){
    showToast(r.message, r.success);
    if (r.success) $('#kul-row-'+id).fadeOut(300);
  }, 'json');
}

function sifreDegistir(id, kul) {
  var yeni = prompt(kul + ' için yeni şifre girin (en az 6 karakter):');
  if (!yeni || yeni.length < 6) { alert('Şifre en az 6 karakter olmalı.'); return; }
  $.post('inc/ajax.php', {action:'sifre_degistir', id: id, yeni: yeni}, function(r){
    showToast(r.message, r.success);
  }, 'json');
}
</script>
</body>
</html>