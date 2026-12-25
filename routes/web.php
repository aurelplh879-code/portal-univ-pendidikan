<?php

use App\Http\Controllers\Admin\AnnouncementController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController;
use App\Http\Controllers\Admin\NewsController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Admin\StudyProgramController;
use App\Http\Controllers\Admin\TeachingMaterialController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\PublicAnnouncementController;
use App\Http\Controllers\PublicFacilityController;
use App\Http\Controllers\PublicNewsController;
use App\Http\Controllers\PublicStudyProgramController;
use App\Http\Controllers\PublicTeachingMaterialController;
use Illuminate\Support\Facades\Route;

// ---------- Publik ----------
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/profil', [HomeController::class, 'profile'])->name('profile');

Route::get('/program-studi', [PublicStudyProgramController::class, 'index'])->name('study-programs.index');
Route::get('/program-studi/{slug}', [PublicStudyProgramController::class, 'show'])->name('study-programs.show');

Route::get('/fasilitas', [PublicFacilityController::class, 'index'])->name('facilities.index');

Route::get('/berita', [PublicNewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [PublicNewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [PublicAnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [PublicAnnouncementController::class, 'show'])->name('announcements.show');

Route::get('/perangkat-ajar', [PublicTeachingMaterialController::class, 'index'])->name('materials.index');
Route::get('/perangkat-ajar/{slug}', [PublicTeachingMaterialController::class, 'show'])->name('materials.show');
Route::get('/perangkat-ajar/{slug}/download', [PublicTeachingMaterialController::class, 'download'])->name('materials.download');

// ---------- Autentikasi ----------
Route::get('/login', [LoginController::class, 'create'])->name('login');
Route::post('/login', [LoginController::class, 'store'])->middleware('throttle:10,1')->name('login.store');
Route::post('/logout', [LoginController::class, 'destroy'])->middleware('auth')->name('logout');

// ---------- Admin & Editor ----------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin,editor'])->group(function () {
    Route::redirect('/', '/admin/dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('news', NewsController::class)->parameters(['news' => 'news'])->except('show');
    Route::resource('announcements', AnnouncementController::class)->parameters(['announcements' => 'announcement'])->except('show');
    Route::resource('teaching-materials', TeachingMaterialController::class)
        ->parameters(['teaching-materials' => 'teachingMaterial'])->except('show');
});

// ---------- Admin saja ----------
Route::prefix('admin')->name('admin.')->middleware(['auth', 'role:admin'])->group(function () {
    Route::resource('users', UserController::class)->parameters(['users' => 'user'])->except('show');
    Route::resource('study-programs', StudyProgramController::class)
        ->parameters(['study-programs' => 'studyProgram'])->except('show');
    Route::resource('facilities', FacilityController::class)->parameters(['facilities' => 'facility'])->except('show');

    Route::get('/settings', [SettingController::class, 'index'])->name('settings.index');
    Route::match(['put', 'patch'], '/settings', [SettingController::class, 'update'])->name('settings.update');
});
