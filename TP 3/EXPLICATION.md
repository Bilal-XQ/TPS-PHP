# Guide complet du TP N°3 — Routage, contrôleurs et vues Blade avec Laravel (Application TaskManager)

Ce document explique **pas à pas**, comme si tu partais de zéro en PHP et en Laravel, **chaque étape du TP N°3** (`TP3.pdf`) jusqu'à la version finale qui fonctionne dans le dossier `TP 3/TaskManagerLaravel`.

---

## Mini-lexique PHP / Laravel pour grands débutants

Avant de commencer, voici les symboles que tu vas croiser tout le temps :

- `<?php` : indique à PHP que le code PHP commence ici.
- `$nom` : une **variable** en PHP commence toujours par `$` (ex. `$tasks`, `$id`).
- `'texte'` ou `"texte"` : une **chaîne de caractères** (du texte).
- `[ ... ]` : un **tableau** (une liste d'éléments).
  - Tableau simple : `['a', 'b', 'c']`.
  - Tableau associatif (clé => valeur) : `['title' => 'Réviser', 'priority' => 'Élevée']`.
- `.` (point) : en PHP, le point colle deux textes ensemble (ex. `'Tâche n° ' . $id`).
- `->` (flèche) : appelle une méthode ou lit une propriété sur un **objet** (ex. `$this->getTasks()`, `->name('home')`).
- `::` (double deux-points) : appelle quelque chose directement sur une **classe** (ex. `Route::get(...)`, `TaskController::class`).
- `===` : compare deux valeurs **strictement** (même valeur ET même type, par ex. `1 === 1`).
- `??` : « si la valeur à gauche est `null`, utilise celle à droite » (ex. `$task['due_date'] ?? 'Non définie'`).
- `;` : presque chaque instruction PHP se termine par un point-virgule `;`.

---

## Étape préparatoire : vérifier et préparer le projet

### Ce que fait l'étudiant
1. Ouvrir un terminal à la racine du projet (`TP 3/TaskManagerLaravel`, là où se trouve le fichier `artisan`).
2. Vérifier les versions installées :
   ```powershell
   php -v
   composer --version
   php artisan --version
   ```
   - `php -v` doit afficher PHP 8.3+ (ici PHP 8.5.12).
   - `php artisan --version` doit afficher Laravel 13.x (ici Laravel 13.41.0).
3. Ouvrir le fichier `.env` à la racine du projet et vérifier la ligne :
   ```env
   SESSION_DRIVER=file
   ```
   **Pourquoi ?** Par défaut dans Laravel, les sessions (petits fichiers pour retenir des infos entre deux pages) essaient d'utiliser une base de données. Comme ce TP n'utilise **aucune base de données**, on demande à Laravel de stocker les sessions dans de simples fichiers.
4. Vider le cache de configuration et lancer le serveur de développement :
   ```powershell
   php artisan config:clear
   php artisan serve
   ```
5. Ouvrir `http://127.0.0.1:8000` dans le navigateur : la page d'accueil de Laravel s'affiche.

---

## Partie I — Prise en main du routage Laravel

### Étape 1 : Découvrir le fichier des routes

#### Ce que fait l'étudiant
1. Ouvrir `routes/web.php` et observer la route par défaut :
   ```php
   <?php

   use Illuminate\Support\Facades\Route;

   Route::get('/', function () {
       return view('welcome');
   });
   ```
2. Ouvrir `bootstrap/app.php` et repérer dans `withRouting(...)` la ligne `web: __DIR__.'/../routes/web.php'` : c'est elle qui dit à Laravel de charger `routes/web.php` au démarrage.
3. Ouvrir `resources/views` et repérer `welcome.blade.php`.

#### Réponses aux 4 questions de l'étape 1
- **(a) Quelle méthode HTTP est utilisée ?** `GET` (via `Route::get(...)`), qui sert à demander et afficher une page web.
- **(b) Quelle URL est déclarée ?** `'/'`, c'est-à-dire la racine du site (`http://127.0.0.1:8000/`).
- **(c) Que retourne l'action ?** `view('welcome')`, c'est-à-dire le contenu HTML de la vue `resources/views/welcome.blade.php`.
- **(d) Quel fichier est affiché dans le navigateur à l'adresse `http://127.0.0.1:8000` ?** Le fichier `resources/views/welcome.blade.php`.

---

### Étape 2 : Déclarer les premières routes

#### Ce que fait l'étudiant
On remplace le contenu de `routes/web.php` par quatre routes qui retournent simplement du texte (pour tester le routage avant d'ajouter contrôleurs et vues) :
```php
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return "Bienvenue sur TaskManager";
});

Route::get('/about', function () {
    return "Page de présentation de TaskManager";
});

Route::get('/tasks', function () {
    return "Liste des tâches";
});

Route::get('/tasks/{id}', function () {
    return "Détails d'une tâche";
});
```

#### Explication débutant
- `function () { ... }` s'appelle une **closure** (fonction anonyme, sans nom). Laravel l'exécute quand un visiteur ouvre l'URL correspondante.
- `{id}` entre accolades est un **segment variable** : que tu tapes `/tasks/1` ou `/tasks/5`, Laravel reconnaît cette route.
- Si tu tapes une URL qui n'existe pas (ex. `/contact`), Laravel répond automatiquement **404 Not Found**.

---

### Étape 3 : Utiliser les paramètres des routes

#### Ce que fait l'étudiant
On modifie la route `/tasks/{id}` pour récupérer la valeur de `{id}` et n'accepter que des chiffres :
```php
Route::get('/tasks/{id}', function ($id) {
    return "Détails de la tâche n° " . $id;
})->whereNumber('id');
```

#### Explication débutant
- `$id` dans `function ($id)` doit avoir **exactement le même nom** que `{id}` dans l'URL. Laravel y met automatiquement ce qui se trouve dans l'URL (ex. `"1"` pour `/tasks/1`).
- `.` colle le texte `"Détails de la tâche n° "` et `$id`.
- `->whereNumber('id')` oblige `id` à être composé uniquement de chiffres.
  - `/tasks/42` affiche `Détails de la tâche n° 42`.
  - `/tasks/abc` renvoie **404 Not Found**.
- **Expérience du TP** : si on enlève temporairement `->whereNumber('id')`, `/tasks/abc` affiche `Détails de la tâche n° abc`. On remet ensuite `->whereNumber('id')` pour sécuriser la route.

---

### Étape 4 : Nommer les routes

#### Ce que fait l'étudiant
1. On ajoute `->name('...')` à chaque route dans `routes/web.php` :
   - `home` pour `/`
   - `about` pour `/about`
   - `tasks.index` pour `/tasks`
   - `tasks.show` pour `/tasks/{id}`
2. On ajoute temporairement la route `/test-routes` :
   ```php
   Route::get('/test-routes', function () {
       return route('home') . '<br>'
           . route('about') . '<br>'
           . route('tasks.index') . '<br>'
           . route('tasks.show', ['id' => 2]);
   });
   ```
3. On ouvre `/test-routes` dans le navigateur : cela affiche les 4 URL complètes (`http://127.0.0.1:8000`, `.../about`, `.../tasks`, `.../tasks/2`).
4. On **supprime** ensuite `/test-routes`.

#### Explication débutant
- Au lieu d'écrire `/tasks/2` en dur dans nos pages HTML, on écrit `route('tasks.show', ['id' => 2])`. Si un jour on change l'URL `/tasks/{id}` en `/taches/{id}` dans `routes/web.php`, tous les liens du site continuent de marcher automatiquement !

---

### Étape 5 : Vérifier les routes avec Artisan

#### Ce que fait l'étudiant
Dans un second terminal, on lance :
```powershell
php artisan route:list
php artisan route:list --name=tasks
php artisan route:list --except-vendor
```
On vérifie que les 4 routes (`home`, `about`, `tasks.index`, `tasks.show`) apparaissent avec la méthode `GET|HEAD` et l'action `Closure`.

---

## Partie II — Création et utilisation des contrôleurs

### Étape 6 : Pourquoi utiliser un contrôleur ?

#### Explication débutant (Architecture MVC)
- **Modèle (M)** : les données (dans ce TP, un simple tableau PHP ; dans un futur TP, une base de données).
- **Vue (V)** : les fichiers Blade qui fabriquent le HTML affiché au visiteur.
- **Contrôleur (C)** : le chef d'orchestre (`TaskController`) qui reçoit la demande, prépare les données et choisit quelle vue afficher.
- **Route** : le panneau d'aiguillage (`routes/web.php`) qui envoie chaque URL vers le bon contrôleur.

Trajet d'une requête :
`Navigateur (GET /tasks)` → `Route (web.php)` → `Contrôleur (TaskController)` → `Vue (index.blade.php)` → `Réponse HTML`

#### Réponses aux 3 questions de l'étape 6
1. **Citez deux inconvénients d'écrire toute la logique dans `routes/web.php` :**
   - Le fichier devient vite très long, encombré et illisible.
   - On mélange le routage (quelles URLs existent) avec le traitement des données, ce qui rend la maintenance difficile.
2. **Parmi la route, le contrôleur et la vue, lequel décide de la vue à afficher ? Lequel produit le HTML ?**
   - Le **contrôleur** décide quelle vue afficher (avec `return view(...)`).
   - La **vue** produit le HTML envoyé au navigateur.
3. **Pourquoi la vue ne doit-elle pas préparer elle-même les données qu'elle affiche ?**
   - Pour séparer les responsabilités : la vue sert uniquement à la présentation (HTML). Si on met de la logique métier ou des calculs dans la vue, le code devient difficile à lire, à tester et à réutiliser.

---

### Étape 7 : Créer `TaskController`

#### Ce que fait l'étudiant
Exécuter la commande Artisan :
```powershell
php artisan make:controller TaskController
```
Cela crée le fichier `app/Http/Controllers/TaskController.php` avec :
- `namespace App\Http\Controllers;` : indique dans quel dossier logique se trouve la classe.
- `class TaskController extends Controller` : la classe doit porter exactement le même nom que le fichier.

---

### Étape 8 : Créer les méthodes du contrôleur

#### Ce que fait l'étudiant
On remplace le contenu de `app/Http/Controllers/TaskController.php` par :
- `private function getTasks(): array` : méthode **privée** (utilisable uniquement à l'intérieur de `TaskController`, jamais accessible depuis une URL) qui retourne un tableau de 6 tâches avec les clés exactes :
  `id_task`, `title`, `description`, `creation_date`, `due_date`, `priority`, `status`.
- `public function index()` : récupère les tâches via `$this->getTasks()` et retourne pour l'instant `'Nombre de tâches : ' . count($tasks)`.
- `public function show(int $id)` : retourne pour l'instant `'Détails de la tâche n° ' . $id` (`int $id` convertit automatiquement `"2"` en entier `2`).
- `public function about()` : retourne pour l'instant `'TaskManager : application de gestion de tâches (TP Laravel).'`.

Puis on vérifie qu'il n'y a aucune erreur de syntaxe PHP :
```powershell
php -l app/Http/Controllers/TaskController.php
```
Résultat attendu : `No syntax errors detected`.

---

### Étape 9 : Relier les routes au contrôleur

#### Ce que fait l'étudiant
Dans `routes/web.php`, on importe le contrôleur en haut du fichier :
```php
use App\Http\Controllers\TaskController;
```
Puis on remplace les closures des 3 routes par des appels au contrôleur (en testant après chaque modification) :
- **9.1** : `Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');` → `/tasks` affiche `Nombre de tâches : 6`.
- **9.2** : `Route::get('/tasks/{id}', [TaskController::class, 'show'])->whereNumber('id')->name('tasks.show');` → `/tasks/3` affiche `Détails de la tâche n° 3`.
- **9.3** : `Route::get('/about', [TaskController::class, 'about'])->name('about');` → `/about` affiche `TaskManager : application de gestion de tâches (TP Laravel).`

La route `/` reste une closure pour l'instant (elle sera mise à jour à l'étape 16).

---

## Partie III — Création des vues avec Blade

### Étape 10 : Découvrir l'organisation des vues

#### Ce que fait l'étudiant
1. Observer le dossier `resources/views` et `welcome.blade.php`.
2. Créer le dossier `resources/views/tasks` :
   ```powershell
   mkdir resources/views/tasks
   ```
**À retenir :** dans un contrôleur, les points remplacent les `/`. Donc `view('tasks.index')` charge `resources/views/tasks/index.blade.php`.

---

### Étape 11 : Créer la vue de la liste des tâches

#### Ce que fait l'étudiant
1. Créer `resources/views/tasks/index.blade.php` avec une page HTML complète contenant un tableau de 2 lignes écrites « en dur » (tâches 1 et 2).
2. Modifier `index()` dans `TaskController.php` :
   ```php
   public function index()
   {
       return view('tasks.index');
   }
   ```
3. Actualiser `http://127.0.0.1:8000/tasks` : le tableau s'affiche.

---

### Étape 12 : Transmettre les données du contrôleur vers la vue

#### Ce que fait l'étudiant
- **12.1 (tableau associatif)** : dans `index()`, on passe `['tasks' => $tasks]` à `view(...)`, puis dans `index.blade.php` on teste `<?php echo count($tasks); ?>` → affiche `6`.
- **12.2 (`compact()`)** : on calcule `$total = count($tasks);` dans `index()` et on écrit :
  ```php
  public function index()
  {
      $tasks = $this->getTasks();
      $total = count($tasks);

      return view('tasks.index', compact('tasks', 'total'));
  }
  ```
  **Explication :** `compact('tasks', 'total')` est un raccourci PHP qui fabrique `['tasks' => $tasks, 'total' => $total]`. La vue reçoit donc les variables `$tasks` et `$total`.

---

### Étape 13 : Utiliser les directives Blade

#### Ce que fait l'étudiant
On remplace le `<body>` de `resources/views/tasks/index.blade.php` pour utiliser les vraies directives Blade :
- `{{ $total }}` : affiche la variable en **échappant** automatiquement le HTML (protection contre les failles XSS).
- `@if ($total === 0) ... @else ... @endif` : affiche un message si la liste est vide, sinon le tableau.
- `@foreach ($tasks as $task) ... @endforeach` : génère une ligne `<tr>` pour chaque tâche.
- `{{ $task['due_date'] ?? 'Non définie' }}` : affiche `'Non définie'` quand `due_date` vaut `null` (tâches 3 et 5).
- `route('tasks.show', ['id' => $task['id_task']])` : génère le lien vers la page de détails.

#### Expériences du TP
1. **Expérience 1 (liste vide)** : ajouter temporairement `$tasks = [];` dans `index()`, vérifier que `Aucune tâche à afficher pour le moment.` s'affiche, puis supprimer la ligne.
2. **Expérience 2 (échappement XSS)** : mettre `<b>Réviser</b> le cours` dans `getTasks()`. Avec `{{ ... }}`, les balises `<b>` s'affichent comme du texte. Avec `{!! ... !!}`, le mot passe en gras (dangereux si le texte vient d'un utilisateur). On rétablit ensuite le titre d'origine et `{{ ... }}`.

---

### Étape 14 : Créer la vue des détails

#### Ce que fait l'étudiant
1. Dans `TaskController.php`, on remplace `show(int $id)` :
   ```php
   public function show(int $id)
   {
       $tasks = $this->getTasks();
       $task = null;

       foreach ($tasks as $item) {
           if ($item['id_task'] === $id) {
               $task = $item;
               break;
           }
       }

       if ($task === null) {
           abort(404, 'Tâche introuvable.');
       }

       return view('tasks.show', ['task' => $task]);
   }
   ```
   **À noter :** il y a donc **deux** sources d'erreur 404 :
   - `/tasks/abc` → bloqué par la **route** (`whereNumber('id')`) → `404 Not Found`.
   - `/tasks/999` → accepté par la route, mais introuvable dans le **contrôleur** (`abort(404, 'Tâche introuvable.')`).
2. On crée `resources/views/tasks/show.blade.php` pour afficher toutes les informations de `$task` avec `<dl>`, `<dt>`, `<dd>` et un lien `Retour à la liste` utilisant `route('tasks.index')`.

---

## Partie IV — Organisation et réutilisation des vues

### Étape 15 : Créer un layout commun

#### Ce que fait l'étudiant
Pour éviter de recopier `<!DOCTYPE html>`, `<head>` et `<style>` dans chaque page :
1. Créer le dossier `resources/views/layouts`.
2. Créer `resources/views/layouts/app.blade.php` contenant :
   - le CSS global ;
   - l'en-tête `<header>` ;
   - la zone `<nav>` (remplie à l'étape 17) ;
   - `@yield('title', 'Accueil')` dans `<title>` ;
   - `@yield('content')` dans `<main>` ;
   - le pied de page `<footer>`.

**Explication :** `@yield('nom')` est un emplacement vide que chaque page enfant viendra remplir. `{{-- ... --}}` est un commentaire Blade (invisible dans le code source HTML du navigateur).

---

### Étape 16 : Utiliser l'héritage Blade

#### Ce que fait l'étudiant
1. Mettre à jour `resources/views/tasks/index.blade.php` et `resources/views/tasks/show.blade.php` pour qu'ils commencent par `@extends('layouts.app')`, définissent `@section('title', ...)` et mettent leur contenu dans `@section('content') ... @endsection` (sans `<html>`, `<head>`, ni `<style>`).
2. Créer `resources/views/home.blade.php` (page d'accueil avec deux boutons vers `tasks.index` et `about`).
3. Créer `resources/views/about.blade.php` (affiche `{{ $appName }}` et boucle `@foreach ($features as $feature)`).
4. Mettre à jour `about()` dans `TaskController.php` :
   ```php
   public function about()
   {
       $appName = 'TaskManager';
       $features = [
           'Afficher la liste des tâches',
           'Consulter les détails d\'une tâche',
           'Naviguer entre les pages grâce à des routes nommées',
       ];

       return view('about', compact('appName', 'features'));
   }
   ```
5. Mettre à jour la route `/` dans `routes/web.php` pour retourner `view('home')`.

---

### Étape 17 : Ajouter la navigation

#### Ce que fait l'étudiant
1. Dans `resources/views/layouts/app.blade.php`, ajouter la règle CSS `nav a.active` et remplir `<nav>` avec les trois liens :
   - `route('home')` avec `request()->routeIs('home') ? 'active' : ''`
   - `route('tasks.index')` avec `request()->routeIs('tasks.*') ? 'active' : ''` (le `*` fait que le lien reste actif aussi sur `/tasks/1`)
   - `route('about')` avec `request()->routeIs('about') ? 'active' : ''`
2. **Expérience** : changer temporairement `'/about'` en `'/a-propos'` dans `routes/web.php` : le lien du menu s'adapte tout seul sans toucher au layout ! Remettre ensuite `'/about'`.

---

## Partie V — Tests et vérification (Résultats observés)

Voici les vérifications effectuées sur le projet final dans `TP 3/TaskManagerLaravel` :

| Test | URL / Commande | Résultat attendu | Vérifié |
| :--- | :--- | :--- | :--- |
| T1 | `/` | HTTP 200 — Page d'accueil avec en-tête, menu, deux boutons, lien « Accueil » actif | OK |
| T2 | `/about` | HTTP 200 — Titre « À propos de TaskManager » et liste de 3 fonctionnalités | OK |
| T3–T4 | `/tasks` | HTTP 200 — Tableau des 6 tâches, compteur `6`, « Non définie » pour les tâches 3 et 5 | OK |
| T5–T7 | `/tasks/1`, `/tasks/2`, `/tasks/3` | HTTP 200 — Détails exacts de chaque tâche (« Aucune description » et « Non définie » pour la 3) | OK |
| T8 | `/tasks/999` | HTTP 404 — Contrôleur `abort(404, 'Tâche introuvable.')` | OK |
| T9 | `/tasks/abc` | HTTP 404 — Route `whereNumber('id')` | OK |
| T10 | `/contact` | HTTP 404 — Route inexistante | OK |
| T14 | `php artisan route:list --except-vendor` | 4 routes : `home`, `about`, `tasks.index`, `tasks.show` | OK |

### Structure finale des fichiers du TP 3
```text
TP 3/TaskManagerLaravel/
├── app/Http/Controllers/TaskController.php
├── resources/views/
│   ├── layouts/app.blade.php
│   ├── tasks/
│   │   ├── index.blade.php
│   │   └── show.blade.php
│   ├── home.blade.php
│   └── about.blade.php
├── routes/web.php
└── .env (SESSION_DRIVER=file)
```
