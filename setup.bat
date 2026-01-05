@echo off
echo ====================================
echo Setup Demo Laravel Application
echo ====================================

echo.
echo [1/7] Clearing caches...
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

echo.
echo [2/7] Running migrations...
php artisan migrate:fresh --seed

echo.
echo [3/7] Creating symbolic link for storage...
php artisan storage:link

echo.
echo [4/7] Installation complete!
echo.
echo ====================================
echo Credentials for login:
echo Email: admin@test.com
echo Password: password
echo ====================================
echo.
echo Starting Laravel server...
php artisan serve
