<?php
/** CIDR tabanlı VPN/hosting tespiti. Aktif değil; istenirse header'dan çağrılır. */
class VPNDetect {
    private static $aralik = [
        '173.245.48.0/20', '103.21.244.0/22', '141.101.64.0/18', '108.162.192.0/18',
        '190.93.240.0/20', '188.114.96.0/20', '198.41.128.0/17', '162.158.0.0/15',
        '104.16.0.0/13', '104.24.0.0/14', '172.64.0.0/13',
        '3.0.0.0/8', '13.0.0.0/8', '18.0.0.0/8', '52.0.0.0/8', '54.0.0.0/8',
        '104.131.0.0/16', '159.65.0.0/16', '167.99.0.0/16', '178.62.0.0/16',
        '45.33.0.0/16', '45.56.0.0/16', '50.116.0.0/16', '66.228.0.0/16',
        '45.76.0.0/16', '108.61.0.0/16', '149.28.0.0/16',
        '51.38.0.0/16', '51.68.0.0/16', '51.75.0.0/16', '51.77.0.0/16',
        '5.9.0.0/16', '46.4.0.0/16', '78.46.0.0/15', '88.99.0.0/16', '138.201.0.0/16',
        '144.76.0.0/16', '148.251.0.0/16', '159.69.0.0/16', '176.9.0.0/16',
        '34.64.0.0/10', '35.184.0.0/13', '13.64.0.0/11', '20.0.0.0/8', '40.64.0.0/10',
        '185.220.100.0/22',
    ];

    public static function isVPN(string $ip): bool {
        if (self::ozel($ip)) return false;
        foreach (self::$aralik as $r) if (self::icinde($ip, $r)) return true;
        return false;
    }

    private static function ozel(string $ip): bool {
        foreach (['10.0.0.0/8', '172.16.0.0/12', '192.168.0.0/16', '127.0.0.0/8'] as $r) {
            if (self::icinde($ip, $r)) return true;
        }
        return false;
    }

    private static function icinde(string $ip, string $aralik): bool {
        if (strpos($aralik, '/') === false) return $ip === $aralik;
        [$alt, $bit] = explode('/', $aralik);
        $ipL = ip2long($ip);
        $altL = ip2long($alt);
        if ($ipL === false || $altL === false) return false;
        $mask = -1 << (32 - (int)$bit);
        return ($ipL & $mask) === ($altL & $mask);
    }
}
