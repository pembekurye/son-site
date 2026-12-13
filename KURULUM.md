# Kurulum

1. `sql/schema.sql` dosyasını phpMyAdmin'de içe aktar.
2. `inc/config.php` içinde DB_HOST, DB_NAME, DB_USER, DB_PASS ve SECRET değerlerini doldur.
3. `storage/` klasörünü oluştur, izin 775.
4. `assets/fonts/` içine fontları, `assets/img/` içine logoları koy (aşağıdaki adlarla).
5. Cron ekle:
   - `*/5 * * * * php /yol/cron/temizlik.php`
   - `0 4 * * * php /yol/cron/yedek.php`

## Gerekli görseller
- `assets/img/turkiye-gov-tr.png`
- `assets/img/edevlet-shield.png`
- `assets/img/baskanlik-seal.png`
- `assets/img/turksat.png`
- `assets/img/favicon.png`
- `assets/img/icon-192.png`
- `assets/img/icon-512.png`
- `assets/img/apple-touch-icon.png`

## Gerekli fontlar
- `assets/fonts/sourcepro-400.woff`
- `assets/fonts/sourcepro-600.woff`
- `assets/fonts/titillium-web-v5-latin-ext_latin-regular.woff2`
- `assets/fonts/titillium-web-v5-latin-ext_latin-600.woff2`

## Giriş
- Panel: `/giris.php` — admin / 123456
- Test TC: 10000000146
- Bot koruması varsayılan açık (Engelle). Kendini banlarsan `?bot=0` ile geç.

## Not
Fiyat tek yerden: `inc/config.php` → TUTAR
