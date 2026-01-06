@echo off
REM ===========================================
REM LibraryPro - Windows Deployment Script
REM ===========================================

echo.
echo ========================================
echo   LibraryPro - Production Deployment
echo ========================================
echo.

REM Check for .env file
if not exist ".env" (
    echo [INFO] Creating .env file from .env.example...
    copy .env.example .env
    echo.
    echo [WARNING] Please edit .env file with your production settings!
    echo [WARNING] Then run this script again.
    pause
    exit /b 1
)

REM Install Composer dependencies (production)
echo.
echo [STEP 1/7] Installing Composer dependencies...
call composer install --optimize-autoloader --no-dev --no-interaction
if errorlevel 1 goto :error

REM Generate application key
echo.
echo [STEP 2/7] Checking application key...
php artisan key:generate --force
if errorlevel 1 goto :error

REM Run database migrations
echo.
echo [STEP 3/7] Running database migrations...
php artisan migrate --force
if errorlevel 1 goto :error

REM Create storage link
echo.
echo [STEP 4/7] Creating storage link...
php artisan storage:link
if errorlevel 1 echo [WARNING] Storage link may already exist.

REM Clear all caches
echo.
echo [STEP 5/7] Clearing caches...
php artisan cache:clear
php artisan config:clear
php artisan view:clear
php artisan route:clear

REM Optimize for production
echo.
echo [STEP 6/7] Optimizing for production...
php artisan config:cache
php artisan route:cache
php artisan view:cache
if errorlevel 1 goto :error

REM Optimize autoloader
echo.
echo [STEP 7/7] Optimizing autoloader...
call composer dump-autoload --optimize
if errorlevel 1 goto :error

echo.
echo ========================================
echo   Deployment Complete!
echo ========================================
echo.
echo Next Steps:
echo   1. Configure your web server
echo   2. Set up SSL certificate for HTTPS
echo   3. Login and change admin password
echo.
echo Default Admin Credentials:
echo   Email: admin@library.com
echo   Password: password
echo.
echo WARNING: Change the admin password!
echo.
pause
exit /b 0

:error
echo.
echo ========================================
echo   ERROR: Deployment failed!
echo ========================================
echo Please check the error message above.
pause
exit /b 1
