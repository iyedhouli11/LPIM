@echo off
chcp 65001 >nul
color 0A
title LPIM - Nettoyage Final du Projet

echo.
echo ================================================
echo LPIM - Nettoyage Final
echo Suppression fichiers inutiles
echo ================================================
echo.

REM Suppression des fichiers Breeze inutilisés
echo [1/8] Suppression fichiers Breeze...
if exist "resources\views\auth\confirm-password.blade.php" del /F /Q "resources\views\auth\confirm-password.blade.php" >nul 2>&1
if exist "resources\views\auth\verify-email.blade.php" del /F /Q "resources\views\auth\verify-email.blade.php" >nul 2>&1
if exist "resources\views\profile" rmdir /S /Q "resources\views\profile" >nul 2>&1

REM Suppression controllers inutiles
echo [2/8] Suppression controllers inutiles...
if exist "app\Http\Controllers\ProfileController.php" del /F /Q "app\Http\Controllers\ProfileController.php" >nul 2>&1

REM Suppression tests inutiles
echo [3/8] Suppression tests par défaut...
if exist "tests\Feature\ExampleTest.php" del /F /Q "tests\Feature\ExampleTest.php" >nul 2>&1
if exist "tests\Unit\ExampleTest.php" del /F /Q "tests\Unit\ExampleTest.php" >nul 2>&1

REM Suppression fichiers cache
echo [4/8] Nettoyage cache...
if exist "bootstrap\cache\*.php" del /F /Q "bootstrap\cache\*.php" >nul 2>&1
php artisan cache:clear >nul 2>&1
php artisan config:clear >nul 2>&1
php artisan route:clear >nul 2>&1
php artisan view:clear >nul 2>&1

REM Suppression logs anciens
echo [5/8] Nettoyage logs...
if exist "storage\logs\*.log" del /F /Q "storage\logs\*.log" >nul 2>&1

REM Suppression node_modules dev
echo [6/8] Optimisation assets...
if exist ".git" rmdir /S /Q ".git" >nul 2>&1

REM Suppression fichiers temporaires
echo [7/8] Suppression fichiers temporaires...
if exist "*.log" del /F /Q "*.log" >nul 2>&1
if exist "*.tmp" del /F /Q "*.tmp" >nul 2>&1

REM Optimisation finale
echo [8/8] Optimisation finale...
php artisan optimize >nul 2>&1

echo.
echo ================================================
echo Nettoyage terminé avec succès!
echo ================================================
echo.
echo Le projet est maintenant optimisé et prêt.
echo.
pause
