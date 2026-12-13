#!/bin/bash
B=https://raw.githubusercontent.com/pembekurye/dosyalarim/main
mkdir -p img fonts
for f in e-devlet.png edevlet.png logo.png logo_6002.png header.png tls.png nvi.png teb.png; do
  wget -q -O "img/raw-$f" "$B/$f"
done
for f in sourcepro-400.woff sourcepro-600.woff titillium-web-v5-latin-ext_latin-regular.woff2 titillium-web-v5-latin-ext_latin-600.woff2; do
  wget -q -O "fonts/$f" "$B/$f"
done
echo bitti
