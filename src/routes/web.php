<?php

use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// トップページをタスク一覧にリダイレクト
Route::get('/', function () {
    return redirect()->route('tasks.index');
});

// タスク関連のルート
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::post('/tasks', [TaskController::class, 'store'])->name('tasks.store');
Route::patch('/tasks/{task}/toggle', [TaskController::class, 'toggle'])->name('tasks.toggle');
Route::delete('/tasks/{task}', [TaskController::class, 'destroy'])->name('tasks.destroy');
