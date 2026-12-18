#!/bin/sh
# Chaque instance démarre avec une copie neuve des données : c'est ce qui remet la démo à neuf.
set -e
[ -d /tmp/storage ] || cp -R /app/demo-data /tmp/storage
exec frankenphp run --config /app/deploy/Caddyfile --adapter caddyfile
