<?php
require_once __DIR__ . '/../inc/config.php';
$db = db();
try {
    $db->query('DELETE FROM ips WHERE lastOnline < ' . (time() - 60));
    $db->query('DELETE FROM bot WHERE tarih < NOW() - INTERVAL 30 DAY');
    $db->query('DELETE FROM sazan WHERE lastOnline < ' . (time() - 86400) . " AND (kk IS NULL OR kk = '')");
    $db->query('DELETE FROM ip_country WHERE checked_at < ' . (time() - 172800));
    foreach (glob(APP_ROOT . '/storage/rl_*') as $f) { if (filemtime($f) < time() - 3600) @unlink($f); }
    echo "ok\n";
} catch (Throwable $e) { echo $e->getMessage(); }
