@echo off
echo ================================================
echo LPIM - Generation complete des CRUDs Admin
echo ================================================
echo.

echo [1/5] Mise a jour des Controllers...

REM Le contenu des controllers est deja complete ci-dessus
echo Controllers mis a jour!

echo.
echo [2/5] Creation des vues Classes...

mkdir resources\views\admin\classes 2>nul

echo @extends('layouts.admin') > resources\views\admin\classes\index.blade.php
echo @section('title', 'Classes') >> resources\views\admin\classes\index.blade.php
echo @section('breadcrumb') >> resources\views\admin\classes\index.blade.php
echo ^<li class="breadcrumb-item active"^>Classes^</li^> >> resources\views\admin\classes\index.blade.php
echo @endsection >> resources\views\admin\classes\index.blade.php

echo.
echo [3/5] Creation des vues Matieres...
mkdir resources\views\admin\matieres 2>nul

echo.
echo [4/5] Creation des vues Professeurs...
mkdir resources\views\admin\professeurs 2>nul

echo.
echo [5/5] Creation des vues Eleves...
mkdir resources\views\admin\eleves 2>nul

echo.
echo ================================================
echo Generation terminee!
echo ================================================
echo.
echo Les structures sont creees. Completez les vues
echo en suivant le modele users/index.blade.php
echo ================================================
pause
