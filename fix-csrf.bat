@echo off
echo ================================================
echo LPIM - Fix CSRF Token Issues
echo ================================================
echo.

echo [1/4] Clearing cache...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo.
echo [2/4] Regenerating application key...
php artisan key:generate

echo.
echo [3/4] Creating session table...
php artisan session:table
php artisan migrate

echo.
echo [4/4] Caching configuration...
php artisan config:cache

echo.
echo ================================================
echo Fix complete!
echo.
echo Please:
echo 1. Clear your browser cache
echo 2. Close all browser tabs
echo 3. Restart php artisan serve
echo 4. Try again
echo ================================================
pause
