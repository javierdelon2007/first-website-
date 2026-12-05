<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Halaman statis
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// CRUD tugas: satu baris ini membuat 7 route
// (index, create, store, show, edit, update, destroy). Cek: php artisan route:list
Route::resource('tasks', TaskController::class);
