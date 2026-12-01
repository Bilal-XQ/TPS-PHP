<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/about', [TaskController::class, 'about'])->name('about');

Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');

Route::get('/tasks/{id}', [TaskController::class, 'show'])
    ->whereNumber('id')
    ->name('tasks.show');
