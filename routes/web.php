<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;

// Route::get('/', function () {
//     return view('task');
// });
Route::get('/', [TaskController::class, 'index']);

Route::match(['get', 'post'], '/tasks/store', [TaskController::class, 'store'])->name('tasks.store');
Route::match(['get', 'post'], '/tasks/edit/{id}', [TaskController::class, 'edit'])->name('tasks.edit');
// Route::match(['get', 'post'], '/tasks/update/{id}', [TaskController::class, 'update'])->name('tasks.update');
Route::put('/tasks/update/{id}', [TaskController::class, 'update'])->name('tasks.update');
Route::match(['get', 'post'], '/tasks/delete/{id}', [TaskController::class, 'destroy'])->name('tasks.delete');
