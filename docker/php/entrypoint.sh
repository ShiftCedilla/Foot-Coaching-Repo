#!/bin/bash
set -e

if [ ! -f /app/vendor/autoload.php ]; then
    echo "==> Installation des dépendances Composer..."
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

exec "$@"
