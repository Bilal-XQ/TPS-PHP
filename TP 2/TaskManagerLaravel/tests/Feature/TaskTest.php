<?php

namespace Tests\Feature;

use App\Models\Task;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class TaskTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }
    public function test_tasks_index_displays_tasks(): void
    {
        $response = $this->get('/tasks');

        $response->assertStatus(200);
        $response->assertSee('TaskManager');
        $response->assertSee('Liste des tâches');
    }

    public function test_task_search_filters_results(): void
    {
        $response = $this->get('/tasks?q=Réviser');

        $response->assertStatus(200);
        $response->assertSee('Résultats de la recherche');
        $response->assertSee('Réviser le cours de PHP POO');
    }

    public function test_create_task_validation_and_storage(): void
    {
        $response = $this->post('/tasks', [
            'title' => 'Tâche de test automatisé',
            'description' => 'Description de test',
            'due_date' => '2026-12-31',
            'priority' => 'Élevée',
            'status' => 'À faire',
        ]);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'title' => 'Tâche de test automatisé',
        ]);
    }

    public function test_create_task_validation_fails_on_empty_title(): void
    {
        $response = $this->post('/tasks', [
            'title' => '',
            'priority' => 'Moyenne',
            'status' => 'À faire',
        ]);

        $response->assertSessionHasErrors(['title']);
    }

    public function test_task_show_view(): void
    {
        $task = Task::first();

        $response = $this->get("/tasks/{$task->id_task}");

        $response->assertStatus(200);
        $response->assertSee($task->title);
    }

    public function test_update_task(): void
    {
        $task = Task::create([
            'title' => 'Tâche à modifier',
            'description' => 'Avant modification',
            'creation_date' => now()->toDateString(),
            'due_date' => null,
            'priority' => 'Faible',
            'status' => 'À faire',
        ]);

        $response = $this->put("/tasks/{$task->id_task}", [
            'title' => 'Tâche modifiée avec succès test',
            'description' => 'Après modification',
            'due_date' => null,
            'priority' => 'Moyenne',
            'status' => 'En cours',
        ]);

        $response->assertRedirect('/tasks');
        $this->assertDatabaseHas('tasks', [
            'id_task' => $task->id_task,
            'title' => 'Tâche modifiée avec succès test',
            'status' => 'En cours',
        ]);
    }

    public function test_update_status(): void
    {
        $task = Task::first();

        $response = $this->post("/tasks/{$task->id_task}/status", [
            'status' => 'Terminée',
        ]);

        $response->assertRedirect("/tasks/{$task->id_task}");
        $this->assertDatabaseHas('tasks', [
            'id_task' => $task->id_task,
            'status' => 'Terminée',
        ]);
    }

    public function test_delete_task(): void
    {
        $task = Task::create([
            'title' => 'Tâche à supprimer',
            'creation_date' => now()->toDateString(),
            'priority' => 'Faible',
            'status' => 'À faire',
        ]);

        $response = $this->delete("/tasks/{$task->id_task}");

        $response->assertRedirect('/tasks');
        $this->assertDatabaseMissing('tasks', [
            'id_task' => $task->id_task,
        ]);
    }
}
