<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class TaskController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $keyword = trim($request->input('q', ''));

        if ($keyword !== '') {
            $tasks = Task::where('title', 'like', "%{$keyword}%")->get();
            $title = 'Résultats de la recherche';
        } else {
            $tasks = Task::all();
            $title = 'Liste des tâches';
        }

        return view('tasks.index', compact('tasks', 'keyword', 'title'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('tasks.create', [
            'title' => 'Nouvelle tâche',
            'priorities' => Task::PRIORITIES,
            'statuses' => Task::STATUSES,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', Rule::in(Task::PRIORITIES)],
            'status' => ['required', Rule::in(Task::STATUSES)],
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne doit pas dépasser 100 caractères.',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
            'due_date.date' => 'La date limite est invalide (format AAAA-MM-JJ).',
            'priority.in' => 'La priorité choisie est invalide.',
            'status.in' => 'Le statut choisi est invalide.',
        ]);

        $validated['creation_date'] = now()->toDateString();

        Task::create($validated);

        return redirect()->route('tasks.index')->with('notice', 'Tâche ajoutée avec succès.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Task $task)
    {
        return view('tasks.show', [
            'title' => 'Détails de la tâche n° ' . $task->id_task,
            'task' => $task,
            'statuses' => Task::STATUSES,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Task $task)
    {
        return view('tasks.edit', [
            'title' => 'Modifier la tâche n° ' . $task->id_task,
            'task' => $task,
            'priorities' => Task::PRIORITIES,
            'statuses' => Task::STATUSES,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Task $task)
    {
        $validated = $request->validate([
            'title' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string', 'max:1000'],
            'due_date' => ['nullable', 'date'],
            'priority' => ['required', Rule::in(Task::PRIORITIES)],
            'status' => ['required', Rule::in(Task::STATUSES)],
        ], [
            'title.required' => 'Le titre est obligatoire.',
            'title.max' => 'Le titre ne doit pas dépasser 100 caractères.',
            'description.max' => 'La description ne doit pas dépasser 1000 caractères.',
            'due_date.date' => 'La date limite est invalide (format AAAA-MM-JJ).',
            'priority.in' => 'La priorité choisie est invalide.',
            'status.in' => 'Le statut choisi est invalide.',
        ]);

        $task->update($validated);

        return redirect()->route('tasks.index')->with('notice', 'Tâche modifiée avec succès.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Task $task)
    {
        $task->delete();

        return redirect()->route('tasks.index')->with('notice', 'Tâche supprimée.');
    }

    /**
     * Update status of task directly from show view.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $validated = $request->validate([
            'status' => ['required', Rule::in(Task::STATUSES)],
        ], [
            'status.in' => 'Statut invalide.',
        ]);

        $task->update(['status' => $validated['status']]);

        return redirect()->route('tasks.show', $task)->with('notice', 'Statut mis à jour.');
    }
}
