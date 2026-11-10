<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return redirect()->route('tasks.index');
});


   Route::resource('tasks', TaskController::class)
    ->only(['index', 'store', 'edit', 'update']);

   Route::patch('/tasks/{task}/complete', [TaskController::class, 'complete'])
    ->name('tasks.complete');

    Route::resource('tasks', TaskController::class)
    ->only(['index', 'store', 'edit', 'update', 'destroy']);

    Route::patch('/tasks/{id}/undo', [TaskController::class, 'complete'])
    ->name('tasks.undo');