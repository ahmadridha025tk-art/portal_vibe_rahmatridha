<?php

use App\Http\Controllers\Admin\AchievementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\HeroSlideController;
use App\Http\Controllers\Admin\PageController;
use App\Http\Controllers\Admin\PostController;
use App\Http\Controllers\Admin\SiteLinkController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TestimonialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\Public\PublicController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PublicController::class, 'home'])->name('home');
Route::get('/profil', [PublicController::class, 'profile'])->name('profil');
Route::get('/program-studi', [PublicController::class, 'studyPrograms'])->name('program-studi');
Route::get('/fasilitas', [PublicController::class, 'facilities'])->name('fasilitas');
Route::get('/prestasi-karya', [PublicController::class, 'achievements'])->name('prestasi');
Route::get('/berita', [PublicController::class, 'newsIndex'])->name('berita.index');
Route::get('/berita/{post:slug}', [PublicController::class, 'newsShow'])->name('berita.show');

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthenticatedSessionController::class, 'create'])->name('login');
    Route::post('/login', [AuthenticatedSessionController::class, 'store'])->middleware('throttle:login');
});

Route::post('/logout', [AuthenticatedSessionController::class, 'destroy'])
    ->middleware('auth')
    ->name('logout');

Route::prefix('admin')
    ->name('admin.')
    ->middleware('auth')
    ->group(function () {
        Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

        Route::middleware('can:manage-posts')->group(function () {
            Route::resource('berita', PostController::class)->names('posts')->except(['show']);
        });

        Route::middleware('can:admin')->group(function () {
            Route::resource('hero-slides', HeroSlideController::class)->names('hero-slides')->except(['show']);
            Route::resource('pages', PageController::class)->names('pages')->only(['index', 'edit', 'update']);
            Route::resource('program-studi', StudyProgramController::class)->parameters(['program-studi' => 'studyProgram'])->names('study-programs')->except(['show']);
            Route::resource('fasilitas', FacilityController::class)->parameters(['fasilitas' => 'facility'])->names('facilities')->except(['show']);
            Route::resource('testimoni', TestimonialController::class)->parameters(['testimoni' => 'testimonial'])->names('testimonials')->except(['show']);
            Route::resource('prestasi', AchievementController::class)->parameters(['prestasi' => 'achievement'])->names('achievements')->except(['show']);
            Route::resource('tautan', SiteLinkController::class)->parameters(['tautan' => 'siteLink'])->names('site-links')->except(['show']);
            Route::resource('users', UserController::class)->names('users')->except(['show']);
        });
    });
