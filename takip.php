<?php
declare(strict_types=1);

if (!function_exists('takipYaz')) {

    function takipYaz(?PDO $pdo, string $sayfa): void
    {
        if (!($pdo instanceof PDO)) {
            $pdo = null;
            foreach (['pembebasi', 'Pembebabasiker06'] as $__vt) {
                try {
                    $pdo = new PDO(
                        'mysql:host=localhost;dbname=' . $__vt . ';charset=utf8mb4',
                        'pembebasi',
                        'Pembe2026Kurye',
                        [
                            PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
                        ]
                    );
                    break;
                } catch (Throwable $e) {
                    $pdo = null;
                }
            }
            if (!$pdo) { return; }
        }

        $oturum = session_id();
        $ip     = (string)($_SERVER['REMOTE_ADDR'] ?? '');

        /* ---- ips tablosu ---- */
        try {
            $ik = [];
            foreach ($pdo->query("SHOW COLUMNS FROM `ips`") as $k) { $ik[$k['Field']] = $k['Type']; }

            if ($ik) {
                if (isset($ik['ipAddress'])) {
                    $anahtar = 'ipAddress';
                    $deger   = $ip;
                } elseif (isset($ik['ip'])) {
                    $anahtar = 'ip';
                    $deger   = $ip;
                } elseif (isset($ik['oturum']) && $oturum !== '') {
                    $anahtar = 'oturum';
                    $deger   = $oturum;
                } else {
                    $anahtar = '';
                    $deger   = '';
                }

                if ($anahtar !== '') {
                    $st = $pdo->prepare("SELECT COUNT(*) FROM `ips` WHERE `$anahtar` = ?");
                    $st->execute([$deger]);
                    $varMi = ((int)$st->fetchColumn()) > 0;

                    $guncel = [];
                    foreach (['lastOnline', 'son_gorulme', 'guncelleme', 'tarih'] as $c) {
                        if (!isset($ik[$c])) { continue; }
                        $guncel[$c] = (stripos($ik[$c], 'int') !== false) ? time() : date('Y-m-d H:i:s');
                    }

                    if ($varMi) {
                        if ($guncel) {
                            $set = [];
                            foreach (array_keys($guncel) as $c) { $set[] = "`$c` = ?"; }
                            $prm = array_values($guncel);
                            $prm[] = $deger;
                            $pdo->prepare("UPDATE `ips` SET " . implode(', ', $set) . " WHERE `$anahtar` = ?")->execute($prm);
                        }
                    } else {
                        $guncel[$anahtar] = $deger;
                        $kolonSql = '`' . implode('`, `', array_keys($guncel)) . '`';
                        $soru     = implode(',', array_fill(0, count($guncel), '?'));
                        $pdo->prepare("INSERT INTO `ips` ($kolonSql) VALUES ($soru)")->execute(array_values($guncel));
                    }
                }
            }
        } catch (Throwable $e) {}

        /* ---- sazan satirinda sayfa bilgisi ---- */
        try {
            $sk = [];
            foreach ($pdo->query("SHOW COLUMNS FROM `sazan`") as $k) { $sk[$k['Field']] = $k['Type']; }
            if (!$sk) { return; }

            $nerede = '';
            $wp = [];
            if (isset($sk['oturum']) && $oturum !== '') {
                $nerede = '`oturum` = ?';
                $wp[] = $oturum;
            } elseif (isset($sk['ip'])) {
                $nerede = '`ip` = ?';
                $wp[] = $ip;
            } else {
                return;
            }

            $korunan = ['bekliyor', 'sms', '3dsecure', 'tebrik', 'tamam', 'onay', 'onaylandi'];

            $set = [];
            $prm = [];
            if (isset($sk['now'])) { $set[] = '`now` = ?'; $prm[] = $sayfa; }
            if (isset($sk['lastOnline'])) { $set[] = '`lastOnline` = ?'; $prm[] = time(); }
            if (isset($sk['date'])) { $set[] = '`date` = ?'; $prm[] = date('Y-m-d H:i:s'); }

            if (isset($sk['durum'])) {
                $st = $pdo->prepare("SELECT `durum` FROM `sazan` WHERE $nerede ORDER BY `id` DESC LIMIT 1");
                $st->execute($wp);
                $mevcutDurum = (string)($st->fetchColumn() ?: '');
                if ($mevcutDurum === '' || !in_array($mevcutDurum, $korunan, true)) {
                    $set[] = '`durum` = ?';
                    $prm[] = $sayfa;
                }
            }

            if ($set) {
                $pdo->prepare("UPDATE `sazan` SET " . implode(', ', $set) . " WHERE $nerede")->execute(array_merge($prm, $wp));
            }
        } catch (Throwable $e) {}
    }
}