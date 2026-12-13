<?php
require_once __DIR__ . '/config.php';
header('Content-Type: application/json; charset=utf-8');
$db = db();

foreach ([
    "ALTER TABLE site ADD COLUMN usom_durum INT DEFAULT -1",
    "ALTER TABLE site ADD COLUMN usom_son INT DEFAULT 0",
    "ALTER TABLE site ADD COLUMN usom_takip TINYINT DEFAULT 1",
    "ALTER TABLE site ADD COLUMN usom_sadece_degisim TINYINT DEFAULT 0",
] as $sql) { try { $db->query($sql); } catch (Throwable $e) {} }

$site = $db->query("SELECT * FROM site WHERE id=1")->fetch(PDO::FETCH_OBJ);

if ($site && $site->tg_key === '') {
    $site->tg_key = bin2hex(random_bytes(12));
    $db->prepare("UPDATE site SET tg_key=? WHERE id=1")->execute([$site->tg_key]);
}

$key = trim($_GET['key'] ?? '');
if (empty($_SESSION['admin_login'])) {
    if (!$site || $site->tg_key === '' || !hash_equals($site->tg_key, $key)) {
        jsonOut(false, 'Yetkisiz erişim.');
    }
}

if (!function_exists('e')) {
    function e($v) { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
}

$domain = strtolower(trim($_GET['domain'] ?? ($_SERVER['HTTP_HOST'] ?? '')));
$domain = preg_replace('#:\d+$#', '', $domain);
$domain = preg_replace('/^www\./', '', $domain);
if ($domain === '') jsonOut(false, 'Domain bulunamadı.');

if (!$site || (int)$site->usom_takip !== 1) jsonOut(true, 'USOM takibi kapalı.');

$adresler = array_values(array_unique([$domain, 'www.' . $domain]));
$bulundu  = false;
$kayitlar = [];
$hataVar  = false;

foreach ($adresler as $adres) {
    $url = 'https://siberguvenlik.gov.tr/api/address/index?type=domain&q=' . urlencode($adres) . '&per-page=20';
    $ch = curl_init($url);
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 10,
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
        if (!is_array($k)) continue;
        $bulundu = true;
        $kayitlar[] = [
            'url'    => (string)($k['url'] ?? ''),
            'kritik' => (string)($k['criticality_level'] ?? ''),
            'tarih'  => (string)($k['date'] ?? ''),
        ];
    }
}

$durum = $hataVar && !$bulundu ? -2 : ($bulundu ? 1 : 0); // -2 ulaşılamadı, 0 temiz, 1 listede
$onceki = (int)($site->usom_durum ?? -1);

if (isset($_GET['debug'])) {
    jsonOut(true, 'debug', [
        'domain'   => $domain,
        'durum'    => $durum,
        'onceki'   => $onceki,
        'kayit'    => count($kayitlar),
        'takip'    => (int)$site->usom_takip,
        'sadece_degisim' => (int)$site->usom_sadece_degisim,
    ]);
}

$degisti = ($durum !== $onceki);
$gonder  = $degisti || ((int)$site->usom_sadece_degisim !== 1);

if ($gonder && !empty($site->telegram_token) && !empty($site->telegram_chat)) {
    if ($durum === 1) {
        $m  = "⚠️ <b>USOM: KARA LİSTE</b>\n";
        $m .= "<code>" . e($domain) . "</code> USOM listesinde görünüyor.\n";
        $m .= "Kayıt: " . count($kayitlar) . "\n";
        foreach (array_slice($kayitlar, 0, 3) as $k) {
            $m .= "• " . e($k['url']) . " (" . e($k['kritik']) . ")\n";
        }
    } elseif ($durum === 0) {
        $m  = "✅ <b>USOM: TEMİZ</b>\n";
        $m .= "<code>" . e($domain) . "</code> kara listede değil.\n";
        $m .= "Değişim: " . ($degisti ? 'evet' : 'yok') . "\n";
    } else {
        $m  = "❓ <b>USOM: KONTROL EDİLEMEDİ</b>\n";
        $m .= "<code>" . e($domain) . "</code>\n";
        $m .= "Servise ulaşılamadı, sonraki turda tekrar denenecek.\n";
    }
    $m .= "Saat: " . date('d.m.Y H:i:s');

    if (!tg($m)) {
        try {
            $db->query("CREATE TABLE IF NOT EXISTS tg_hata (id INT AUTO_INCREMENT PRIMARY KEY, mesaj VARCHAR(255) DEFAULT '', tarih VARCHAR(30) DEFAULT '') ENGINE=InnoDB DEFAULT CHARSET=utf8mb4");
            $db->prepare("INSERT INTO tg_hata (mesaj, tarih) VALUES (?, ?)")
               ->execute(['usom gönderilemedi', date('d.m.Y H:i:s')]);
        } catch (Throwable $e) {}
    }
}

$db->prepare("UPDATE site SET usom_durum=?, usom_son=? WHERE id=1")->execute([$durum, time()]);

jsonOut(true, $durum === 1 ? 'Kara listede.' : ($durum === 0 ? 'Temiz.' : 'Kontrol edilemedi.'), ['durum' => $durum]);