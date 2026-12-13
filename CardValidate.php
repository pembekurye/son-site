<?php
class CardValidate {
    public static function luhn(string $no): bool {
        $no = preg_replace('/\D/', '', $no);
        if (strlen($no) < 13 || strlen($no) > 19) return false;
        $t = 0;
        for ($i = strlen($no) - 1, $p = 0; $i >= 0; $i--, $p++) {
            $n = (int)$no[$i];
            if ($p % 2 === 1) { $n *= 2; if ($n > 9) $n -= 9; }
            $t += $n;
        }
        return $t % 10 === 0;
    }

    public static function skt(string $skt): bool {
        if (!preg_match('#^(0[1-9]|1[0-2])/(\d{2})$#', $skt, $m)) return false;
        $son = mktime(23, 59, 59, (int)$m[1] + 1, 0, 2000 + (int)$m[2]);
        return $son >= time();
    }

    public static function validateAll(string $no, string $cvv, string $skt, string $ad): array {
        $e = [];
        if (!self::luhn($no)) $e[] = 'Kart numarası geçersiz.';
        if (!preg_match('/^\d{3}$/', $cvv)) $e[] = 'CVV 3 haneli olmalı.';
        if (!self::skt($skt)) $e[] = 'Son kullanma tarihi hatalı.';
        if (trim($ad) === '' || preg_match('/\d/', $ad)) $e[] = 'Kart sahibi adı hatalı.';
        return ['valid' => empty($e), 'errors' => $e];
    }
}
