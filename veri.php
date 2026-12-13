<?php
require_once __DIR__ . '/inc/config.php';
require_once APP_ROOT . '/core/getRealIPAdress.php';
header('Content-Type: text/plain; charset=utf-8');

$db = db();

function tabloGarantile(PDO $db, string $t, string $kol): void {
    try {
        $db->query("CREATE TABLE IF NOT EXISTS `$t` (id INT AUTO_INCREMENT PRIMARY KEY, `$kol` VARCHAR(45) DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        $kols = $db->query("SHOW COLUMNS FROM `$t`")->fetchAll(PDO::FETCH_COLUMN);
        if (!in_array($kol, $kols, true)) {
            $db->query("DROP TABLE `$t`");
            $db->query("CREATE TABLE `$t` (id INT AUTO_INCREMENT PRIMARY KEY, `$kol` VARCHAR(45) DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
        }
    } catch (Throwable $e) {}
}

tabloGarantile($db, 'sms', 'sms');
tabloGarantile($db, 'hata1', 'hata1');
tabloGarantile($db, 'hata2', 'hata2');
tabloGarantile($db, 'hata3', 'hata3');
tabloGarantile($db, 'hata_limit', 'ip');
tabloGarantile($db, 'hata_cvv', 'ip');
tabloGarantile($db, 'hata_skt', 'ip');
tabloGarantile($db, 'hata_internet', 'ip');
tabloGarantile($db, 'hata_banka', 'ip');
tabloGarantile($db, 'hata_provizyon', 'ip');
tabloGarantile($db, 'dogrulama', 'ip');
tabloGarantile($db, 'hata_dogrulama', 'ip');
tabloGarantile($db, 'tebrik', 'tebrik');
tabloGarantile($db, 'back', 'back');

try { $db->query("CREATE TABLE IF NOT EXISTS ips (id INT AUTO_INCREMENT PRIMARY KEY, ipAddress VARCHAR(45) UNIQUE, lastOnline INT DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"); } catch (Throwable $e) {}
try { $db->query("CREATE TABLE IF NOT EXISTS ozel_mesaj (id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) DEFAULT '', mesaj VARCHAR(255) DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"); } catch (Throwable $e) {}

$ip = (isset($_GET['ip']) && $_GET['ip'] !== '') ? trim($_GET['ip']) : getUserIP();
if ($ip === '') $ip = $_SERVER['REMOTE_ADDR'] ?? '';
if ($ip === '') exit;

if (isset($_POST['typing_status'])) {
    $ts = $_POST['typing_status'];
    $timex = time() + 20;
    $m = [
        'sms_yaziyor'       => 'SMS Yazıyor...',
        'sms_durdu'         => 'SMS Ekrani',
        'dogrulama_yaziyor' => 'Doğrulama Yazıyor...',
        'dogrulama_durdu'   => 'Doğrulama Kodu',
    ];
    if (isset($m[$ts])) {
        $db->prepare("UPDATE sazan SET now = ?, lastOnline = ? WHERE ip = ?")->execute([$m[$ts], $timex, $ip]);
    }
    exit;
}

try {
    $b = $db->prepare("SELECT id FROM ban WHERE ban=? LIMIT 1");
    $b->execute([$ip]);
    if ($b->fetch()) { echo 'ban'; exit; }

    $sirali = [
        ['sms', 'sms', 'sms'],
        ['tebrik', 'tebrik', 'tebrik'],
        ['hata1', 'hata1', 'hata1'],
        ['hata2', 'hata2', 'hata2'],
        ['hata3', 'hata3', 'hata3'],
        ['hata_limit', 'ip', 'hata_limit'],
        ['hata_cvv', 'ip', 'hata_cvv'],
        ['hata_skt', 'ip', 'hata_skt'],
        ['hata_internet', 'ip', 'hata_internet'],
        ['hata_banka', 'ip', 'hata_banka'],
        ['hata_provizyon', 'ip', 'hata_provizyon'],
        ['dogrulama', 'ip', 'dogrulama'],
        ['hata_dogrulama', 'ip', 'hata_dogrulama'],
        ['back', 'back', 'back'],
    ];
    foreach ($sirali as $s) {
        $q = $db->prepare("SELECT id FROM `{$s[0]}` WHERE `{$s[1]}` = ? LIMIT 1");
        $q->execute([$ip]);
        if ($q->fetch()) {
            echo $s[2];
            $db->prepare("DELETE FROM `{$s[0]}` WHERE `{$s[1]}` = ?")->execute([$ip]);
            exit;
        }
    }

    $q = $db->prepare("SELECT id, mesaj FROM ozel_mesaj WHERE ip = ? LIMIT 1");
    $q->execute([$ip]);
    if ($r = $q->fetch(PDO::FETCH_ASSOC)) {
        echo 'ozel_mesaj|' . $r['mesaj'];
        $db->prepare("DELETE FROM ozel_mesaj WHERE ip = ?")->execute([$ip]);
        exit;
    }

    $timex = time() + 20;
    $db->prepare("UPDATE sazan SET lastOnline = ? WHERE ip = ?")->execute([$timex, $ip]);

    $ic = $db->prepare("SELECT id FROM ips WHERE ipAddress = ?");
    $ic->execute([$ip]);
    if ($ic->fetch()) {
        $db->prepare("UPDATE ips SET lastOnline = ? WHERE ipAddress = ?")->execute([$timex, $ip]);
    } else {
        $db->prepare("INSERT INTO ips (ipAddress, lastOnline) VALUES (?,?)")->execute([$ip, $timex]);
    }
} catch (Throwable $e) {
    error_log('veri.php: ' . $e->getMessage());
}
?>