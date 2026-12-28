<?php

use App\Http\Controllers\Admin\AnnouncementController as AdminAnnouncementController;
use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\FacilityController as AdminFacilityController;
use App\Http\Controllers\Admin\InternshipController as AdminInternshipController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\PartnerController as AdminPartnerController;
use App\Http\Controllers\Admin\ProfileSettingController;
use App\Http\Controllers\Admin\StudyProgramController as AdminStudyProgramController;
use App\Http\Controllers\AnnouncementController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InternshipController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\PartnerController;
use Illuminate\Support\Facades\Route;

// Halaman publik
Route::get('/', HomeController::class)->name('home');

Route::get('/mitra', [PartnerController::class, 'index'])->name('partners.index');

Route::get('/lowongan', [InternshipController::class, 'index'])->name('internships.index');
Route::get('/lowongan/{slug}', [InternshipController::class, 'show'])->name('internships.show');

Route::get('/berita', [NewsController::class, 'index'])->name('news.index');
Route::get('/berita/{slug}', [NewsController::class, 'show'])->name('news.show');

Route::get('/pengumuman', [AnnouncementController::class, 'index'])->name('announcements.index');
Route::get('/pengumuman/{slug}', [AnnouncementController::class, 'show'])->name('announcements.show');

// Autentikasi admin (tanpa registrasi publik)
Route::middleware('guest')->group(function (): void {
    Route::get('/admin/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/admin/login', [AuthController::class, 'login'])->name('login.submit');
});

// Panel admin (wajib login)
Route::middleware('auth')->prefix('admin')->name('admin.')->group(function (): void {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');
    Route::get('/', DashboardController::class)->name('dashboard');

    Route::resource('partners', AdminPartnerController::class)->except('show');
    Route::resource('internships', AdminInternshipController::class)->except('show');
    Route::resource('news', AdminNewsController::class)->except('show');
    Route::resource('announcements', AdminAnnouncementController::class)->except('show');
    Route::resource('study-programs', AdminStudyProgramController::class)->except('show');
    Route::resource('facilities', AdminFacilityController::class)->except('show');

    Route::get('/profil', [ProfileSettingController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileSettingController::class, 'update'])->name('profile.update');
});
