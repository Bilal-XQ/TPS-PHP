# Guide complet du TP N°4 — Formulaires et validation avec Laravel (Application TaskManager)

Ce document explique **exactement ce que tu dois faire** dans le **TP N°4** (`TP4.pdf`), étape par étape et de manière très simple (même si tu débutes totalement en PHP et en Laravel).

---

## Avant de commencer : quel projet utiliser ?

Le TP 4 **reprend le projet `TaskManagerLaravel` du TP 3** et lui ajoute un formulaire pour créer une tâche.

### Ce que tu dois faire pour démarrer proprement
1. **Copier** ton dossier `TP 3/TaskManagerLaravel` dans `TP 4/TaskManagerLaravel` (pour garder ton TP 3 intact).
2. **Attention aux petits écarts entre `TP3.pdf` et `TP4.pdf`** :
   - Dans `TP4.pdf`, les exemples utilisent parfois `'id'` au lieu de `'id_task'`, `tasks()` au lieu de `getTasks()`, et les priorités en anglais (`'low'`, `'medium'`, `'high'`) au lieu de `'Faible'`, `'Moyenne'`, `'Élevée'`.
   - Le sujet du TP 4 te le dit explicitement (page 6) : *« Si vos noms diffèrent légèrement (nom de la variable, clés du tableau, nom du layout), conservez vos noms et adaptez les extraits. »*
   - Dans ce guide, tu peux garder **soit** `'id_task'` (de ton TP 3) **soit** suivre exactement les extraits du TP 4 — l'essentiel est d'être cohérent entre le contrôleur et les vues (`$task['id_task']` vs `$task['id']`).
   - Note aussi que le TP 4 **ne sauvegarde rien en base de données** : la nouvelle tâche est validée puis affichée temporairement dans un encadré vert grâce à un message « flash » en session.

---

## Partie I — Préparation de l'environnement et rappel du projet

### Activité I.1 : Reprendre le projet et vérifier l'environnement
1. Ouvre un terminal dans `TP 4/TaskManagerLaravel`.
2. Vérifie ta version de Laravel :
   ```powershell
   php artisan --version
   ```
3. Ouvre `.env` et vérifie que tu as bien :
   ```env
   SESSION_DRIVER=file
   ```
   **Pourquoi c'est obligatoire dans ce TP ?**
   Quand tu envoies un formulaire avec une erreur, Laravel te redirige vers la page du formulaire. Une redirection crée une **nouvelle requête HTTP** qui ne se souvient de rien. Pour te montrer les erreurs et garder ce que tu avais tapé, Laravel stocke ces infos temporairement dans la **session** (données « flash »). Sans `SESSION_DRIVER=file`, Laravel chercherait une table `sessions` en base de données et planterait.
4. Lance le serveur :
   ```powershell
   php artisan serve
   ```
5. Vérifie que `http://127.0.0.1:8000/tasks` et `http://127.0.0.1:8000/tasks/1` fonctionnent, et lance `php artisan route:list --except-vendor` pour repérer `tasks.index` et `tasks.show`.

---

## Partie II — Création du formulaire avec Blade

### Activité II.1 : Construire `resources/views/tasks/create.blade.php`

#### Ce que tu dois faire
Créer le fichier `resources/views/tasks/create.blade.php` qui hérite de `layouts.app` et contient un formulaire `<form>` avec :
- `method="POST"` (on envoie des données pour créer une ressource, donc jamais `GET` !).
- `action="{{ route('tasks.store') }}"` (l'URL où envoyer les données, générée par son nom de route).
- `novalidate` (désactive temporairement la validation HTML du navigateur pour pouvoir tester la validation Laravel côté serveur).
- `@csrf` juste après `<form ...>` : **indispensable** ! Laravel génère un champ caché `_token`. Sans lui, tu auras l'erreur **419 – Page Expired**.
- Les 4 champs avec leur attribut `name` exact (c'est `name` que PHP/Laravel lit, pas `id`) :
  - `title` (`<input type="text" name="title" required>`)
  - `description` (`<textarea name="description" rows="4"></textarea>`)
  - `priority` (`<select name="priority" required>` avec une première option vide `<option value="">-- Choisir une priorité --</option>`, puis `low`, `medium`, `high`)
  - `due_date` (`<input type="date" name="due_date">`)
- Un bouton `<button type="submit">Enregistrer la tâche</button>` et un lien `<a href="{{ route('tasks.index') }}">Annuler</a>`.

**Important :** n'essaie pas encore d'ouvrir `/tasks/create` maintenant : la route `tasks.store` et la méthode `create()` n'existent pas encore (elles arrivent aux Parties III et IV).

---

## Partie III — Déclaration des routes

### Activité III.1 : Déclarer les routes GET et POST

#### Pourquoi deux routes ?
- `GET /tasks/create` (`tasks.create` → `create()`) : **affiche** le formulaire vide.
- `POST /tasks` (`tasks.store` → `store()`) : **reçoit** et traite les données envoyées quand tu cliques sur « Enregistrer la tâche ».

Remarque que `GET /tasks` (`tasks.index`) et `POST /tasks` (`tasks.store`) ont la même URL `/tasks` : Laravel les distingue grâce à la méthode HTTP (`GET` vs `POST`).

#### Ce que tu dois faire dans `routes/web.php`
Ajoute ces deux routes **AVANT** `Route::get('/tasks/{id}', ...)` :
```php
Route::get('/tasks/create', [TaskController::class, 'create'])
    ->name('tasks.create');

Route::post('/tasks', [TaskController::class, 'store'])
    ->name('tasks.store');
```
**Règle très importante (ordre des routes) :**
Toujours mettre les routes fixes (`/tasks/create`) **avant** les routes à paramètre (`/tasks/{id}`). Sinon, Laravel pourrait croire que `"create"` est un `{id}` !

Vérifie ensuite dans le terminal :
```powershell
php artisan route:list --name=tasks
```
Tu dois voir 4 routes : `tasks.index`, `tasks.store`, `tasks.create`, `tasks.show`.

---

## Partie IV — Réception des données avec `Request`

### Activité IV.1 : La méthode `create()`

#### Ce que tu dois faire dans `app/Http/Controllers/TaskController.php`
1. Ajoute les imports en haut du fichier (juste après `namespace App\Http\Controllers;`) :
   ```php
   use Illuminate\Http\RedirectResponse;
   use Illuminate\Http\Request;
   use Illuminate\View\View;
   ```
2. Ajoute la méthode `create()` :
   ```php
   public function create(): View
   {
       return view('tasks.create');
   }
   ```
3. Ouvre `http://127.0.0.1:8000/tasks/create` dans le navigateur : ton formulaire s'affiche ! Avec `Ctrl+U` (code source), tu peux voir le champ caché `_token` généré par `@csrf`. Ne le soumets pas encore (`store()` n'existe pas encore).

---

### Activité IV.2 : La méthode `store()` en 3 mini-étapes

`Request $request` est un objet que Laravel crée et injecte automatiquement dans `store(Request $request)` : il contient tout ce que le navigateur vient d'envoyer.

1. **Étape A (`all()`)** : écris `dd($request->all());` (`dd` = *dump and die* : affiche le contenu et arrête le script). Soumets le formulaire : tu vois `_token` + les 4 champs. Les champs vides valent `null` (Laravel convertit les chaînes vides `""` en `null` grâce au middleware `ConvertEmptyStringsToNull`).
2. **Étape B (`input()`)** : teste `$request->input('title')` et `$request->input('priority')` avec `dd($title, $priority);`.
3. **Étape C (`only()`)** : écris :
   ```php
   $data = $request->only(['title', 'description', 'priority', 'due_date']);
   dd($data);
   ```
   **Expérience du champ intrus :** avec F12 → Inspecter sur le formulaire, ajoute `<input type="hidden" name="is_admin" value="1">` dans le HTML :
   - Avec `all()`, `is_admin` passe ! (Danger de sécurité).
   - Avec `only([...])`, `is_admin` et `_token` sont ignorés : seuls les 4 champs attendus sont gardés.

---

## Partie V — Validation des données

### Activité V.1 : Valider avec `$request->validate()`

#### Pourquoi la validation HTML (`required`) ne suffit pas ?
N'importe qui peut ouvrir F12 dans son navigateur, supprimer `required` ou modifier les `<option>` d'un `<select>`. Seule la validation **côté serveur** (dans Laravel) est fiable.

#### Ce que tu dois faire dans `store()`
Remplace `only(...)` par :
```php
public function store(Request $request)
{
    $validated = $request->validate([
        'title'       => 'required|string|max:100',
        'description' => 'nullable|string',
        'priority'    => 'required|in:low,medium,high',
        'due_date'    => 'nullable|date',
    ]);

    dd($validated); // temporaire
}
```
#### Ce que fait chaque règle
- `required` : obligatoire (ni `null`, ni vide).
- `nullable` : autorise `null` (indispensable sur un champ facultatif comme `description`, sinon `string` rejetterait un champ vide converti en `null`).
- `string` : doit être du texte (refuse un tableau `title[]=x`).
- `max:100` : 100 caractères maximum.
- `in:low,medium,high` : liste blanche des seules valeurs acceptées.
- `date` : doit être une date valide.

#### Que fait Laravel quand la validation échoue ?
Tu n'as **aucun `if` à écrire** ! Si une règle échoue, Laravel :
1. Interrompt immédiatement `store()` (le `dd($validated)` n'est jamais exécuté).
2. Redirige automatiquement vers `/tasks/create`.
3. Met les erreurs (`$errors`) et les anciennes saisies (`old()`) en session flash.

---

## Partie VI — Affichage des erreurs dans Blade

### Activité VI.1 : Découvrir `$errors` et `old()`
Ajoute temporairement après `<h1>` dans `create.blade.php` :
```blade
<p>Nombre d'erreurs : {{ $errors->count() }}</p>
<p>Erreur sur le titre ? {{ $errors->has('title') ? 'oui' : 'non' }}</p>
<p>Première erreur du titre : {{ $errors->first('title') }}</p>
```
Soumets un formulaire vide : tu vois 2 erreurs. Appuie ensuite sur **F5** (rechargement) : tout retombe à 0 erreur, car les données **flash** ne vivent que pour une seule requête. Supprime ces 3 lignes de test ensuite.

---

### Activité VI.2 : Intégrer erreurs et anciennes valeurs dans `create.blade.php`

#### Ce que tu dois faire
Complète `resources/views/tasks/create.blade.php` avec :
1. **Les styles CSS d'erreur** (`.is-invalid`, `.error-message`, `.alert-danger`).
2. **Un récapitulatif global** en haut du formulaire :
   ```blade
   @if ($errors->any())
       <div class="alert-danger" role="alert">
           <strong>Le formulaire contient {{ $errors->count() }} erreur(s) :</strong>
           <ul>
               @foreach ($errors->all() as $error)
                   <li>{{ $error }}</li>
               @endforeach
           </ul>
       </div>
   @endif
   ```
3. **Pour chaque champ** :
   - Ajouter la classe `is-invalid` s'il y a une erreur (`{{ $errors->has('title') ? 'is-invalid' : '' }}` ou `@error('...') is-invalid @enderror`).
   - Afficher le message d'erreur sous le champ (`$errors->first('title')` ou `@error('...') <p class="error-message">{{ $message }}</p> @enderror`).
   - Conserver la saisie précédente :
     - `<input>` : `value="{{ old('title') }}"` et `value="{{ old('due_date') }}"`.
     - `<textarea>` : coller `>{{ old('description') }}</textarea>` sans espace ni saut de ligne entre `>` et `{{`, sinon des espaces parasites apparaissent dans le champ !
     - `<select>` : `@selected(old('priority') === 'low')`, `@selected(old('priority') === 'medium')`, `@selected(old('priority') === 'high')`.

---

## Partie VII — Finalisation et test du formulaire

### Activité VII.1 : Finaliser `store()` et `tasks/index.blade.php`

#### Pourquoi rediriger après un `POST` ? (Patron Post/Redirect/Get)
Si `store()` affichait directement une vue et que l'utilisateur appuyait sur **F5**, le navigateur renverrait la requête `POST` (risque de double création). On répond donc toujours à un `POST` réussi par une **redirection (HTTP 302)** vers une route `GET` (`tasks.index`).

#### Ce que tu dois faire
1. Dans `TaskController.php`, remplace `store()` par :
   ```php
   public function store(Request $request): RedirectResponse
   {
       $validated = $request->validate([
           'title'       => 'required|string|max:100',
           'description' => 'nullable|string',
           'priority'    => 'required|in:low,medium,high',
           'due_date'    => 'nullable|date',
       ]);

       $task = [
           'id'          => count($this->getTasks()) + 1,
           'title'       => $validated['title'],
           'description' => $validated['description'] ?? null,
           'priority'    => $validated['priority'],
           'due_date'    => $validated['due_date'] ?? null,
       ];

       return redirect()
           ->route('tasks.index')
           ->with('submitted_task', $task);
   }
   ```
   *(Note : si ton contrôleur de TP 3 utilise `getTasks()`, garde `$this->getTasks()` ; s'il utilise `tasks()`, garde `$this->tasks()`.)*
2. Dans `resources/views/tasks/index.blade.php`, ajoute :
   - Le lien vers le formulaire : `<p><a href="{{ route('tasks.create') }}">+ Ajouter une tâche</a></p>`
   - Le bloc flash pour afficher la tâche soumise :
     ```blade
     @if (session('submitted_task'))
         <div class="flash-box">
             <strong>Données validées reçues (non enregistrées) :</strong>
             <ul>
                 @foreach (session('submitted_task') as $field => $value)
                     <li><code>{{ $field }}</code> : {{ $value ?? '(vide)' }}</li>
                 @endforeach
             </ul>
             <small>La liste ne change pas : rien n'est stocké.</small>
         </div>
     @endif
     ```

---

### Activité VII.2 : Plan de tests à réaliser
1. **Test 1 (Soumission valide)** : Titre, description, priorité `Haute`, date `15/12/2026` → redirection vers `/tasks`, encadré vert affiché. F5 → l'encadré disparaît.
2. **Test 2 (Titre vide)** : Titre vide, priorité `Moyenne` → retour sur `/tasks/create`, erreur `The title field is required.`, priorité `Moyenne` conservée.
3. **Test 3 (Titre trop long)** : 101 caractères → rejet avec `The title field must not be greater than 100 characters.` (100 caractères doit passer).
4. **Test 4 (Priorité invalide)** : F12 → changer `value="high"` en `value="urgent"` → rejet avec `The selected priority is invalid.`.
5. **Test 5 (Anciennes valeurs)** : 101 caractères + description + priorité + date → les 4 champs gardent leurs valeurs après échec.
6. **Test 6 (Date invalide)** : F12 → changer `type="date"` en `type="text"`, taper `abc123` → rejet avec `The due date field must be a valid date.`.

---

## Partie VIII — Réponses aux questions & Solutions des exercices

### VIII.3 — Réponses aux questions de compréhension
1. **Pourquoi deux routes (GET et POST) ?** `GET` sert à afficher le formulaire sans modifier l'état de l'application ; `POST` sert à envoyer et traiter les données (protégé par CSRF, non mis en signet).
2. **Rôle de `name` ?** C'est la clé reçue par Laravel dans `$request`. Si le HTML a `name="titre"` mais que `validate()` attend `'title'`, `title` sera considéré comme absent (`required` échouera).
3. **Que génère `@csrf` ?** `<input type="hidden" name="_token" value="...">`. Si on l'oublie, Laravel renvoie l'erreur **419 – Page Expired** pour bloquer les requêtes forgées depuis un autre site.
4. **`all()` vs `only()` :** `all()` renvoie tout (y compris `_token` et d'éventuels champs ajoutés via F12 comme `is_admin`). `only([...])` ne garde que la liste blanche des champs attendus.
5. **Pourquoi `nullable` sur `description` ?** Parce que Laravel convertit les champs vides en `null` (`ConvertEmptyStringsToNull`). Sans `nullable`, la règle `string` refuserait `null`.
6. **Quand `validate()` échoue :** Laravel lance une exception de validation, interrompt `store()` immédiatement (le code après `validate()` n'est pas exécuté), enregistre `$errors` et `old()` en session flash, et redirige vers la page précédente.
7. **Pourquoi `required` / `maxlength` HTML ne suffisent pas ?** L'utilisateur contrôle le navigateur (F12, curl, Postman) et peut supprimer ces attributs. Seul le serveur est fiable.
8. **`$errors->first('title')` vs `has('title')` vs `@error('title')` :**
   - `has('title')` retourne `true`/`false`.
   - `first('title')` retourne le premier texte d'erreur du champ.
   - `@error('title') ... @enderror` est un raccourci Blade qui n'affiche le bloc que s'il y a une erreur et fournit `$message`.
9. **Pourquoi les erreurs et `old()` disparaissent après F5 ?** Ce sont des données **flash** : elles sont supprimées de la session juste après la requête suivante.
10. **Pourquoi rediriger après `POST` ? Et pourquoi la tâche n'est pas dans la liste ?** On redirige (Post/Redirect/Get) pour éviter qu'un F5 ne renvoie le formulaire. Elle n'est pas dans la liste car il n'y a pas de base de données : le tableau PHP du contrôleur est recréé à neuf à chaque requête.

---

### VIII.4 — Indications pour les 5 exercices d'application
1. **Exercice 1 (Limiter `description` à 500 caractères)** :
   `'description' => 'nullable|string|max:500',`
2. **Exercice 2 (Ajouter un champ `status`)** :
   - Dans `create.blade.php` : `<select id="status" name="status" ...>` avec une option vide `""` et `pending`, `in_progress`, `completed` utilisant `@selected(old('status') === '...')` et `@error('status')`.
   - Dans `store()` : `'status' => 'required|in:pending,in_progress,completed'` et ajouter `'status' => $validated['status']` dans `$task`.
3. **Exercice 3 (Messages en français)** :
   Passer un 2e tableau à `$request->validate($rules, $messages)` (et éventuellement un 3e pour les noms d'attributs) :
   ```php
   $validated = $request->validate([
       'title'       => 'required|string|max:100',
       'description' => 'nullable|string',
       'priority'    => 'required|in:low,medium,high',
       'due_date'    => 'nullable|date',
   ], [
       'title.required'    => 'Le titre est obligatoire.',
       'title.max'         => 'Le titre ne doit pas dépasser :max caractères.',
       'priority.required' => 'La priorité est obligatoire.',
       'priority.in'       => 'La priorité choisie est invalide.',
       'due_date.date'     => 'La date d\'échéance doit être une date valide.',
   ]);
   ```
4. **Exercice 4 (Message `success`)** :
   - Dans `store()` : ajouter `->with('success', 'La tâche « ' . $validated['title'] . ' » a bien été reçue.')`.
   - Dans `tasks/index.blade.php` : afficher `@if (session('success')) <p>{{ session('success') }}</p> @endif`.
5. **Exercice 5 (Interdire les dates passées)** :
   `'due_date' => 'nullable|date_format:Y-m-d|after_or_equal:today',`
