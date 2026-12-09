#!/bin/sh
set -e
until php bin/console doctrine:migrations:migrate --no-interaction; do
  echo "En attente de PostgreSQL..."
  sleep 2
done
chown -R www-data:www-data var
exec "$@"
