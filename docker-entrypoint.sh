#!/bin/bash
set -e

if [ ! -f "artisan" ]; then
    echo "Creating fresh Laravel application..."
    composer create-project laravel/laravel . --prefer-dist --no-interaction

    echo "Configuring local package repository..."
    composer config repositories.local '{"type": "path", "url": "/var/www/package"}'
    
    composer config minimum-stability dev
    composer config prefer-stable true

    echo "Building Package Frontend Assets..."
    cd /var/www/package
    if [ ! -d "node_modules" ]; then
        npm install
    fi
    npm run build
    cd /var/www/html

    echo "Installing quotes package..."
    composer require fmtod/quotes-package:@dev
    
    echo "Publishing assets/config if needed..."
    php artisan vendor:publish --provider="FmTod\Quotes\QuotesServiceProvider" --force || true
fi

echo "Starting server on port 8000..."
exec php artisan serve --host=0.0.0.0 --port=8000
