#!/usr/bin/env bash
set -euo pipefail

# Production deployment script for mrob.dk
# Usage: ./deploy/deploy.sh [path-to-app-on-server]
#
# Prerequisites on the server:
# - PHP 8.3+, Composer, Node.js/npm
# - Git repository cloned to the deploy path
# - .env file present (copy from .env.production.example and fill in secrets)

APP_PATH="${1:-$(cd "$(dirname "$0")/.." && pwd)}"
BRANCH="${DEPLOY_BRANCH:-main}"

echo "==> Deploying mrob.dk from branch: ${BRANCH}"
echo "==> Application path: ${APP_PATH}"

cd "${APP_PATH}"

echo "==> Enabling maintenance mode"
php artisan down --retry=60 || true

echo "==> Pulling latest code"
git fetch origin
git checkout "${BRANCH}"
git pull origin "${BRANCH}"

echo "==> Installing PHP dependencies"
composer install --no-dev --optimize-autoloader --no-interaction

echo "==> Installing and building frontend assets"
npm ci
npm run build

echo "==> Running database migrations"
php artisan migrate --force

echo "==> Optimizing application"
php artisan config:cache
php artisan route:cache
php artisan view:cache
php artisan event:cache

echo "==> Restarting queue workers"
php artisan queue:restart || true

echo "==> Disabling maintenance mode"
php artisan up

echo "==> Deployment complete"
