# Fix Erreur 419 "Page Expired"

## Cause du problème

L'erreur 419 se produit quand :
- Le token CSRF est manquant dans le formulaire
- Le token CSRF a expiré (session expirée)
- La configuration de session est incorrecte
- Le cache n'est pas à jour

## Solutions

### Solution 1 : Exécuter le script de correction

```bash
fix-csrf.bat
```

### Solution 2 : Corrections manuelles

#### Étape 1 : Vérifier le .env

Assurez-vous que `APP_URL` correspond à l'URL que vous utilisez :

```env
APP_URL=http://localhost:8000
SESSION_DRIVER=file
SESSION_LIFETIME=120
```

#### Étape 2 : Nettoyer le cache

```bash
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear
```

#### Étape 3 : Vérifier les permissions

Le dossier `storage/framework/sessions` doit être accessible en écriture.

```bash
chmod -R 775 storage
chmod -R 775 bootstrap/cache
```

#### Étape 4 : Utiliser la session en base de données (recommandé)

```bash
php artisan session:table
php artisan migrate
```

Puis dans `.env` :
```env
SESSION_DRIVER=database
```

#### Étape 5 : Redémarrer le serveur

```bash
php artisan serve
```

### Solution 3 : Vérifier les formulaires

Tous les formulaires doivent contenir `@csrf` :

```blade
<form method="POST" action="{{ route('login') }}">
    @csrf
    <!-- Champs du formulaire -->
</form>
```

### Solution 4 : Augmenter le lifetime de session

Dans `.env` :
```env
SESSION_LIFETIME=720  # 12 heures
```

### Solution 5 : Vider le cache du navigateur

1. Ouvrir les outils de développement (F12)
2. Faire clic droit sur le bouton actualiser
3. Choisir "Vider le cache et actualiser"
4. Ou utiliser Ctrl+Shift+Delete

### Solution 6 : Désactiver CSRF pour les tests (NON RECOMMANDÉ EN PRODUCTION)

Dans `app/Http/Middleware/VerifyCsrfToken.php` :

```php
protected $except = [
    // 'admin/*',  // Seulement pour debug
];
```

⚠️ **NE JAMAIS FAIRE ÇA EN PRODUCTION !**

## Vérification

Après avoir appliqué une solution :

1. Fermer tous les onglets du navigateur
2. Redémarrer le serveur Laravel
3. Ouvrir un nouvel onglet
4. Tester à nouveau

## Ordre de débogage recommandé

1. ✅ Exécuter `fix-csrf.bat`
2. ✅ Vider le cache navigateur
3. ✅ Redémarrer le serveur
4. ✅ Tester
5. Si ça ne marche pas → Passer à la session database
6. Si ça ne marche toujours pas → Vérifier les permissions

## Prevention

Pour éviter ce problème à l'avenir :

1. Toujours inclure `@csrf` dans les formulaires
2. Utiliser `SESSION_DRIVER=database` en production
3. Augmenter `SESSION_LIFETIME` si nécessaire
4. Ne jamais copier le lien d'un formulaire
5. Toujours recharger la page avant de soumettre après une longue pause
