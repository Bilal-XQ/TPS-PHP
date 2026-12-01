<?php

namespace Database\Seeders;

use App\Models\Task;
use Illuminate\Database\Seeder;

class TaskSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tasks = [
            [
                'title' => 'Réviser le cours de PHP POO',
                'description' => 'Classes, objets, encapsulation et constructeurs.',
                'creation_date' => '2026-10-12',
                'due_date' => '2026-11-10',
                'priority' => 'Élevée',
                'status' => 'En cours',
            ],
            [
                'title' => 'Préparer le TP Backend',
                'description' => 'Installer XAMPP et Composer sur le poste.',
                'creation_date' => '2026-10-14',
                'due_date' => '2026-10-30',
                'priority' => 'Moyenne',
                'status' => 'Terminée',
            ],
            [
                'title' => 'Acheter un cahier',
                'description' => null,
                'creation_date' => '2026-10-15',
                'due_date' => null,
                'priority' => 'Faible',
                'status' => 'À faire',
            ],
            [
                'title' => 'Rendre le rapport de projet',
                'description' => 'Rapport PDF à déposer sur la plateforme.',
                'creation_date' => '2026-10-18',
                'due_date' => '2026-11-20',
                'priority' => 'Élevée',
                'status' => 'À faire',
            ],
            [
                'title' => 'Lire la documentation PDO',
                'description' => 'Requêtes préparées et gestion des exceptions.',
                'creation_date' => '2026-10-20',
                'due_date' => null,
                'priority' => 'Moyenne',
                'status' => 'En cours',
            ],
            [
                'title' => 'Ranger le bureau',
                'description' => 'Classer les anciens polycopiés.',
                'creation_date' => '2026-10-22',
                'due_date' => '2026-12-01',
                'priority' => 'Faible',
                'status' => 'Terminée',
            ],
        ];

        foreach ($tasks as $task) {
            Task::updateOrCreate(['title' => $task['title']], $task);
        }
    }
}
