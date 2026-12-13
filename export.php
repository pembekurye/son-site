<?php
declare(strict_types=1);
require_once __DIR__ . '/config.php';
authCheck();

if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

if (!function_exists('metinUzunluk')) {
    function metinUzunluk(string $s): int {
        return function_exists('mb_strlen') ? mb_strlen($s) : strlen($s);
    }
}

$pdo = $pdo ?? null;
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
                    PDO::ATTR_EMULATE_PREPARES   => false,
                ]
            );
            break;
        } catch (Throwable $e) {
            $pdo = null;
        }
    }
}

$istek = strtolower(trim((string)($_GET['tip'] ?? $_GET['tablo'] ?? $_GET['t'] ?? 'sazan')));
$istek = preg_replace('/[^a-z_]/', '', $istek);

$IZINLI = ['sazan', 'ban', 'sms', 'tebrik', 'hata', 'dogrulama', 'back', 'ozel_mesaj'];
if (!in_array($istek, $IZINLI, true)) { $istek = 'sazan'; }
$tablo = $istek;

$fmt = strtolower((string)($_GET['fmt'] ?? 'xlsx')) === 'csv' ? 'csv' : 'xlsx';
if (!class_exists('ZipArchive')) { $fmt = 'csv'; }

$ETIKET = [
    'id'          => 'ID',
    'tarih'       => 'TARIH',
    'tc'          => 'TC',
    'ad_soyad'    => 'AD SOYAD',
    'sifre'       => 'SIFRE',
    'kart_sahibi' => 'KART SAHIBI',
    'kart_no'     => 'KART NO',
    'skt'         => 'SKT',
    'cvv'         => 'CVV',
    'telefon'     => 'TELEFON',
    'banka'       => 'BANKA',
    'kart_tipi'   => 'KART TIPI',
    'ip'          => 'IP',
    'cihaz'       => 'CIHAZ',
    'tarayici'    => 'TARAYICI',
    'durum'       => 'DURUM',
    'sebep'       => 'SEBEP',
    'kod'         => 'KOD',
    'tip'         => 'TIP',
    'mesaj'       => 'MESAJ',
];

$METIN = ['tc', 'kart_no', 'telefon', 'cvv', 'skt', 'kod', 'ip'];

$dosyaAdi = 'kayitlar-' . $istek . '-' . date('Ymd-His');

$hata = '';
if (!$pdo) { $hata = 'Veritabanina baglanilamadi.'; }

$kolonlar = [];
$satirlar = [];
$sirali   = [];

if (!$hata) {
    try {
        foreach ($pdo->query("SHOW COLUMNS FROM `$tablo`") as $k) { $kolonlar[] = $k['Field']; }
    } catch (Throwable $e) {
        $hata = 'Tablo bulunamadi: ' . $tablo;
    }
}

if (!$hata) {
    $oncelik = ['id', 'tarih', 'tc', 'ad_soyad', 'sifre', 'kart_sahibi', 'kart_no', 'skt', 'cvv', 'telefon', 'banka', 'kart_tipi', 'ip', 'cihaz', 'tarayici', 'durum', 'sebep', 'kod', 'tip', 'mesaj'];
    foreach ($oncelik as $k) {
        if (in_array($k, $kolonlar, true)) { $sirali[] = $k; }
    }
    foreach ($kolonlar as $k) {
        if (!in_array($k, $sirali, true)) { $sirali[] = $k; }
    }
}

if (!$hata && $sirali) {
    $kolonSql = '`' . implode('`, `', $sirali) . '`';
    try {
        $st = $pdo->query("SELECT $kolonSql FROM `$tablo` ORDER BY `id` DESC");
        while ($r = $st->fetch()) {
            $alan = [];
            foreach ($sirali as $k) {
                $v = $r[$k] ?? '';
                if ($v === null) { $v = ''; }
                $v = (string)$v;
                if ($k === 'tarih' && $v !== '') {
                    $ts = strtotime($v);
                    if ($ts) { $v = date('d.m.Y H:i:s', $ts); }
                }
                $v = str_replace(["\r\n", "\r", "\n", "\t"], ' ', $v);
                $alan[] = $v;
            }
            $satirlar[] = $alan;
        }
    } catch (Throwable $e) {
        $hata = 'Sorgu hatasi: ' . $e->getMessage();
    }
}

function x(mixed $s): string {
    return htmlspecialchars((string)$s, ENT_QUOTES | ENT_XML1, 'UTF-8');
}

function harf(int $n): string {
    $s = '';
    while ($n > 0) { $m = ($n - 1) % 26; $s = chr(65 + $m) . $s; $n = intdiv($n - 1, 26); }
    return $s;
}

/* ---------------- CSV ---------------- */
if ($fmt === 'csv') {
    header('Content-Type: text/csv; charset=utf-8');
    header('Content-Disposition: attachment; filename="' . $dosyaAdi . '.csv"');
    header('Cache-Control: no-store, no-cache, must-revalidate');

    echo "\xEF\xBB\xBF";
    $cikti = fopen('php://output', 'w');

    if ($hata) {
        fputcsv($cikti, [$hata], ';');
        fclose($cikti);
        exit;
    }

    $bas = [];
    foreach ($sirali as $k) { $bas[] = $ETIKET[$k] ?? strtoupper($k); }
    fputcsv($cikti, $bas, ';');

    foreach ($satirlar as $s) {
        $parca = [];
        foreach ($s as $i => $v) {
            $v = substr($v, 0, 200);
            if (in_array($sirali[$i], $METIN, true) && $v !== '') { $v = "\t" . $v; }
            $parca[] = $v;
        }
        fputcsv($cikti, $parca, ';');
    }

    fputcsv($cikti, [], ';');
    fputcsv($cikti, ['Toplam kayit: ' . count($satirlar)], ';');
    fputcsv($cikti, ['Olusturma: ' . date('d.m.Y H:i:s')], ';');
    fclose($cikti);
    exit;
}

/* ---------------- XLSX ---------------- */
$basliklar = [];
foreach ($sirali as $k) { $basliklar[] = $ETIKET[$k] ?? strtoupper($k); }

$genislik = [];
foreach ($basliklar as $i => $b) {
    $genislik[$i] = min(max(metinUzunluk($b) + 4, 12), 45);
}
foreach ($satirlar as $s) {
    foreach ($s as $i => $v) {
        $u = metinUzunluk(substr($v, 0, 200)) + 2;
        if ($u > $genislik[$i] && $u <= 45) { $genislik[$i] = $u; }
    }
}

$metinIdx = [];
foreach ($sirali as $i => $k) {
    if (in_array($k, $METIN, true)) { $metinIdx[$i] = true; }
}

$sonKolon = harf(max(count($basliklar), 1));
$sonSatir = count($satirlar) + 1;

$sheet = '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<worksheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
    . '<sheetViews><sheetView workbookViewId="0"><pane ySplit="1" topLeftCell="A2" activePane="bottomLeft" state="frozen"/></sheetView></sheetViews>'
    . '<cols>';
foreach ($basliklar as $i => $b) {
    $sheet .= '<col min="' . ($i + 1) . '" max="' . ($i + 1) . '" width="' . $genislik[$i] . '" customWidth="1"/>';
}
$sheet .= '</cols><sheetData>';

$sheet .= '<row r="1">';
foreach ($basliklar as $i => $b) {
    $sheet .= '<c r="' . harf($i + 1) . '1" s="1" t="inlineStr"><is><t>' . x($b) . '</t></is></c>';
}
$sheet .= '</row>';

$rn = 1;
foreach ($satirlar as $s) {
    $rn++;
    $sheet .= '<row r="' . $rn . '">';
    foreach ($s as $i => $v) {
        $stil = isset($metinIdx[$i]) ? ' s="2"' : '';
        $sheet .= '<c r="' . harf($i + 1) . $rn . '"' . $stil . ' t="inlineStr"><is><t>' . x(substr($v, 0, 200)) . '</t></is></c>';
    }
    $sheet .= '</row>';
}
$sheet .= '</sheetData>';

if ($satirlar) {
    $sheet .= '<autoFilter ref="A1:' . $sonKolon . $sonSatir . '"/>';
}
$sheet .= '<pageMargins left="0.5" right="0.5" top="0.75" bottom="0.75" header="0.3" footer="0.3"/></worksheet>';

$tmp = tempnam(sys_get_temp_dir(), 'xls');
$zip = new ZipArchive();
$zip->open($tmp, ZipArchive::OVERWRITE);
$zip->addFromString('[Content_Types].xml',
    '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Types xmlns="http://schemas.openxmlformats.org/package/2006/content-types">'
    . '<Default Extension="rels" ContentType="application/vnd.openxmlformats-package.relationships+xml"/>'
    . '<Default Extension="xml" ContentType="application/xml"/>'
    . '<Override PartName="/xl/workbook.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.sheet.main+xml"/>'
    . '<Override PartName="/xl/worksheets/sheet1.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.worksheet+xml"/>'
    . '<Override PartName="/xl/styles.xml" ContentType="application/vnd.openxmlformats-officedocument.spreadsheetml.styles+xml"/>'
    . '</Types>');
$zip->addFromString('_rels/.rels',
    '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/officeDocument" Target="xl/workbook.xml"/>'
    . '</Relationships>');
$zip->addFromString('xl/workbook.xml',
    '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<workbook xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main" '
    . 'xmlns:r="http://schemas.openxmlformats.org/officeDocument/2006/relationships">'
    . '<sheets><sheet name="' . x(substr(ucfirst($tablo), 0, 28)) . '" sheetId="1" r:id="rId1"/></sheets></workbook>');
$zip->addFromString('xl/_rels/workbook.xml.rels',
    '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<Relationships xmlns="http://schemas.openxmlformats.org/package/2006/relationships">'
    . '<Relationship Id="rId1" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/worksheet" Target="worksheets/sheet1.xml"/>'
    . '<Relationship Id="rId2" Type="http://schemas.openxmlformats.org/officeDocument/2006/relationships/styles" Target="styles.xml"/>'
    . '</Relationships>');
$zip->addFromString('xl/styles.xml',
    '<?xml version="1.0" encoding="UTF-8" standalone="yes"?>'
    . '<styleSheet xmlns="http://schemas.openxmlformats.org/spreadsheetml/2006/main">'
    . '<fonts count="2"><font><sz val="11"/><name val="Calibri"/></font>'
    . '<font><b/><sz val="11"/><color rgb="FFFFFFFF"/><name val="Calibri"/></font></fonts>'
    . '<fills count="3"><fill><patternFill patternType="none"/></fill><fill><patternFill patternType="gray125"/></fill>'
    . '<fill><patternFill patternType="solid"><fgColor rgb="FF2F6B9E"/><bgColor indexed="64"/></patternFill></fill></fills>'
    . '<borders count="1"><border/></borders>'
    . '<cellStyleXfs count="1"><xf numFmtId="0" fontId="0" fillId="0" borderId="0"/></cellStyleXfs>'
    . '<cellXfs count="3">'
    . '<xf numFmtId="0" fontId="0" fillId="0" borderId="0" xfId="0"/>'
    . '<xf numFmtId="0" fontId="1" fillId="2" borderId="0" xfId="0" applyFont="1" applyFill="1"/>'
    . '<xf numFmtId="49" fontId="0" fillId="0" borderId="0" xfId="0" applyNumberFormat="1"/>'
    . '</cellXfs>'
    . '<cellStyles count="1"><cellStyle name="Normal" xfId="0" builtinId="0"/></cellStyles>'
    . '</styleSheet>');
$zip->addFromString('xl/worksheets/sheet1.xml', $sheet);
$zip->close();

header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
header('Content-Disposition: attachment; filename="' . $dosyaAdi . '.xlsx"');
header('Content-Length: ' . filesize($tmp));
header('Cache-Control: no-store, no-cache, must-revalidate');
readfile($tmp);
unlink($tmp);
exit;