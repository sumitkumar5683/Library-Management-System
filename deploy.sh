#!/bin/bash

# ===========================================
# LibraryPro - Production Deployment Script
# ===========================================

echo "🚀 Starting LibraryPro Deployment..."
echo "====================================="

# Exit on error
set -e

# Check if running as root
if [ "$EUID" -eq 0 ]; then
    echo "⚠️  Please do not run as root. Run as your web server user."
    exit 1
fi

# Check for .env file
if [ ! -f ".env" ]; then
    echo "📋 Creating .env file from .env.example..."
    cp .env.example .env
    echo "⚠️  Please edit .env file with your production settings before continuing."
    exit 1
fi

# Install Composer dependencies (production)
echo ""
echo "📦 Installing Composer dependencies..."
composer install --optimize-autoloader --no-dev --no-interaction

# Generate application key if not set
if grep -q "APP_KEY=$" .env || grep -q "APP_KEY=base64:" .env; then
    echo ""
    echo "🔑 Application key already set."
else
    echo ""
    echo "🔑 Generating application key..."
    php artisan key:generate --force
fi

# Run database migrations
echo ""
echo "🗄️  Running database migrations..."
php artisan migrate --force

# Seed database (uncomment for first deployment)
# echo ""
# echo "🌱 Seeding database..."
# php artisan db:seed --force

# Create storage link
echo ""
echo "🔗 Creating storage link..."
php artisan storage:link 2>/dev/null || echo "Storage link already exists."

# Clear all caches
echo ""
echo "🧹 Clearing caches..."
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

# Optimize for production
echo ""
echo "⚡ Optimizing for production..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Set permissions
echo ""
echo "🔒 Setting file permissions..."
chmod -R 755 storage bootstrap/cache
chmod -R 644 .env

# Optimize autoloader
echo ""
echo "📚 Optimizing autoloader..."
composer dump-autoload --optimize

echo ""
echo "====================================="
echo "✅ Deployment Complete!"
echo "====================================="
echo ""
echo "📝 Next Steps:"
echo "   1. Configure your web server (Apache/Nginx)"
echo "   2. Set up SSL certificate for HTTPS"
echo "   3. Login and change the admin password"
echo "   4. Test all functionality"
echo ""
echo "🔐 Default Admin Credentials:"
echo "   Email: admin@library.com"
echo "   Password: password"
echo ""
echo "⚠️  Remember to change the admin password!"
