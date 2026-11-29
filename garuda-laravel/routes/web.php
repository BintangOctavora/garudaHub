<?php

use App\Http\Controllers\ProjectController;
use Illuminate\Support\Facades\Route;

// halaman utama: daftar + pencarian proyek
Route::get('/', [ProjectController::class, 'index'])->name('projects.index');

// halaman detail satu proyek
Route::get('/projects/{project}', [ProjectController::class, 'show'])->name('projects.show');