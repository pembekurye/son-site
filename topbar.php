<meta name="csrf" content="<?= htmlspecialchars(csrfToken(), ENT_QUOTES) ?>">
<div class="topbar">
  <div class="topbar-left">
    <button class="topbar-toggle" onclick="toggleSidebar()"><i class="fa-solid fa-bars"></i></button>
  </div>
  <div class="topbar-right">
    <div class="topbar-user"><i class="fa-solid fa-user" style="margin-right:6px;color:#6c5ffc"></i><span><?= htmlspecialchars($_SESSION['admin_user'] ?? 'Admin') ?></span></div>
  </div>
</div>
<script>
$.ajaxSetup({ data: { _csrf: document.querySelector('meta[name="csrf"]').content } });

function toggleSidebar(){
  var s = document.getElementById('sidebar');
  var m = document.getElementById('main');
  s.classList.toggle('collapsed');
  s.classList.toggle('open');
  if(m) m.classList.toggle('expanded');
}
</script>