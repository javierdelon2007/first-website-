<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\user_controller;
use App\Http\Controllers\PageController;
use App\Http\Controllers\TaskController;

// Route::get('/', function () {
//     return view('welcome');
// });

Route::get('/hai', function () {
    return view('halo');
});

Route::get('/pelanggan', [user_controller::class,'index']); 


// Halaman statis
Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');

// Daftar tugas (dari database)
// Route::get('/tasks', [TaskController::class, 'index'])->name('tasks.index');
Route::resource('tasks', TaskController::class);