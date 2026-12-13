<?php
/**
 * T.C. Kimlik Numarası algoritmik doğrulama.
 * Harici dosya gerektirmez.
 */
class TcValidator
{
    public static function gecerli(string $tc): bool
    {
        $tc = preg_replace('/\D/', '', $tc);
        if (strlen($tc) !== 11) return false;
        if ($tc[0] === '0') return false;

        $d = array_map('intval', str_split($tc));

        $tek  = $d[0] + $d[2] + $d[4] + $d[6] + $d[8];
        $cift = $d[1] + $d[3] + $d[5] + $d[7];

        $onuncu = (($tek * 7) - $cift) % 10;
        if ($onuncu < 0) $onuncu += 10;
        if ($onuncu !== $d[9]) return false;

        if (array_sum(array_slice($d, 0, 10)) % 10 !== $d[10]) return false;

        return true;
    }
}