<?php
require_once __DIR__ . '/inc/config.php';
require_once __DIR__ . '/core/getRealIPAdress.php';
header('Content-Type: text/plain; charset=utf-8');

$db = db();
$ip = getUserIP();
$p = strtolower(trim($_POST['page'] ?? '/'));
$t = time() + 20;

if (strpos($p, 'tebrik') !== false) $etiket = 'Tebrik';
elseif (strpos($p, 'dogrulama') !== false) $etiket = 'Doğrulama';
elseif (strpos($p, '3dsecure') !== false) $etiket = '3D Secure';
elseif (strpos($p, 'bekle') !== false) $etiket = 'Bekliyor';
elseif (strpos($p, 'odeme') !== false) $etiket = 'Ödeme Ekranı';
elseif (strpos($p, 'hizmet') !== false) $etiket = 'Hizmet';
else $etiket = 'Ana Sayfa';

try {
    $i = $db->prepare('SELECT id FROM ips WHERE ipAddress = ?');
    $i->execute([$ip]);
    if ($i->fetch()) $db->prepare('UPDATE ips SET lastOnline = ? WHERE ipAddress = ?')->execute([$t, $ip]);
    else $db->prepare('INSERT INTO ips (ipAddress, lastOnline) VALUES (?,?)')->execute([$ip, $t]);

    $s = $db->prepare('SELECT now FROM sazan WHERE ip = ?');
    $s->execute([$ip]);
    $now = $s->fetchColumn();
    if ($now !== false && $now !== null) {
        $korunan = ['SMS Onay Bekleniyor', 'Tebrik', 'Doğrulama'];
        if (!in_array($now, $korunan, true)) $db->prepare('UPDATE sazan SET now = ?, lastOnline = ? WHERE ip = ?')->execute([$etiket, $t, $ip]);
        else $db->prepare('UPDATE sazan SET lastOnline = ? WHERE ip = ?')->execute([$t, $ip]);
    }
    $db->query('DELETE FROM ips WHERE lastOnline < ' . (time() - 30));
} catch (Throwable $e) {}
echo 'ok';
