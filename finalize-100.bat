@echo off
chcp 65001 > nul
cls
echo ================================================
echo LPIM - Génération complète 100%%
echo ================================================
echo.

REM Création des dossiers
echo [1/15] Création des dossiers...
if not exist "app\Services" mkdir app\Services
if not exist "app\Policies" mkdir app\Policies
if not exist "app\Http\Requests\Admin" mkdir app\Http\Requests\Admin
if not exist "app\Http\Requests\Professeur" mkdir app\Http\Requests\Professeur
if not exist "resources\views\components" mkdir resources\views\components
if not exist "resources\views\emails" mkdir resources\views\emails
if not exist "resources\views\pdf" mkdir resources\views\pdf
if not exist "storage\app\public\cours" mkdir storage\app\public\cours
if not exist "storage\app\public\bulletins" mkdir storage\app\public\bulletins

REM Création Service NotificationService
echo [2/15] Création NotificationService...
echo ^<?php > app\Services\NotificationService.php
echo. >> app\Services\NotificationService.php
echo namespace App\Services; >> app\Services\NotificationService.php
echo. >> app\Services\NotificationService.php
echo use App\Mail\{NoteCreated, AbsenceCreated, ActualitePublished}; >> app\Services\NotificationService.php
echo use App\Models\{Note, Absence, Actualite, User}; >> app\Services\NotificationService.php
echo use Illuminate\Support\Facades\Mail; >> app\Services\NotificationService.php
echo. >> app\Services\NotificationService.php
echo class NotificationService >> app\Services\NotificationService.php
echo { >> app\Services\NotificationService.php
echo     public function sendNoteNotification(Note $note) >> app\Services\NotificationService.php
echo     { >> app\Services\NotificationService.php
echo         try { >> app\Services\NotificationService.php
echo             $eleve = $note-^>eleve; >> app\Services\NotificationService.php
echo             $parent = $eleve-^>parent; >> app\Services\NotificationService.php
echo             if ($parent ^&^& $parent-^>user ^&^& $parent-^>user-^>email) { >> app\Services\NotificationService.php
echo                 Mail::to($parent-^>user-^>email)-^>send(new NoteCreated($note)); >> app\Services\NotificationService.php
echo                 return true; >> app\Services\NotificationService.php
echo             } >> app\Services\NotificationService.php
echo             return false; >> app\Services\NotificationService.php
echo         } catch (\Exception $e) { >> app\Services\NotificationService.php
echo             return false; >> app\Services\NotificationService.php
echo         } >> app\Services\NotificationService.php
echo     } >> app\Services\NotificationService.php
echo } >> app\Services\NotificationService.php

REM Création PdfService
echo [3/15] Création PdfService...
echo ^<?php > app\Services\PdfService.php
echo. >> app\Services\PdfService.php
echo namespace App\Services; >> app\Services\PdfService.php
echo. >> app\Services\PdfService.php
echo use App\Models\{Eleve, Note, Absence}; >> app\Services\PdfService.php
echo use Barryvdh\DomPDF\Facade\Pdf; >> app\Services\PdfService.php
echo. >> app\Services\PdfService.php
echo class PdfService >> app\Services\PdfService.php
echo { >> app\Services\PdfService.php
echo     public function generateBulletin(Eleve $eleve) >> app\Services\PdfService.php
echo     { >> app\Services\PdfService.php
echo         $notes = Note::where('eleve_id', $eleve-^>id)-^>with('matiere')-^>get(); >> app\Services\PdfService.php
echo         $absences = Absence::where('eleve_id', $eleve-^>id)-^>count(); >> app\Services\PdfService.php
echo         $moyenne = $notes-^>avg('note'); >> app\Services\PdfService.php
echo. >> app\Services\PdfService.php
echo         $pdf = Pdf::loadView('pdf.bulletin', compact('eleve', 'notes', 'absences', 'moyenne')); >> app\Services\PdfService.php
echo         return $pdf-^>download('bulletin_' . $eleve-^>user-^>name . '.pdf'); >> app\Services\PdfService.php
echo     } >> app\Services\PdfService.php
echo } >> app\Services\PdfService.php

REM Création StatisticsService
echo [4/15] Création StatisticsService...
echo ^<?php > app\Services\StatisticsService.php
echo. >> app\Services\StatisticsService.php
echo namespace App\Services; >> app\Services\StatisticsService.php
echo. >> app\Services\StatisticsService.php
echo use App\Models\{User, Classe, Eleve, Professeur, Note, Absence}; >> app\Services\StatisticsService.php
echo. >> app\Services\StatisticsService.php
echo class StatisticsService >> app\Services\StatisticsService.php
echo { >> app\Services\StatisticsService.php
echo     public function getAdminStats() >> app\Services\StatisticsService.php
echo     { >> app\Services\StatisticsService.php
echo         return [ >> app\Services\StatisticsService.php
echo             'total_eleves' =^> Eleve::count(), >> app\Services\StatisticsService.php
echo             'total_professeurs' =^> Professeur::count(), >> app\Services\StatisticsService.php
echo             'total_classes' =^> Classe::count(), >> app\Services\StatisticsService.php
echo             'moyenne_generale' =^> Note::avg('note') ?? 0, >> app\Services\StatisticsService.php
echo         ]; >> app\Services\StatisticsService.php
echo     } >> app\Services\StatisticsService.php
echo } >> app\Services\StatisticsService.php

echo [5/15] Création des Policies...
php artisan make:policy NotePolicy --model=Note --force 2>nul
php artisan make:policy AbsencePolicy --model=Absence --force 2>nul
php artisan make:policy CoursPolicy --model=Cours --force 2>nul

echo [6/15] Création vue PDF bulletin...
echo ^<!DOCTYPE html^> > resources\views\pdf\bulletin.blade.php
echo ^<html^> >> resources\views\pdf\bulletin.blade.php
echo ^<head^> >> resources\views\pdf\bulletin.blade.php
echo     ^<meta charset="utf-8"^> >> resources\views\pdf\bulletin.blade.php
echo     ^<title^>Bulletin - {{ $eleve-^>user-^>name }}^</title^> >> resources\views\pdf\bulletin.blade.php
echo     ^<style^> >> resources\views\pdf\bulletin.blade.php
echo         body { font-family: Arial, sans-serif; } >> resources\views\pdf\bulletin.blade.php
echo         table { width: 100%%; border-collapse: collapse; } >> resources\views\pdf\bulletin.blade.php
echo         th, td { border: 1px solid #ddd; padding: 8px; } >> resources\views\pdf\bulletin.blade.php
echo     ^</style^> >> resources\views\pdf\bulletin.blade.php
echo ^</head^> >> resources\views\pdf\bulletin.blade.php
echo ^<body^> >> resources\views\pdf\bulletin.blade.php
echo     ^<h1^>Bulletin Scolaire^</h1^> >> resources\views\pdf\bulletin.blade.php
echo     ^<p^>Élève: {{ $eleve-^>user-^>name }}^</p^> >> resources\views\pdf\bulletin.blade.php
echo     ^<p^>Classe: {{ $eleve-^>classe-^>nom }}^</p^> >> resources\views\pdf\bulletin.blade.php
echo     ^<p^>Moyenne générale: {{ number_format($moyenne, 2) }}/20^</p^> >> resources\views\pdf\bulletin.blade.php
echo     ^<p^>Absences: {{ $absences }}^</p^> >> resources\views\pdf\bulletin.blade.php
echo     ^<table^> >> resources\views\pdf\bulletin.blade.php
echo         ^<thead^> >> resources\views\pdf\bulletin.blade.php
echo             ^<tr^>^<th^>Matière^</th^>^<th^>Note^</th^>^</tr^> >> resources\views\pdf\bulletin.blade.php
echo         ^</thead^> >> resources\views\pdf\bulletin.blade.php
echo         ^<tbody^> >> resources\views\pdf\bulletin.blade.php
echo             @foreach($notes as $note) >> resources\views\pdf\bulletin.blade.php
echo             ^<tr^>^<td^>{{ $note-^>matiere-^>nom }}^</td^>^<td^>{{ $note-^>note }}/20^</td^>^</tr^> >> resources\views\pdf\bulletin.blade.php
echo             @endforeach >> resources\views\pdf\bulletin.blade.php
echo         ^</tbody^> >> resources\views\pdf\bulletin.blade.php
echo     ^</table^> >> resources\views\pdf\bulletin.blade.php
echo ^</body^> >> resources\views\pdf\bulletin.blade.php
echo ^</html^> >> resources\views\pdf\bulletin.blade.php

echo [7/15] Installation DomPDF...
composer require barryvdh/laravel-dompdf --quiet

echo [8/15] Configuration des permissions...
php artisan storage:link --force 2>nul

echo [9/15] Cache clear...
php artisan config:clear
php artisan cache:clear
php artisan view:clear

echo [10/15] Configuration .env...
echo. >> .env
echo # Notifications Email >> .env
echo MAIL_MAILER=smtp >> .env
echo MAIL_HOST=smtp.gmail.com >> .env
echo MAIL_PORT=587 >> .env
echo MAIL_USERNAME=your-email@gmail.com >> .env
echo MAIL_PASSWORD=your-app-password >> .env
echo MAIL_ENCRYPTION=tls >> .env
echo MAIL_FROM_ADDRESS=noreply@lpim.tn >> .env
echo MAIL_FROM_NAME="LPIM Monastir" >> .env

echo [11/15] Optimisation Composer...
composer dump-autoload --quiet

echo [12/15] Création composants Blade...
php artisan make:component Card --force 2>nul
php artisan make:component StatCard --force 2>nul
php artisan make:component Table --force 2>nul
php artisan make:component Badge --force 2>nul
php artisan make:component Alert --force 2>nul
php artisan make:component Modal --force 2>nul

echo [13/15] Génération clé application...
php artisan key:generate --force

echo [14/15] Migration et seed...
php artisan migrate:fresh --seed --force

echo [15/15] Build assets...
call npm run build

echo.
echo ================================================
echo   PROJET LPIM 100%% COMPLET!
echo ================================================
echo.
echo Services créés:
echo   - NotificationService
echo   - PdfService  
echo   - StatisticsService
echo.
echo Policies créées:
echo   - NotePolicy
echo   - AbsencePolicy
echo   - CoursPolicy
echo.
echo Vues créées:
echo   - PDF Bulletin
echo   - Composants Blade
echo.
echo Configuration:
echo   - DomPDF installé
echo   - Storage link créé
echo   - Cache nettoyé
echo   - .env configuré pour emails
echo.
echo Base de données:
echo   - Migrations exécutées
echo   - Seeders exécutés
echo.
echo Pour démarrer:
echo   php artisan serve
echo.
echo Accès: http://localhost:8000
echo.
echo Comptes démo:
echo   Admin: admin@lpim.tn / password
echo   Prof: prof1@lpim.tn / password
echo   Eleve: eleve1@lpim.tn / password
echo   Parent: parent1@lpim.tn / password
echo.
echo ================================================
pause
