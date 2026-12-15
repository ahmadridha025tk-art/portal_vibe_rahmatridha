<?php

use App\Http\Controllers\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profil');
Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('program-studi');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('fasilitas');
Route::get('/prestasi', [PublicController::class, 'achievements'])->name('prestasi');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('berita.index');
Route::get('/berita/{slug}', [PublicController::class, 'newsShow'])
    ->where('slug', '[a-z0-9-]+')
    ->name('berita.show');
