<?php
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TaskController;




Route::get('/', [TaskController::class, 'index']); // Set the home page to the task list
Route::resource('tasks', TaskController::class);

