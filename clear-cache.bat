@echo off
echo ================================================
echo LPIM - Nettoyage des caches Laravel
echo ================================================
echo.

cd C:\xampp\htdocs\LPIM

echo [1/5] Nettoyage route cache...
php artisan route:clear

echo.
echo [2/5] Nettoyage config cache...
php artisan config:clear

echo.
echo [3/5] Nettoyage application cache...
php artisan cache:clear

echo.
echo [4/5] Nettoyage view cache...
php artisan view:clear

echo.
echo [5/5] Verification des routes...
php artisan route:list --name=admin

echo.
echo ================================================
echo Caches nettoyes avec succes!
echo ================================================
echo.
echo Vous pouvez maintenant acceder a:
echo http://localhost:8000/admin/dashboard
echo.
echo Login: admin@lpim.tn
echo Password: password
echo ================================================
pause
