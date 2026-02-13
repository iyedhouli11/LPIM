@echo off
echo ================================================
echo LPIM - Nettoyage des fichiers inutiles
echo ================================================
echo.

echo [1/3] Suppression des fichiers markdown de documentation...
del /F /Q "ADMIN_MODULE_COMPLETE.md" 2>nul
del /F /Q "COMMANDES_INSTALLATION.md" 2>nul
del /F /Q "DEMARRAGE_RAPIDE.md" 2>nul
del /F /Q "GUIDE_CREATION.md" 2>nul
del /F /Q "GUIDE_FINAL.md" 2>nul
del /F /Q "MODULE_ELEVE_COMPLET.md" 2>nul
del /F /Q "MODULE_PROFESSEUR_COMPLET.md" 2>nul
del /F /Q "README_INSTALLATION.md" 2>nul
del /F /Q "README_PROJET.md" 2>nul
del /F /Q "SOLUTION_404.md" 2>nul
del /F /Q "STATUT_FINAL_PROJET.md" 2>nul
echo Fichiers markdown supprimes

echo.
echo [2/3] Suppression des scripts batch inutiles...
del /F /Q "clear-cache.bat" 2>nul
del /F /Q "generate_cruds.bat" 2>nul
echo Scripts batch supprimes

echo.
echo [3/3] Suppression du dossier LPIM en double...
rmdir /S /Q "LPIM" 2>nul
echo Dossier LPIM supprime

echo.
echo ================================================
echo Nettoyage termine avec succes!
echo ================================================
echo.
echo Fichiers conserves:
echo - README.md (documentation principale)
echo - install.bat (installation)
echo - cleanup.bat (ce script)
echo - database_lpim.sql (structure BDD)
echo.
pause
