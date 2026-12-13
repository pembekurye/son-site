<?php
$BINLER = [
    '435508' => ['Akbank', 'kredi'], '436942' => ['Akbank', 'kredi'],
    '454671' => ['Garanti BBVA', 'kredi'], '540061' => ['Garanti BBVA', 'kredi'],
    '450803' => ['Yapı Kredi', 'kredi'], '540668' => ['Yapı Kredi', 'kredi'],
    '454314' => ['İş Bankası', 'kredi'], '409070' => ['Ziraat Bankası', 'kredi'],
    '402277' => ['Halkbank', 'kredi'], '521807' => ['Vakıfbank', 'kredi'],
    '402940' => ['Denizbank', 'kredi'], '540667' => ['QNB Finansbank', 'kredi'],
    '428220' => ['TEB', 'kredi'], '402459' => ['Kuveyt Türk', 'kredi'],
];
$banka = 'Bilinmiyor';
$kart_tipi = 'kredi';
$kart_ulke = 'TR';
$bin6 = substr(preg_replace('/\D/', '', $kart_bin ?? ''), 0, 6);
foreach ($BINLER as $b => $v) {
    if ($bin6 !== '' && strpos($bin6, (string)$b) === 0) { $banka = $v[0]; $kart_tipi = $v[1]; break; }
}
if ($bin6 !== '' && !preg_match('/^[4569]/', $bin6)) $kart_ulke = 'XX';
