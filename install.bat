@echo off
echo ================================================
echo LPIM - Installation automatique
echo Lycee Prive International Monastir
echo ================================================
echo.

echo [1/10] Installation des dependances Composer...
call composer require laravel/breeze "~1.26"
call composer require barryvdh/laravel-dompdf "~2.0"

echo.
echo [2/10] Installation Laravel Breeze...
call php artisan breeze:install blade --no-interaction

echo.
echo [3/10] Installation NPM...
call npm install

echo.
echo [4/10] Build assets...
call npm run build

echo.
echo [5/10] Creation des dossiers controllers...
mkdir app\Http\Controllers\Admin 2>nul
mkdir app\Http\Controllers\Professeur 2>nul
mkdir app\Http\Controllers\Eleve 2>nul
mkdir app\Http\Controllers\ParentSpace 2>nul

echo.
echo [6/10] Generation des controllers Admin...
call php artisan make:controller Admin/DashboardController
call php artisan make:controller Admin/UserController --resource
call php artisan make:controller Admin/ClasseController --resource
call php artisan make:controller Admin/MatiereController --resource
call php artisan make:controller Admin/ProfesseurController --resource
call php artisan make:controller Admin/EleveController --resource
call php artisan make:controller Admin/ActualiteController --resource
call php artisan make:controller Admin/EvenementController --resource
call php artisan make:controller Admin/CoursController
call php artisan make:controller Admin/AbsenceController

echo.
echo [7/10] Generation des controllers Professeur...
call php artisan make:controller Professeur/DashboardController
call php artisan make:controller Professeur/CoursController --resource
call php artisan make:controller Professeur/NoteController --resource
call php artisan make:controller Professeur/AbsenceController --resource

echo.
echo [8/10] Generation des controllers Eleve...
call php artisan make:controller Eleve/DashboardController
call php artisan make:controller Eleve/NoteController
call php artisan make:controller Eleve/AbsenceController
call php artisan make:controller Eleve/CoursController
call php artisan make:controller Eleve/ActualiteController
call php artisan make:controller Eleve/EvenementController

echo.
echo [9/10] Generation des controllers Parent...
call php artisan make:controller ParentSpace/DashboardController
call php artisan make:controller ParentSpace/EleveController

echo.
echo [10/10] Creation des mails...
call php artisan make:mail NoteCreated --markdown=emails.note-created
call php artisan make:mail AbsenceCreated --markdown=emails.absence-created
call php artisan make:mail ActualitePublished --markdown=emails.actualite-published

echo.
echo [11/10] Creation des dossiers views...
mkdir resources\views\admin 2>nul
mkdir resources\views\admin\users 2>nul
mkdir resources\views\admin\classes 2>nul
mkdir resources\views\admin\matieres 2>nul
mkdir resources\views\admin\professeurs 2>nul
mkdir resources\views\admin\eleves 2>nul
mkdir resources\views\admin\actualites 2>nul
mkdir resources\views\admin\evenements 2>nul
mkdir resources\views\admin\cours 2>nul
mkdir resources\views\admin\absences 2>nul
mkdir resources\views\professeur 2>nul
mkdir resources\views\professeur\cours 2>nul
mkdir resources\views\professeur\notes 2>nul
mkdir resources\views\professeur\absences 2>nul
mkdir resources\views\eleve 2>nul
mkdir resources\views\eleve\notes 2>nul
mkdir resources\views\eleve\absences 2>nul
mkdir resources\views\eleve\cours 2>nul
mkdir resources\views\eleve\actualites 2>nul
mkdir resources\views\eleve\evenements 2>nul
mkdir resources\views\parent 2>nul
mkdir resources\views\parent\eleves 2>nul
mkdir resources\views\emails 2>nul
mkdir resources\views\pdf 2>nul

echo.
echo [12/10] Migration base de donnees...
call php artisan migrate:fresh --seed --force

echo.
echo [13/10] Creation lien symbolique storage...
call php artisan storage:link

echo.
echo [14/10] Nettoyage cache...
call php artisan config:clear
call php artisan cache:clear
call php artisan view:clear
call php artisan route:clear

echo.
echo ================================================
echo Installation terminee avec succes!
echo ================================================
echo.
echo Comptes de demonstration:
echo.
echo Admin:
echo   Email: admin@lpim.tn
echo   Password: password
echo.
echo Professeur:
echo   Email: prof1@lpim.tn
echo   Password: password
echo.
echo Eleve:
echo   Email: eleve1@lpim.tn
echo   Password: password
echo.
echo Parent:
echo   Email: parent1@lpim.tn
echo   Password: password
echo.
echo ================================================
echo Pour demarrer le serveur:
echo   php artisan serve
echo.
echo Puis acceder a: http://localhost:8000
echo ================================================
pause
