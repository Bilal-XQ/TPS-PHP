<?php

namespace App\Http\Controllers;

class TaskController extends Controller
{
    /**
     * Données simulées : à remplacer par une base de données dans un TP ultérieur.
     */
    private function getTasks(): array
    {
        return [
            [
                'id_task' => 1,
                'title' => 'Réviser le cours de PHP POO',
                'description' => 'Classes, objets, encapsulation et constructeurs.',
                'creation_date' => '2026-10-12',
                'due_date' => '2026-11-10',
                'priority' => 'Élevée',
                'status' => 'En cours',
            ],
            [
                'id_task' => 2,
                'title' => 'Préparer le TP Backend',
                'description' => 'Installer XAMPP et Composer sur le poste.',
                'creation_date' => '2026-10-14',
                'due_date' => '2026-10-30',
                'priority' => 'Moyenne',
                'status' => 'Terminée',
            ],
            [
                'id_task' => 3,
                'title' => 'Acheter un cahier',
                'description' => null,
                'creation_date' => '2026-10-15',
                'due_date' => null,
                'priority' => 'Faible',
                'status' => 'À faire',
            ],
            [
                'id_task' => 4,
                'title' => 'Rendre le rapport de projet',
                'description' => 'Rapport PDF à déposer sur la plateforme.',
                'creation_date' => '2026-10-18',
                'due_date' => '2026-11-20',
                'priority' => 'Élevée',
                'status' => 'À faire',
            ],
            [
                'id_task' => 5,
                'title' => 'Lire la documentation PDO',
                'description' => 'Requêtes préparées et gestion des exceptions.',
                'creation_date' => '2026-10-20',
                'due_date' => null,
                'priority' => 'Moyenne',
                'status' => 'En cours',
            ],
            [
                'id_task' => 6,
                'title' => 'Ranger le bureau',
                'description' => 'Classer les anciens polycopiés.',
                'creation_date' => '2026-10-22',
                'due_date' => '2026-12-01',
                'priority' => 'Faible',
                'status' => 'Terminée',
            ],
        ];
    }

    /**
     * Liste des tâches.
     */
    public function index()
    {
        $tasks = $this->getTasks();
        $total = count($tasks);

        return view('tasks.index', compact('tasks', 'total'));
    }

    /**
     * Détails d'une tâche.
     */
    public function show(int $id)
    {
        $tasks = $this->getTasks();
        $task = null;

        // Recherche de la tâche dont l'identifiant correspond à celui de l'URL
        foreach ($tasks as $item) {
            if ($item['id_task'] === $id) {
                $task = $item;
                break;
            }
        }

        // Aucune tâche trouvée : erreur 404
        if ($task === null) {
            abort(404, 'Tâche introuvable.');
        }

        return view('tasks.show', ['task' => $task]);
    }

    /**
     * Page de présentation.
     */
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
}
