#!/bin/sh
set -eu

if [ -z "${APP_KEY:-}" ]; then
    printf '%s\n' 'APP_KEY is required. Set it in Railway service variables.' >&2
    exit 1
fi

port="${PORT:-8080}"
case "$port" in
    ''|*[!0-9]*)
        printf '%s\n' 'PORT must contain only digits.' >&2
        exit 1
        ;;
esac

sed -i "s/Listen 80/Listen ${port}/" /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf

exec apache2-foreground
