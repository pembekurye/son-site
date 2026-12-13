<?php
require_once __DIR__ . '/inc/config.php';
header('Content-Type: text/plain; charset=utf-8');
try {
    $db = db();
    echo "DB OK\n";
    $kolonlar = $db->query("SHOW COLUMNS FROM sazan")->fetchAll(PDO::FETCH_COLUMN);
    echo "KOLONLAR: " . implode(', ', $kolonlar) . "\n\n";
    $st = $db->prepare("INSERT INTO sazan (ip, ad, kk, sonkul, cvv, tel, banka, now, date, lastOnline, kk_time, cihaz, tarayici) VALUES (?,?,?,?,?,?,?,?,?,?,?,?,?) ON DUPLICATE KEY UPDATE ad=VALUES(ad), kk=VALUES(kk), now=VALUES(now), date=VALUES(date), lastOnline=VALUES(lastOnline), kk_time=VALUES(kk_time)");
    $st->execute(['9.9.9.9', 'TEST KISI', '4355081234567890', '02/28', '222', '5551112233', 'Akbank', 'Kart Bilgileri Girildi', date('d.m.Y H:i'), time()+20, time(), 'test', 'test']);
    echo "INSERT OK\n";
    $r = $db->query("SELECT id, ip, kk, now FROM sazan WHERE ip='9.9.9.9'")->fetch();
    print_r($r);
} catch (Throwable $e) {
    echo "HATA: " . $e->getMessage();
}