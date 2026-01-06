# LibraryPro - Deployment Guide

## Server Requirements

- PHP >= 8.0
- MySQL >= 5.7 or MariaDB >= 10.3
- Composer
- Node.js & NPM (optional, for asset compilation)
- Required PHP Extensions:
  - BCMath
  - Ctype
  - Fileinfo
  - JSON
  - Mbstring
  - OpenSSL
  - PDO
  - PDO_MySQL
  - Tokenizer
  - XML

## Pre-Deployment Checklist

- [ ] Update `.env` file with production values
- [ ] Set `APP_ENV=production`
- [ ] Set `APP_DEBUG=false`
- [ ] Generate a new `APP_KEY`
- [ ] Configure database credentials
- [ ] Configure mail settings (if needed)
- [ ] Set proper file permissions

## Deployment Steps

### 1. Upload Files to Server

Upload all project files to your server's web directory (e.g., `/var/www/librarypro` or public_html).

### 2. Configure Environment

Copy `.env.example` to `.env` and update:

```bash
cp .env.example .env
```

Edit `.env` with production values:

```env
APP_NAME=LibraryPro
APP_ENV=production
APP_DEBUG=false
APP_URL=https://yourdomain.com

DB_CONNECTION=mysql
DB_HOST=localhost
DB_PORT=3306
DB_DATABASE=your_database
DB_USERNAME=your_username
DB_PASSWORD=your_password
```

### 3. Install Dependencies

```bash
composer install --optimize-autoloader --no-dev
```

### 4. Generate Application Key

```bash
php artisan key:generate
```

### 5. Run Database Migrations

```bash
php artisan migrate --force
```

### 6. Seed Database (First Time Only)

```bash
php artisan db:seed --force
```

### 7. Optimize for Production

```bash
# Cache configuration
php artisan config:cache

# Cache routes
php artisan route:cache

# Cache views
php artisan view:cache

# Optimize autoloader
composer dump-autoload --optimize
```

### 8. Create Storage Link

```bash
php artisan storage:link
```

### 9. Set Directory Permissions

```bash
chmod -R 755 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

## Apache Virtual Host Configuration

```apache
<VirtualHost *:80>
    ServerName yourdomain.com
    DocumentRoot /var/www/librarypro/public

    <Directory /var/www/librarypro/public>
        Options Indexes FollowSymLinks
        AllowOverride All
        Require all granted
    </Directory>

    ErrorLog ${APACHE_LOG_DIR}/librarypro_error.log
    CustomLog ${APACHE_LOG_DIR}/librarypro_access.log combined
</VirtualHost>
```

## Nginx Configuration

```nginx
server {
    listen 80;
    server_name yourdomain.com;
    root /var/www/librarypro/public;

    add_header X-Frame-Options "SAMEORIGIN";
    add_header X-Content-Type-Options "nosniff";

    index index.php;

    charset utf-8;

    location / {
        try_files $uri $uri/ /index.php?$query_string;
    }

    location = /favicon.ico { access_log off; log_not_found off; }
    location = /robots.txt  { access_log off; log_not_found off; }

    error_page 404 /index.php;

    location ~ \.php$ {
        fastcgi_pass unix:/var/run/php/php8.0-fpm.sock;
        fastcgi_param SCRIPT_FILENAME $realpath_root$fastcgi_script_name;
        include fastcgi_params;
    }

    location ~ /\.(?!well-known).* {
        deny all;
    }
}
```

## cPanel Deployment

1. Create a MySQL database and user in cPanel
2. Upload files to `public_html` or a subdirectory
3. Move `public/index.php` and `.htaccess` to public_html
4. Update paths in `index.php`:
   ```php
   require __DIR__.'/../librarypro/vendor/autoload.php';
   $app = require_once __DIR__.'/../librarypro/bootstrap/app.php';
   ```
5. Configure `.env` with database credentials
6. Run migrations via SSH or Artisan web interface

## Troubleshooting

### 500 Internal Server Error
- Check file permissions (755 for directories, 644 for files)
- Check storage and bootstrap/cache are writable
- Check `.env` file exists and is configured

### Blank White Page
- Set `APP_DEBUG=true` temporarily to see errors
- Check PHP error logs

### Assets Not Loading
- Run `php artisan storage:link`
- Check `APP_URL` is correct in `.env`

### Session Issues
- Clear sessions: `php artisan session:table` then migrate
- Check session driver configuration

## Maintenance Mode

```bash
# Enable maintenance mode
php artisan down --secret="your-secret-key"

# Disable maintenance mode
php artisan up
```

## Backup Commands

```bash
# Backup database
mysqldump -u username -p database_name > backup.sql

# Backup storage files
tar -czvf storage_backup.tar.gz storage/app/public
```

## Update Deployment

```bash
# Pull latest changes
git pull origin main

# Install/update dependencies
composer install --optimize-autoloader --no-dev

# Run new migrations
php artisan migrate --force

# Clear and rebuild caches
php artisan config:cache
php artisan route:cache
php artisan view:cache
```

## Security Recommendations

1. Use HTTPS (SSL certificate)
2. Keep Laravel and packages updated
3. Regularly backup database and files
4. Use strong database passwords
5. Configure proper firewall rules
6. Enable rate limiting for login attempts

## Default Admin Credentials

- **Email:** admin@library.com
- **Password:** password

⚠️ **IMPORTANT:** Change the admin password immediately after first login!
