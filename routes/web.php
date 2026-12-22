<?php

use App\Http\Controllers\Admin;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\PortalController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::controller(PortalController::class)->group(function () {
    Route::get('/', 'home')->name('home');
    Route::get('/tentang', 'about')->name('about');
    Route::get('/berita', 'posts')->defaults('type', 'berita')->name('news.index');
    Route::get('/pengumuman', 'posts')->defaults('type', 'pengumuman')->name('announcements.index');
    Route::get('/pos/{post:slug}', 'post')->name('posts.show');
    Route::get('/program-studi', 'programs')->name('programs.index');
    Route::get('/fasilitas', 'facilities')->name('facilities.index');
    Route::get('/komoditas', 'commodities')->name('commodities.index');
    Route::get('/komoditas/{commodity:slug}', 'commodity')->name('commodities.show');
});

// ---------- Auth ----------
Route::get('/login', [AuthController::class, 'showLogin'])->name('login')->middleware('guest');
Route::post('/login', [AuthController::class, 'login'])->middleware('guest');
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// ---------- Admin ----------
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    // admin + editor
    Route::middleware('role:admin,editor')->group(function () {
        Route::get('/', [Admin\DashboardController::class, 'index'])->name('dashboard');
        Route::resource('posts', Admin\PostController::class)->except('show');
        Route::resource('commodities', Admin\CommodityController::class)->except('show');
    });
    // admin saja
    Route::middleware('role:admin')->group(function () {
        Route::resource('programs', Admin\ProgramController::class)->except('show');
        Route::resource('facilities', Admin\FacilityController::class)->except('show');
        Route::resource('users', Admin\UserController::class)->except('show');
        Route::get('settings', [Admin\SettingController::class, 'edit'])->name('settings.edit');
        Route::put('settings', [Admin\SettingController::class, 'update'])->name('settings.update');
    });
});
