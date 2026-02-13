@echo off
chcp 65001 >nul
echo ================================================
echo Nettoyage des fichiers de documentation inutiles
echo ================================================
echo.

REM Supprimer les fichiers .md inutiles
del /F /Q "FIX-419-ERROR.md" 2>nul
del /F /Q "GUIDE-FINALISATION-100.md" 2>nul
del /F /Q "GUIDE-VISUEL-LOGO.md" 2>nul
del /F /Q "INDEX-DOCUMENTATION.md" 2>nul
del /F /Q "LIVRABLES-CLIENT.md" 2>nul
del /F /Q "LOGO-INTEGRATION.md" 2>nul
del /F /Q "MODULE_PARENT_README.md" 2>nul
del /F /Q "RAPPORT-COMPLET-LPIM.tex" 2>nul
del /F /Q "RAPPORT-LPIM-FINAL.tex" 2>nul
del /F /Q "README-COMPLETE.md" 2>nul
del /F /Q "README-LPIM.md" 2>nul
del /F /Q "RECAP-LOGO-INTEGRATION.md" 2>nul
del /F /Q "RESUME-FINAL.md" 2>nul
del /F /Q "RESUME-PROJET-100.md" 2>nul
del /F /Q "SUCCESS-LOGO-INTEGRATION.md" 2>nul
del /F /Q "TESTS-COMPLETS.md" 2>nul
del /F /Q "TESTS-LOGO-INTEGRATION.md" 2>nul

REM Supprimer les fichiers bat inutiles
del /F /Q "cleanup.bat" 2>nul
del /F /Q "complete-project.bat" 2>nul
del /F /Q "finalize-100.bat" 2>nul
del /F /Q "finalize-and-start.bat" 2>nul
del /F /Q "fix-csrf.bat" 2>nul

REM Supprimer le script PHP inutile
del /F /Q "generate-all-files.php" 2>nul

echo.
echo ✓ Fichiers de documentation inutiles supprimés
echo.
echo Fichiers conservés:
echo   - README.md (documentation principale)
echo   - CAHIER-DES-CHARGES-LPIM.tex (cahier des charges client)
echo   - install.bat (script d'installation)
echo   - cleanup-project.bat (nettoyage projet)
echo.
echo ================================================
echo Nettoyage terminé avec succès!
echo ================================================
pause
