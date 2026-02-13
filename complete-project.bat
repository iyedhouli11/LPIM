@echo off
chcp 65001 > nul
cls
echo ================================================
echo LPIM - Complétion 100%% du projet
echo ================================================
echo.

echo [1] Création des dossiers...
mkdir app\Http\Requests\Admin 2>nul
mkdir app\Http\Requests\Professeur 2>nul
mkdir app\Policies 2>nul
mkdir app\Services 2>nul
mkdir resources\views\components 2>nul
mkdir resources\views\emails 2>nul
mkdir resources\views\pdf 2>nul

echo [2] Génération des Form Requests...
php artisan make:request Admin/StoreUserRequest --force
php artisan make:request Admin/UpdateUserRequest --force
php artisan make:request Admin/StoreClasseRequest --force
php artisan make:request Admin/StoreMatiereRequest --force
php artisan make:request Admin/StoreProfesseurRequest --force
php artisan make:request Admin/StoreEleveRequest --force
php artisan make:request Admin/StoreActualiteRequest --force
php artisan make:request Admin/StoreEvenementRequest --force
php artisan make:request Professeur/StoreNoteRequest --force
php artisan make:request Professeur/StoreAbsenceRequest --force
php artisan make:request Professeur/StoreCoursRequest --force

echo [3] Génération des Policies...
php artisan make:policy UserPolicy --model=User --force
php artisan make:policy ClassePolicy --model=Classe --force
php artisan make:policy MatierePolicy --model=Matiere --force
php artisan make:policy NotePolicy --model=Note --force
php artisan make:policy AbsencePolicy --model=Absence --force
php artisan make:policy CoursPolicy --model=Cours --force
php artisan make:policy ActualitePolicy --model=Actualite --force
php artisan make:policy EvenementPolicy --model=Evenement --force

echo [4] Génération des Services...
php artisan make:class Services/NotificationService
php artisan make:class Services/PdfService
php artisan make:class Services/StatisticsService

echo [5] Génération des composants Blade...
php artisan make:component Card
php artisan make:component StatCard
php artisan make:component Table
php artisan make:component Badge
php artisan make:component Alert
php artisan make:component Modal

echo.
echo ================================================
echo Complétion terminée!
echo ================================================
pause
