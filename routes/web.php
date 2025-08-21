<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;
use Inertia\Inertia;

Route::get('/', function() {
    return Inertia::render('Index');
});

Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');   
Route::get('/', [TaskController::class, 'show'])->name('task.index');
Route::put('/tasks/{task}/finish', [TaskController::class, 'finish'])->name('task.finish');
Route::delete('/tasks/{id}', [TaskController::class, 'destroy'])->name('task.destroy');