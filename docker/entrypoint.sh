#!/bin/sh
set -e

PORT="${PORT:-80}"
sed -i "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -i "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf
grep -q "UseCanonicalName" /etc/apache2/apache2.conf || printf "\nServerName localhost\nUseCanonicalName Off\n" >> /etc/apache2/apache2.conf

php /usr/local/bin/init_db.php || true

exec apache2-foreground
