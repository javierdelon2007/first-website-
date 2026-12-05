<?php

use App\Http\Controllers\PageController;
use App\Http\Controllers\TaskController;
use Illuminate\Support\Facades\Route;

// Halaman statis
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// Daftar tugas (dari database)
Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
