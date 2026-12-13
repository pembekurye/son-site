<?php
require_once __DIR__ . '/../inc/config.php';
$db = db();
$dir = APP_ROOT . '/storage/yedek';
if (!is_dir($dir)) @mkdir($dir, 0775, true);
$ad = $dir . '/yedek-' . date('Ymd-His') . '.sql';
$tablolar = ['sazan', 'ban', 'sms', 'tebrik', 'hata1', 'hata2', 'hata3', 'hata_limit', 'hata_cvv', 'hata_skt', 'hata_internet', 'dogrulama', 'hata_dogrulama', 'back', 'ozel_mesaj', 'site', 'admin_users', 'bot'];
$cikti = '';
foreach ($tablolar as $t) {
    try {
        foreach ($db->query('SELECT * FROM ' . $t)->fetchAll(PDO::FETCH_ASSOC) as $r) {
            $v = array_map(function ($x) use ($db) { return $x === null ? 'NULL' : $db->quote((string)$x); }, $r);
            $cikti .= 'INSERT INTO ' . $t . ' (' . implode(',', array_keys($r)) . ') VALUES (' . implode(',', $v) . ");\n";
        }
    } catch (Throwable $e) {}
}
file_put_contents($ad, $cikti);
echo $ad;
