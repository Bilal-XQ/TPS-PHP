# TP N° 2 : Introduction à Laravel — Du MVC « fait main » au Framework
**Filière Ingénierie Informatique et Applications — S5**  
**Module :** Développement Web Backend  
**Application :** TaskManagerLaravel (Évolution du TP 1)

---

## Sommaire
1. [Introduction & Objectif du TP](#1-introduction--objectif-du-tp)
2. [Partie I — Découvrir Laravel & Comparaison avec le TP 1](#2-partie-i--découvrir-laravel--comparaison-avec-le-tp-1)
   - [2.1 Qu'est-ce qu'un Framework ?](#21-quest-ce-quun-framework-)
   - [2.2 Grand Tableau Comparatif : TP 1 vs Laravel](#22-grand-tableau-comparatif--tp-1-vs-laravel)
   - [2.3 Les notions fondamentales de Laravel](#23-les-notions-fondamentales-de-laravel)
   - [2.4 Cycle de vie complet d'une requête HTTP](#24-cycle-de-vie-complet-dune-requête-http)
3. [Partie II — Installation, Configuration et Arborescence](#3-partie-ii--installation-configuration-et-arborescence)
   - [3.1 Vérification de l'environnement](#31-vérification-de-lenvironnement)
   - [3.2 Création du squelette avec Composer](#32-création-du-squelette-avec-composer)
   - [3.3 Comprendre le fichier `.env` (Sécurité & Configuration)](#33-comprendre-le-fichier-env-sécurité--configuration)
   - [3.4 Correspondance détaillée de l'arborescence](#34-correspondance-détaillée-de-larborescence)
4. [Partie III — Implémentation Métier (Réutilisation du TP 1)](#4-partie-iii--implémentation-métier-réutilisation-du-tp-1)
   - [4.1 Modèle relationnel & Migration (`tasks`)](#41-modèle-relationnel--migration-tasks)
   - [4.2 Modèle Eloquent (`Task.php`)](#42-modèle-eloquent-taskphp)
   - [4.3 Jeu de données de test (`TaskSeeder.php`)](#43-jeu-de-données-de-test-taskseederphp)
   - [4.4 Transposition des règles de gestion (RG1 à RG9) dans le Contrôleur](#44-transposition-des-règles-de-gestion-rg1-à-rg9-dans-le-contrôleur)
   - [4.5 Vues Blade & Moteur de Template](#45-vues-blade--moteur-de-template)
5. [Questions Fréquentes de l'Enseignant & Réponses Types](#5-questions-fréquentes-de-lenseignant--réponses-types)
6. [Guide de Démarrage Rapide](#6-guide-de-démarrage-rapide)

---

## 1. Introduction & Objectif du TP

Dans le **TP 1**, nous avons conçu une application web en partant de zéro : architecture MVC artisanale, routeur personnalisé, requêtes SQL écrites à la main avec `PDO`, validation manuelle des formulaires et échappement manuel avec `htmlspecialchars()`.

Le **TP 2** a pour objectif de transposer cette même application **TaskManager** dans un framework moderne : **Laravel**.
L'intérêt pédagogique n'est pas d'apprendre des concepts totalement nouveaux, mais de **comprendre comment un framework professionnel automatise, sécurise et standardise** l'ensemble des mécanismes que nous avions créés à la main au TP 1.

---

## 2. Partie I — Découvrir Laravel & Comparaison avec le TP 1

### 2.1 Qu'est-ce qu'un Framework ?
Un framework est un ensemble de briques logicielles, de bibliothèques et de conventions architecturales fournissant une structure prête à l'emploi :
- **Routage :** Détection de l'URL et aiguillage vers le bon code.
- **Accès aux données :** Abstraction de la base de données via un ORM (Object-Relational Mapping).
- **Moteur de template :** Séparation claire entre présentation (HTML) et logique.
- **Sécurité intégrée :** Protection automatique contre les injections SQL, les failles XSS et les attaques CSRF.

---

### 2.2 Grand Tableau Comparatif : TP 1 vs Laravel

Ce tableau résume les équivalences exactes entre le code écrit au TP 1 et les fonctionnalités fournies par Laravel :

| Composant / Fonctionnalité | Ce que vous avez codé au TP 1 (Fait main) | Ce que Laravel fournit (TP 2) | Gain & Explication |
| :--- | :--- | :--- | :--- |
| **Routage** | Classe `Router.php` + tableau de routes `$router->add(...)` dans `public/index.php`. Dispatching manuel par `?action=...`. | Déclaration déclarative dans `routes/web.php` via `Route::resource('tasks', TaskController::class)`. | Routes RESTful automatiques (`GET`, `POST`, `PUT`, `DELETE`), URL propres sans `?action=`. |
| **Accès Base de Données** | Classe `Database.php`, instances `PDO`, requêtes SQL `prepare()`, `execute()` et `fetchAll()`. | **ORM Eloquent** (`App\Models\Task`). Hérite de `Illuminate\Database\Eloquent\Model`. | Écriture orientée objet : `Task::all()`, `Task::create()`, `$task->delete()`. Aucune ligne de SQL brut nécessaire. |
| **Structure de la Base** | Script SQL brut `taskmanager.sql` exécuté manuellement dans phpMyAdmin ou Docker. | **Migrations PHP** dans `database/migrations/`. | Structure versionnée, indépendante du SGBD, annulable via `php artisan migrate:rollback`. |
| **Données de Test** | Commandes `INSERT INTO tasks ...` dans `taskmanager.sql`. | **Seeders** (`TaskSeeder.php`, `DatabaseSeeder.php`). | Données répétables, exécutables à la demande via `php artisan db:seed`. |
| **Validation des Données** | Méthode `Task::validate()` avec des conditions `if (mb_strlen(...) > 100)` et un tableau d'erreurs. | Validation déclarative `$request->validate([...])` dans le contrôleur. | Règles standardisées (`required`, `max:100`, `date`, `in:...`), messages personnalisables, redirection automatique avec erreurs si échec. |
| **Protection XSS** | Appel systématique à `htmlspecialchars((string)$valeur, ENT_QUOTES, 'UTF-8')` dans chaque affichage. | Moteur **Blade** avec les doubles accolades `{{ $valeur }}`. | Échappement automatique et infaillible sans risque d'oubli de la part du développeur. |
| **Redirections & Messages** | `header('Location: index.php?msg=added')` + lecture manuelle de `$_GET['msg']`. | `return redirect()->route('tasks.index')->with('notice', 'Tâche ajoutée');`. | Messages « flash » stockés en session pour une seule requête, sans polluer l'URL. |
| **Sécurité des formulaires** | Vérification manuelle de `$_SERVER['REQUEST_METHOD'] === 'POST'`. | Méthodes REST (`PUT`, `DELETE`) + directive Blade `@csrf`. | Protection CSRF (jeton secret vérifié par middleware) et verbes HTTP sémantiques. |
| **Point d'entrée unique** | `public/index.php` (Front Controller artisanal avec chargement manuel). | `public/index.php` (Front Controller Laravel démarrant le Kernel HTTP et la boucle d'événements). | Normalisation PSR-7 / Symfony HttpFoundation. |

---

### 2.3 Les notions fondamentales de Laravel

1. **Artisan (`php artisan`) :** L'outil en ligne de commande de Laravel. Il permet de générer des classes (`make:controller`, `make:model`), de lancer les migrations (`migrate`), d'alimenter la base (`db:seed`) ou de démarrer un serveur de test (`serve`).
2. **Route :** Associe une URI et un verbe HTTP (`GET`, `POST`, `PUT`, `DELETE`) à une méthode de contrôleur.
3. **Contrôleur :** Reçoit l'objet `Request`, interagit avec les Modèles et renvoie une `Response` (souvent une vue Blade ou une redirection).
4. **Modèle Eloquent :** Classe représentant une table en base. Chaque instance correspond à une ligne de cette table.
5. **Migration :** Fichier PHP définissant la création ou l'altération d'une table avec l'objet `Blueprint`.
6. **Seeder :** Classe dédiée à l'injection de données fictives ou initiales dans la base.
7. **Blade :** Moteur de templates compilant le code en PHP pur mis en cache, avec des directives expressives (`@extends`, `@section`, `@if`, `@foreach`, `@csrf`, `@method`).
8. **`.env` :** Fichier contenant les variables d'environnement propres à la machine locale (identifiants DB, mode debug, port...).

---

### 2.4 Cycle de vie complet d'une requête HTTP

Prenons l'exemple concret : **L'utilisateur visite `http://127.0.0.1:8000/tasks/1`**.

```mermaid
sequenceDiagram
    autonumber
    actor User as Navigateur (Client)
    participant Index as public/index.php (Front Controller)
    participant Boot as bootstrap/app.php
    participant Router as routes/web.php
    participant Ctrl as TaskController::show(Task $task)
    participant Model as Eloquent (Task)
    participant View as tasks/show.blade.php

    User->>Index: GET /tasks/1
    Index->>Boot: Charge vendor/autoload.php & démarre l'application
    Boot->>Router: Recherche de la route correspondante
    Router->>Model: Route Model Binding (cherche id_task = 1)
    Model-->>Router: Instance de Task retournée
    Router->>Ctrl: Appelle show($task)
    Ctrl->>View: return view('tasks.show', ['task' => $task])
    View-->>Ctrl: HTML compilé par Blade
    Ctrl-->>User: Réponse HTTP 200 (HTML affiché au navigateur)
```

1. **Front Controller (`public/index.php`) :** Toutes les requêtes HTTP convergent vers ce fichier unique.
2. **Bootstrap (`bootstrap/app.php`) :** L'autoloader Composer est chargé et l'application est configurée (middlewares, conteneur d'injection de dépendances).
3. **Routage (`routes/web.php`) :** Laravel analyse l'URL `/tasks/1` et la méthode `GET`, et trouve la correspondance `tasks/{task}`.
4. **Route Model Binding :** Laravel voit que la méthode `show(Task $task)` attend un objet `Task`. Il effectue automatiquement la requête SQL `SELECT * FROM tasks WHERE id_task = 1 LIMIT 1`. Si la tâche n'existe pas, Laravel renvoie automatiquement une erreur 404.
5. **Action du Contrôleur :** `TaskController::show` reçoit la tâche trouvée et appelle `view('tasks.show', compact('task'))`.
6. **Moteur Blade :** Le template Blade hérite du layout commun (`@extends('layouts.main')`), injecte les données échappées `{{ $task->title }}` et génère le code HTML final.
7. **Réponse HTTP :** La réponse est transmise au navigateur client.

---

## 3. Partie II — Installation, Configuration et Arborescence

### 3.1 Vérification de l'environnement
Avant d'installer Laravel, nous avons vérifié les prérequis :
- **PHP :** PHP 8.3 ou supérieur (version détectée : `PHP 8.5.12`).
- **Composer :** Composer 2.x (version détectée : `Composer 2.10.3`).
- **Extensions requises :** `pdo_mysql`, `mbstring`, `curl`, `dom`, `fileinfo`, `openssl`, `xml`, `ctype`, `zip`.

### 3.2 Création du squelette avec Composer
La commande exécutée à la racine :
```powershell
composer create-project laravel/laravel TaskManagerLaravel
```
- Télécharge le squelette `laravel/laravel`.
- Installe l'ensemble des dépendances dans le dossier `vendor/`.
- Copie `.env.example` en `.env`.
- Génère automatiquement la clé secrète de chiffrement (`php artisan key:generate`).

### 3.3 Comprendre le fichier `.env` (Sécurité & Configuration)

Le fichier `.env` contient la configuration spécifique à la machine hôte.

#### ⚠️ Pourquoi le fichier `.env` ne doit JAMAIS être partagé sur Git ?
1. **Sécurité des mots de passe :** Il contient les identifiants en clair de la base de données, des clés d'API tierces, des identifiants SMTP.
2. **Clé d'application confidentielle (`APP_KEY`) :** Si un tiers possède votre `APP_KEY`, il peut décrypter vos cookies de session et potentiellement usurper des identités.
3. **Différence des environnements :** En local, `APP_DEBUG=true` permet de voir les erreurs détaillées pour coder. En production, `APP_DEBUG=false` est obligatoire pour ne pas exposer le code source et la structure de la base aux pirates.
4. **Standard Git :** Le fichier `.gitignore` contient d'office `.env`. À la place, on versionne un fichier d'exemple épuré : `.env.example`.

#### Variables configurées dans notre TP :
```ini
APP_NAME=TaskManager
APP_ENV=local
APP_KEY=base64:2XZcXou5D0qhS6iLAkFkWr2W6n5iGo9mWjSSDQW/p6k=
APP_DEBUG=true
APP_URL=http://localhost:8000

APP_LOCALE=fr

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3307
DB_DATABASE=taskmanager
DB_USERNAME=root
DB_PASSWORD=
```
*(Le port MySQL `3307` correspond au port exposé par le conteneur Docker `taskmanager_db`).*

---

### 3.4 Correspondance détaillée de l'arborescence

| Dossier Laravel | Rôle | Équivalent TP 1 |
| :--- | :--- | :--- |
| `app/Models/` | Modèles Eloquent (accès et logique des entités) | `app/Models/` (`Task.php`, `TaskManager.php`) |
| `app/Http/Controllers/` | Contrôleurs traitant les requêtes | `app/Controllers/` (`TaskController.php`) |
| `resources/views/` | Vues Blade divisées en sous-dossiers (`layouts/`, `tasks/`) | `app/Views/` (`layouts/`, `tasks/`) |
| `routes/web.php` | Fichier central des routes web | `public/index.php` (appels à `$router->add()`) |
| `public/` | Seul dossier accessible publiquement par le serveur web (contenant `index.php`, CSS, images, JS) | `public/` |
| `database/migrations/` | Définition PHP des tables | Script SQL `taskmanager.sql` |
| `database/seeders/` | Insertion de jeux d'essai | Requêtes SQL `INSERT INTO` |
| `config/` | Fichiers de configuration PHP globaux | `config/database.php` |
| `vendor/` | Bibliothèques installées par Composer (jamais modifié) | `vendor/` |

---

## 4. Partie III — Implémentation Métier (Réutilisation du TP 1)

### 4.1 Modèle relationnel & Migration (`tasks`)

La migration créée reproduit fidèlement la table définie dans `taskmanager.sql` du TP 1 :

```php
Schema::create('tasks', function (Blueprint $table) {
    $table->increments('id_task');
    $table->string('title', 100);
    $table->text('description')->nullable();
    $table->date('creation_date');
    $table->date('due_date')->nullable();
    $table->enum('priority', ['Faible', 'Moyenne', 'Élevée'])->default('Moyenne');
    $table->enum('status', ['À faire', 'En cours', 'Terminée'])->default('À faire');
});
```

### 4.2 Modèle Eloquent (`app/Models/Task.php`)

Dans Laravel, par défaut, la clé primaire s'appelle `id` et les colonnes `created_at` et `updated_at` sont attendues. 
Pour respecter la conception du TP 1 :
1. Nous avons spécifié `$primaryKey = 'id_task';`.
2. Nous avons désactivé les timestamps automatiques : `public $timestamps = false;`.
3. Nous avons déclaré les colonnes assignables en masse : `protected $fillable = [...]`.
4. Nous avons conservé les constantes métier `PRIORITIES` et `STATUSES`.

### 4.3 Jeu de données de test (`database/seeders/TaskSeeder.php`)

Les 6 tâches d'essai du TP 1 sont réécrites sous forme de tableau PHP inséré avec Eloquent :
```php
public function run(): void
{
    $tasks = [
        ['title' => 'Réviser le cours de PHP POO', 'description' => 'Classes, objets, encapsulation...', 'creation_date' => '2026-10-12', 'due_date' => '2026-11-10', 'priority' => 'Élevée', 'status' => 'En cours'],
        ['title' => 'Préparer le TP Backend', 'description' => 'Installer XAMPP et Composer...', 'creation_date' => '2026-10-14', 'due_date' => '2026-10-30', 'priority' => 'Moyenne', 'status' => 'Terminée'],
        ['title' => 'Acheter un cahier', 'description' => null, 'creation_date' => '2026-10-15', 'due_date' => null, 'priority' => 'Faible', 'status' => 'À faire'],
        ['title' => 'Rendre le rapport de projet', 'description' => 'Rapport PDF à déposer...', 'creation_date' => '2026-10-18', 'due_date' => '2026-11-20', 'priority' => 'Élevée', 'status' => 'À faire'],
        ['title' => 'Lire la documentation PDO', 'description' => 'Requêtes préparées et exceptions...', 'creation_date' => '2026-10-20', 'due_date' => null, 'priority' => 'Moyenne', 'status' => 'En cours'],
        ['title' => 'Ranger le bureau', 'description' => 'Classer les anciens polycopiés...', 'creation_date' => '2026-10-22', 'due_date' => '2026-12-01', 'priority' => 'Faible', 'status' => 'Terminée'],
    ];

    foreach ($tasks as $task) {
        Task::updateOrCreate(['title' => $task['title']], $task);
    }
}
```

---

### 4.4 Transposition des règles de gestion (RG1 à RG9) dans le Contrôleur

| Règle | Énoncé métier TP 1 | Implémentation dans Laravel (`TaskController.php`) |
| :--- | :--- | :--- |
| **RG1** | Identifiant unique automatique | Clé primaire auto-incrémentée gérée par le SGBD (`$table->increments('id_task')`). |
| **RG2** | Titre obligatoire, $\le 100$ caractères | `'title' => ['required', 'string', 'max:100']` |
| **RG3** | Description facultative, $\le 1000$ caractères | `'description' => ['nullable', 'string', 'max:1000']` |
| **RG4** | Date de création figée au jour de l'ajout | Initialisée automatiquement avec `now()->toDateString()` lors du `store()`. Non modifiable dans `update()`. |
| **RG5** | Date limite facultative au format valide | `'due_date' => ['nullable', 'date']` |
| **RG6** | Priorité parmi : Faible, Moyenne, Élevée | `Rule::in(Task::PRIORITIES)` (défaut : Moyenne) |
| **RG7** | Statut parmi : À faire, En cours, Terminée | `Rule::in(Task::STATUSES)` (défaut : À faire) |
| **RG8** | Recherche insensible à la casse par titre | `Task::where('title', 'like', "%{$keyword}%")->get();` dans `index()` |
| **RG9** | Suppression définitive avec confirmation | Requête en méthode HTTP `DELETE` protégée par `@csrf` + attribut JS `onsubmit="return confirm(...);"` |

---

### 4.5 Vues Blade & Moteur de Template

Dans le TP 1, chaque vue PHP devait utiliser `ob_start()`, `extract($data)`, `require ...`, et chaque variable devait obligatoirement être entourée de `$e($variable)`.

Avec Blade :
1. **Héritage propre :**
   - Le layout `layouts/main.blade.php` définit la structure générale et insère le contenu via `@yield('content')`.
   - Chaque vue fille commence par `@extends('layouts.main')` et encapsule son contenu dans `@section('content') ... @endsection`.
2. **Échappement automatique :**
   - `{{ $task->title }}` remplace avantageusement `<?= htmlspecialchars($task->getTitle(), ENT_QUOTES, 'UTF-8') ?>`.
3. **Gestion des erreurs et réinjection des champs :**
   - Si la validation échoue, Laravel renvoie automatiquement sur la page avec la variable `$errors`.
   - Les anciens champs saisis sont préservés grâce au helper `old('title', $task->title ?? '')`.
4. **Formulaires sécurisés :**
   - `@csrf` génère un champ caché avec le token anti-falsification.
   - `@method('PUT')` et `@method('DELETE')` simulent les verbes REST non supportés nativement par les balises HTML `<form>`.

---

## 5. Questions Fréquentes de l'Enseignant & Réponses Types

### Q1 : Pourquoi dit-on que Laravel est un framework MVC ?
> **Réponse :** Parce qu'il sépare rigoureusement les responsabilités :
> - **M (Modèle) :** `App\Models\Task` encapsule la structure des données et communique avec la table MySQL sans que l'on manipule directement de SQL.
> - **V (Vue) :** Les fichiers `.blade.php` dans `resources/views/` s'occupent exclusivement du rendu HTML pour l'utilisateur.
> - **C (Contrôleur) :** `TaskController` reçoit la requête de l'utilisateur, valide les règles métier, interroge le Modèle et sélectionne la bonne Vue à renvoyer.

### Q2 : Quelle est la différence entre `GET`, `POST`, `PUT` et `DELETE` dans les routes Laravel ?
> **Réponse :** Ce sont les verbes HTTP qui appliquent la convention **REST** :
> - `GET` : Lecture (afficher la liste ou un formulaire sans modifier de données).
> - `POST` : Création (insérer une nouvelle ressource en base).
> - `PUT` / `PATCH` : Modification complète ou partielle d'une ressource existante.
> - `DELETE` : Suppression d'une ressource.  
> Dans le TP 1, nous n'avions que `GET` et `POST`. Laravel permet d'utiliser `PUT` et `DELETE` grâce à la directive Blade `@method(...)`.

### Q3 : Comment fonctionne le *Route Model Binding* ?
> **Réponse :** Lorsque la route est déclarée avec le paramètre `{task}` et que le contrôleur type-hint son paramètre avec `Task $task`, Laravel effectue automatiquement la recherche en base sur la clé primaire (`id_task`). Si l'enregistrement n'existe pas, Laravel lève automatiquement une exception `ModelNotFoundException` qui affiche une page 404. Cela supprime tout le code manuel `findTask()` que nous avions écrit au TP 1.

### Q4 : Pourquoi ne doit-on jamais placer le projet directement dans la racine web d'Apache (`htdocs/TaskManagerLaravel`) ?
> **Réponse :** Parce que tout le dossier racine (y compris le fichier `.env` contenant les mots de passe et le dossier `storage/` contenant les logs) deviendrait accessible via l'URL `http://localhost/TaskManagerLaravel/.env`. Pour être sécurisée, seule la racine du dossier **`public/`** de Laravel doit être exposée au serveur web.

---

## 6. Guide de Démarrage Rapide

Pour tester et présenter l'application :

1. Se placer dans le dossier du projet Laravel :
   ```powershell
   cd "C:\Users\elazz\PhpstormProjects\TP 2\TaskManagerLaravel"
   ```
2. Lancer le serveur de développement sur le port 8001 (le port 8000 étant réservé à l'app TP 1) :
   ```powershell
   php artisan serve --port=8001
   ```
3. Ouvrir l'application dans votre navigateur :
   👉 **[http://127.0.0.1:8001](http://127.0.0.1:8001)**
4. Pour exécuter la suite de tests automatisés validant l'ensemble des règles RG1 à RG9 :
   ```powershell
   php artisan test
   ```

