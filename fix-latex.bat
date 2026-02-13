@echo off
echo Correction du fichier LaTeX...

powershell -Command "$content = Get-Content 'CAHIER-DES-CHARGES-LPIM.tex' -Raw -Encoding UTF8; $content = $content -replace '% CHAPITRE', '% SECTION'; $content = $content -replace '\\chapter\{', '\section{'; $content | Set-Content 'CAHIER-DES-CHARGES-LPIM.tex' -Encoding UTF8"

echo Fichier corrigé!
pause
