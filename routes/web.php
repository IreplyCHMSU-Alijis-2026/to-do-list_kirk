<?php
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

Route::get('/', [TaskController::class, 'index']);
Route::post('/add', [TaskController::class, 'store']);
Route::get('/toggle/{id}', [TaskController::class, 'toggle']);
Route::get('/delete/{id}', [TaskController::class, 'delete']);
