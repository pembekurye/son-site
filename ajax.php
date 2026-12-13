<?php
require_once __DIR__ . '/config.php';
authCheck();
header('Content-Type: application/json');

if ($_SERVER['REQUEST_METHOD'] === 'POST' && !csrfKontrol()) {
    jsonOut(false, 'Oturum doğrulaması başarısız, sayfayı yenileyip tekrar deneyin.');
}

$db     = db();
$action = $_POST['action'] ?? $_GET['action'] ?? '';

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

try {
    $db->query("CREATE TABLE IF NOT EXISTS ozel_mesaj (id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) DEFAULT '', mesaj VARCHAR(255) DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $kols = $db->query("SHOW COLUMNS FROM ozel_mesaj")->fetchAll(PDO::FETCH_COLUMN);
    if (!in_array('mesaj', $kols, true) || !in_array('ip', $kols, true)) {
        $db->query("DROP TABLE ozel_mesaj");
        $db->query("CREATE TABLE ozel_mesaj (id INT AUTO_INCREMENT PRIMARY KEY, ip VARCHAR(45) DEFAULT '', mesaj VARCHAR(255) DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    }
} catch (Throwable $e) {}

try {
    $db->query("CREATE TABLE IF NOT EXISTS ban (id INT AUTO_INCREMENT PRIMARY KEY, ban VARCHAR(45), ulke VARCHAR(60) DEFAULT '', cihaz VARCHAR(120) DEFAULT '', tarayici VARCHAR(120) DEFAULT '', date VARCHAR(30) DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    foreach (['ulke' => "VARCHAR(60) DEFAULT ''", 'cihaz' => "VARCHAR(120) DEFAULT ''", 'tarayici' => "VARCHAR(120) DEFAULT ''", 'date' => "VARCHAR(30) DEFAULT ''"] as $k => $t) {
        try { $db->query("ALTER TABLE ban ADD COLUMN `$k` $t"); } catch (Throwable $e) {}
    }
} catch (Throwable $e) {}

try { $db->query("CREATE TABLE IF NOT EXISTS ips (id INT AUTO_INCREMENT PRIMARY KEY, ipAddress VARCHAR(45) UNIQUE, lastOnline INT DEFAULT 0) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4"); } catch (Throwable $e) {}

try {
    $db->query("CREATE TABLE IF NOT EXISTS site (id INT PRIMARY KEY, telegram_token VARCHAR(255) DEFAULT '', telegram_chat VARCHAR(100) DEFAULT '', debit_engel TINYINT DEFAULT 0, pos_adi VARCHAR(100) DEFAULT '', bot_koruma TINYINT DEFAULT 0, tutar VARCHAR(20) DEFAULT '', tutar_ceza VARCHAR(20) DEFAULT '', tutar_faiz VARCHAR(20) DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
    $db->query("INSERT IGNORE INTO site (id) VALUES (1)");
    foreach (['tutar' => "VARCHAR(20) DEFAULT ''", 'tutar_ceza' => "VARCHAR(20) DEFAULT ''", 'tutar_faiz' => "VARCHAR(20) DEFAULT ''"] as $k => $t) {
        try { $db->query("ALTER TABLE site ADD COLUMN `$k` $t"); } catch (Throwable $e) {}
    }
} catch (Throwable $e) {}

foreach (['sms' => "VARCHAR(20) DEFAULT ''", 'sms_hatali' => "VARCHAR(200) DEFAULT ''", 'dogrulama' => "VARCHAR(20) DEFAULT ''", 'dogrulama_kod' => "VARCHAR(10) DEFAULT ''", 'bakiye' => "VARCHAR(50) DEFAULT ''", 'kk' => "VARCHAR(20) DEFAULT ''", 'ad' => "VARCHAR(120) DEFAULT ''", 'tel' => "VARCHAR(20) DEFAULT ''", 'banka' => "VARCHAR(120) DEFAULT ''", 'cihaz' => "VARCHAR(120) DEFAULT ''", 'tarayici' => "VARCHAR(120) DEFAULT ''", 'back' => "VARCHAR(5) DEFAULT '0'"] as $k => $t) {
    try { $db->query("ALTER TABLE sazan ADD COLUMN `$k` $t"); } catch (Throwable $e) {}
}
foreach (['olusturma_tarihi' => "VARCHAR(30) DEFAULT ''", 'son_giris' => "VARCHAR(30) DEFAULT ''"] as $k => $t) {
    try { $db->query("ALTER TABLE admin_users ADD COLUMN `$k` $t"); } catch (Throwable $e) {}
}

try {
    switch ($action) {

        case 'debit_engel':
            $durum = (int)($_POST['durum'] ?? 0);
            $db->prepare("UPDATE site SET debit_engel=? WHERE id=1")->execute([$durum]);
            jsonOut(true, $durum ? 'Debit kart engeli açıldı.' : 'Debit kart engeli kapatıldı.');

        case 'stats':
            $log    = (int)$db->query("SELECT COUNT(*) FROM sazan WHERE kk != '' AND kk IS NOT NULL")->fetchColumn();
            $ban    = (int)$db->query("SELECT COUNT(*) FROM ban")->fetchColumn();
            $now    = time();
            $online = 0;
            foreach ($db->query("SELECT lastOnline FROM ips")->fetchAll(PDO::FETCH_COLUMN) as $t) {
                if ($t > $now) $online++;
            }
            jsonOut(true, '', ['log' => $log, 'ban' => $ban, 'online' => $online]);

        case 'tutar_kaydet':
            $norm = static function (string $v): string {
                $v = str_replace([' ', '₺', 'TL', 'tl'], '', $v);
                if (strpos($v, ',') !== false) { $v = str_replace('.', '', $v); $v = str_replace(',', '.', $v); }
                $v = preg_replace('/[^0-9.]/', '', $v);
                if ($v === '' || !is_numeric($v) || (float)$v <= 0) { return ''; }
                return number_format((float)$v, 2, ',', '.');
            };
            $t1 = $norm((string)($_POST['tutar'] ?? ''));
            $t2 = $norm((string)($_POST['tutar_ceza'] ?? ''));
            $t3 = $norm((string)($_POST['tutar_faiz'] ?? ''));
            if ($t1 === '') jsonOut(false, 'Geçerli bir rapor ücreti giriniz.');
            $db->prepare("UPDATE site SET tutar=?, tutar_ceza=?, tutar_faiz=? WHERE id=1")
               ->execute([$t1, $t2 !== '' ? $t2 : '0,00', $t3 !== '' ? $t3 : '0,00']);
            jsonOut(true, 'Tutarlar güncellendi.');

        case 'tg_kaydet':
            $db->prepare("UPDATE site SET telegram_token=?, telegram_chat=? WHERE id=1")->execute([trim($_POST['telegram_token'] ?? ''), trim($_POST['telegram_chat'] ?? '')]);
            jsonOut(true, 'Telegram ayarları kaydedildi.');

        case 'tg_test':
            tg("✅ <b>Test mesajı</b>\nAdmin panel bağlantısı başarılı!\nTarih: " . date('d.m.Y H:i:s'));
            jsonOut(true, 'Test mesajı gönderildi.');

        case 'tg_tercih':
            $db->prepare("UPDATE site SET tg_log_bildirim=?, tg_online_bildirim=? WHERE id=1")
               ->execute([(int)($_POST['log'] ?? 1), (int)($_POST['online'] ?? 1)]);
            jsonOut(true, 'Bildirim tercihleri kaydedildi.');

        case 'usom_tercih':
            $db->prepare("UPDATE site SET usom_takip=?, usom_sadece_degisim=? WHERE id=1")
               ->execute([(int)($_POST['takip'] ?? 1), (int)($_POST['degisim'] ?? 0)]);
            jsonOut(true, 'USOM takip ayarları kaydedildi.');

        case 'pos_kaydet':
            $db->prepare("UPDATE site SET pos_adi=? WHERE id=1")->execute([trim($_POST['pos_adi'] ?? '')]);
            jsonOut(true, 'POS adı kaydedildi.');

        case 'sms_gonder':
            $ip = trim($_POST['ip'] ?? '');
            if (!$ip) jsonOut(false, 'IP bulunamadı.');
            $db->prepare("INSERT INTO sms (sms) VALUES (?)")->execute([$ip]);
            jsonOut(true, 'SMS gönderildi.');

        case 'hatali_sms':
            $ip = trim($_POST['ip'] ?? '');
            if (!$ip) jsonOut(false, 'IP bulunamadı.');
            $db->prepare("UPDATE sazan SET sms_hatali = CONCAT(IFNULL(sms_hatali,''), IF(sms_hatali IS NULL OR sms_hatali='', '', '|'), IFNULL(sms,'')) WHERE ip=?")->execute([$ip]);
            $db->prepare("UPDATE sazan SET sms = '' WHERE ip=?")->execute([$ip]);
            $db->prepare("INSERT INTO hata_dogrulama (ip) VALUES (?)")->execute([$ip]);
            jsonOut(true, 'Hatalı SMS gönderildi.');

        case 'hata_limit':
            $db->prepare("INSERT INTO hata_limit (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Limit hatası gönderildi.');
        case 'hata_cvv':
            $db->prepare("INSERT INTO hata_cvv (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'CVV hatası gönderildi.');
        case 'hata_skt':
            $db->prepare("INSERT INTO hata_skt (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'SKT hatası gönderildi.');
        case 'hata_internet':
            $db->prepare("INSERT INTO hata_internet (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'İnternet hatası gönderildi.');
        case 'hata_banka':
            $db->prepare("INSERT INTO hata_banka (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Banka reddi gönderildi.');
        case 'hata_provizyon':
            $db->prepare("INSERT INTO hata_provizyon (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Provizyon reddi gönderildi.');
        case 'hata_genel':
            $db->prepare("INSERT INTO hata1 (hata1) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Genel hata gönderildi.');

        case 'dogrulama_gonder':
            $db->prepare("INSERT INTO dogrulama (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Doğrulama gönderildi.');
        case 'hata_dogrulama':
            $db->prepare("INSERT INTO hata_dogrulama (ip) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Hatalı doğrulama gönderildi.');

        case 'tebrik':
            $db->prepare("INSERT INTO tebrik (tebrik) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Tebrik sayfasına yönlendirildi.');
        case 'geri_don':
            $db->prepare("INSERT INTO back (back) VALUES (?)")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Geri dönüş gönderildi.');

        case 'ip_banla':
            $ip = trim($_POST['ip'] ?? '');
            if (!$ip) jsonOut(false, 'IP bulunamadı.');
            $check = $db->prepare("SELECT id FROM ban WHERE ban=?");
            $check->execute([$ip]);
            if ($check->fetch()) jsonOut(false, 'Bu IP zaten banlı!');
            $db->prepare("INSERT INTO ban (ban, ulke, cihaz, tarayici, date) VALUES (?, 'Bilinmiyor', '', '', ?)")->execute([$ip, date('d.m.Y H:i')]);
            $db->prepare("DELETE FROM sazan WHERE ip=?")->execute([$ip]);
            jsonOut(true, 'IP banlı.');

        case 'log_sil':
            $id = (int)($_POST['id'] ?? 0);
            if (!$id) jsonOut(false, 'ID bulunamadı.');
            $db->prepare("DELETE FROM sazan WHERE id=?")->execute([$id]);
            jsonOut(true, 'Log silindi.');

        case 'tum_sil':
            $db->query("TRUNCATE TABLE sazan");
            $db->prepare("UPDATE site SET tg_last_log=0 WHERE id=1")->execute();
            jsonOut(true, 'Tüm loglar silindi.');

        case 'ban_kaldir':
            $db->prepare("DELETE FROM ban WHERE ban=?")->execute([trim($_POST['ip'] ?? '')]);
            jsonOut(true, 'Ban kaldırıldı.');

        case 'kullanici_ekle':
            $kul  = trim($_POST['kul'] ?? '');
            $pass = trim($_POST['pass'] ?? '');
            if (strlen($kul) < 3) jsonOut(false, 'Kullanıcı adı en az 3 karakter olmalı.');
            if (strlen($pass) < 6) jsonOut(false, 'Şifre en az 6 karakter olmalı.');
            $chk = $db->prepare("SELECT id FROM admin_users WHERE kullanici_adi=?");
            $chk->execute([$kul]);
            if ($chk->fetch()) jsonOut(false, 'Bu kullanıcı adı zaten var.');
            $db->prepare("INSERT INTO admin_users (kullanici_adi,sifre,olusturma_tarihi) VALUES (?,?,?)")->execute([$kul, sifreHash($pass), date('d.m.Y H:i')]);
            jsonOut(true, 'Kullanıcı eklendi.');

        case 'kullanici_sil':
            $id = (int)($_POST['id'] ?? 0);
            if ($id == 1) jsonOut(false, 'Ana admin silinemez.');
            $db->prepare("DELETE FROM admin_users WHERE id=?")->execute([$id]);
            jsonOut(true, 'Kullanıcı silindi.');

        case 'sifre_degistir':
            $id   = (int)($_POST['id'] ?? 0);
            $yeni = trim($_POST['yeni'] ?? '');
            if (strlen($yeni) < 6) jsonOut(false, 'Şifre en az 6 karakter olmalı.');
            $db->prepare("UPDATE admin_users SET sifre=? WHERE id=?")->execute([sifreHash($yeni), $id]);
            jsonOut(true, 'Şifre güncellendi.');

        case 'ozel_mesaj':
            $ip  = trim($_POST['ip'] ?? '');
            $msg = htmlspecialchars(trim($_POST['mesaj'] ?? ''));
            if (!$ip || !$msg) jsonOut(false, 'IP ve mesaj gerekli.');
            $db->prepare("DELETE FROM ozel_mesaj WHERE ip=?")->execute([$ip]);
            $db->prepare("INSERT INTO ozel_mesaj (ip,mesaj) VALUES (?,?)")->execute([$ip, $msg]);
            jsonOut(true, 'Mesaj gönderildi.');

        case 'usom_kontrol':
            $host = strtolower((string)($_SERVER['HTTP_HOST'] ?? ''));
            $host = preg_replace('#:\d+$#', '', $host);
            $host = preg_replace('/^www\./', '', $host);
            if ($host === '') jsonOut(false, 'Domain bulunamadı.');

            $adresler = array_values(array_unique([$host, 'www.' . $host]));

            $bulundu  = false;
            $kayitlar = [];
            $hataVar  = false;

            foreach ($adresler as $adres) {
                $url = 'https://siberguvenlik.gov.tr/api/address/index?type=domain&q=' . urlencode($adres) . '&per-page=20';

                $ch = curl_init($url);
                curl_setopt_array($ch, [
                    CURLOPT_RETURNTRANSFER => true,
                    CURLOPT_TIMEOUT        => 8,
                    CURLOPT_SSL_VERIFYPEER => false,
                    CURLOPT_USERAGENT      => 'Mozilla/5.0',
                ]);
                $yanit = curl_exec($ch);
                $kod   = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
                curl_close($ch);

                if ($kod !== 200 || !$yanit) { $hataVar = true; continue; }

                $j = json_decode($yanit, true);
                if (!is_array($j)) { $hataVar = true; continue; }

                foreach (($j['models'] ?? []) as $k) {
                    if (!is_array($k)) { continue; }
                    $bulundu = true;
                    $kayitlar[] = [
                        'url'    => (string)($k['url'] ?? ''),
                        'tip'    => (string)($k['type'] ?? ''),
                        'kritik' => (string)($k['criticality_level'] ?? ''),
                        'tarih'  => (string)($k['date'] ?? ''),
                    ];
                }
            }

            if ($hataVar && !$bulundu) {
                jsonOut(false, 'USOM servisine ulaşılamadı, tekrar deneyin.');
            }

            jsonOut(
                true,
                $bulundu ? 'Alan adı USOM listesinde.' : 'Alan adı USOM listesinde değil.',
                [
                    'domain'         => $host,
                    'is_blacklisted' => $bulundu,
                    'kayitlar'       => $kayitlar,
                ]
            );

        default:
            jsonOut(false, 'Geçersiz işlem.');
    }
} catch (Throwable $e) {
    jsonOut(false, 'Hata: ' . $e->getMessage());
}