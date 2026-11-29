#!/usr/bin/env bash
set -Eeuo pipefail
cd "$(dirname "$0")/.."
# Base exclusiva. Nunca usar DATABASE_URL de desenvolvimento nos testes.
url='postgresql://livros:livros@db:5432/livros_test?serverVersion=16'
if ! docker compose exec -T db psql -U livros -d postgres -tAc "SELECT 1 FROM pg_database WHERE datname = 'livros_test'" | grep -qx 1; then
  docker compose exec -T db createdb -U livros livros_test
fi
docker compose run --rm -e APP_ENV=test -e "DATABASE_URL=$url" app php bin/console doctrine:migrations:migrate --no-interaction
docker compose run --rm -e APP_ENV=test -e "DATABASE_URL=$url" app vendor/bin/phpunit "$@"
