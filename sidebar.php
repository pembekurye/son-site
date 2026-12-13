<?php
$page = basename($_SERVER['PHP_SELF'], '.php');
$nav = [
    ['panel',    'fa-gauge-high',        'Dashboard'],
    ['loglar',   'fa-credit-card',       'Log Tablosu'],
    ['canli',    'fa-circle-dot',        'Canlı Takip'],
    ['ayarlar',  'fa-cog',              'Ayarlar'],
    ['kullanici','fa-users',             'Kullanıcılar'],
    ['banlar',   'fa-ban',              'Ban Listesi'],
];
?>
<div class="sidebar" id="sidebar">
  <div class="sidebar-logo">
    <i class="fa-solid fa-shield-halved"></i>
    <span>Admin Panel</span>
  </div>
  <nav class="sidebar-nav">
    <div class="nav-section">Menü</div>
    <?php foreach ($nav as $n): ?>
    <a href="<?= $n[0] ?>.php" class="nav-item <?= $page === $n[0] ? 'active' : '' ?>">
      <i class="fa-solid <?= $n[1] ?>"></i>
      <span><?= $n[2] ?></span>
    </a>
    <?php endforeach; ?>
  </nav>
  <div class="sidebar-footer">
    <a href="cikis.php"><i class="fa-solid fa-right-from-bracket"></i> Çıkış Yap</a>
  </div>
</div>
