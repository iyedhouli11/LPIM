@echo off
chcp 65001 >nul
color 0A

echo ================================================
echo LPIM - Nettoyage du Projet
echo Suppression des fichiers non nécessaires
echo ================================================
echo.

echo [1/10] Suppression de l'ancien rapport LaTeX...
if exist "RAPPORT-COMPLET-LPIM.tex" (
    del /F /Q "RAPPORT-COMPLET-LPIM.tex"
    echo ✓ RAPPORT-COMPLET-LPIM.tex supprimé
) else (
    echo ℹ Fichier déjà absent
)

echo.
echo [2/10] Suppression des fichiers README inutiles...
if exist "README-COMPLETE.md" del /F /Q "README-COMPLETE.md"
if exist "README-LPIM.md" del /F /Q "README-LPIM.md"
if exist "MODULE_PARENT_README.md" del /F /Q "MODULE_PARENT_README.md"
if exist "RESUME-PROJET-100.md" del /F /Q "RESUME-PROJET-100.md"
if exist "INDEX-DOCUMENTATION.md" del /F /Q "INDEX-DOCUMENTATION.md"
if exist "GUIDE-FINALISATION-100.md" del /F /Q "GUIDE-FINALISATION-100.md"
if exist "GUIDE-VISUEL-LOGO.md" del /F /Q "GUIDE-VISUEL-LOGO.md"
if exist "LOGO-INTEGRATION.md" del /F /Q "LOGO-INTEGRATION.md"
if exist "RECAP-LOGO-INTEGRATION.md" del /F /Q "RECAP-LOGO-INTEGRATION.md"
if exist "SUCCESS-LOGO-INTEGRATION.md" del /F /Q "SUCCESS-LOGO-INTEGRATION.md"
if exist "FIX-419-ERROR.md" del /F /Q "FIX-419-ERROR.md"
echo ✓ Fichiers README inutiles supprimés

echo.
echo [3/10] Suppression des fichiers de tests inutiles...
if exist "TESTS-COMPLETS.md" del /F /Q "TESTS-COMPLETS.md"
if exist "TESTS-LOGO-INTEGRATION.md" del /F /Q "TESTS-LOGO-INTEGRATION.md"
echo ✓ Fichiers de tests inutiles supprimés

echo.
echo [4/10] Suppression des anciens scripts batch...
if exist "fix-csrf.bat" del /F /Q "fix-csrf.bat"
if exist "complete-project.bat" del /F /Q "complete-project.bat"
if exist "finalize-100.bat" del /F /Q "finalize-100.bat"
if exist "finalize-and-start.bat" del /F /Q "finalize-and-start.bat"
echo ✓ Anciens scripts batch supprimés

echo.
echo [5/10] Suppression du fichier generate-all-files.php...
if exist "generate-all-files.php" (
    del /F /Q "generate-all-files.php"
    echo ✓ generate-all-files.php supprimé
) else (
    echo ℹ Fichier déjà absent
)

echo.
echo [6/10] Nettoyage du cache Laravel...
php artisan cache:clear >nul 2>&1
php artisan config:clear >nul 2>&1
php artisan view:clear >nul 2>&1
php artisan route:clear >nul 2>&1
echo ✓ Cache Laravel nettoyé

echo.
echo [7/10] Suppression des fichiers temporaires...
if exist "*.log" del /F /Q "*.log" 2>nul
if exist "*.tmp" del /F /Q "*.tmp" 2>nul
if exist ".DS_Store" del /F /Q ".DS_Store" 2>nul
echo ✓ Fichiers temporaires supprimés

echo.
echo [8/10] Nettoyage du dossier storage/logs...
if exist "storage\logs\laravel.log" (
    echo. > "storage\logs\laravel.log"
    echo ✓ Logs vidés
) else (
    echo ℹ Pas de logs à nettoyer
)

echo.
echo [9/10] Suppression des fichiers node_modules inutiles (optionnel)...
echo ℹ Les node_modules sont conservés pour ne pas casser le projet
echo ℹ Pour les supprimer : rmdir /S /Q node_modules puis npm install

echo.
echo [10/10] Suppression des controllers vides générés automatiquement...
if exist "app\Http\Controllers\Controller.php.bak" del /F /Q "app\Http\Controllers\Controller.php.bak"
echo ✓ Fichiers backup supprimés

echo.
echo ================================================
echo Nettoyage terminé avec succès!
echo ================================================
echo.
echo Fichiers conservés importants:
echo   ✓ README.md (principal)
echo   ✓ RAPPORT-LPIM-FINAL.tex (rapport LaTeX final)
echo   ✓ install.bat (installation automatique)
echo   ✓ cleanup.bat (ce script)
echo   ✓ database_lpim.sql (dump SQL)
echo   ✓ Tous les fichiers source (app, resources, routes, etc.)
echo.
echo Fichiers supprimés:
echo   ✗ Anciens rapports et documentations obsolètes
echo   ✗ Scripts batch temporaires
echo   ✗ Fichiers de tests obsolètes
echo   ✗ Logs et fichiers temporaires
echo.
echo ================================================
echo Le projet est maintenant propre et optimisé!
echo ================================================
pause
