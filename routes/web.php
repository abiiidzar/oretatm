<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\AboutController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\ArticleController;
use App\Http\Controllers\GalleryController;
use App\Http\Controllers\EventController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\FinanceController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\StrukturController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\Admin\ArticleController as AdminArticleController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\EventController as AdminEventController;
use App\Http\Controllers\Admin\MemberController as AdminMemberController;
use App\Http\Controllers\Admin\FinanceController as AdminFinanceController;
use App\Http\Controllers\Admin\SettingController;
use App\Http\Controllers\Auth\AuthenticatedSessionController;
use App\Http\Controllers\ProfileController;

// Frontend Routes
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::get('/tentang', [AboutController::class, 'index'])->name('about');
Route::get('/program', [ProgramController::class, 'index'])->name('program.index');
Route::get('/program/{slug}', [ProgramController::class, 'show'])->name('program.show');
Route::get('/artikel', [ArticleController::class, 'index'])->name('articles.index');
Route::get('/artikel/{slug}', [ArticleController::class, 'show'])->name('articles.show');
Route::get('/galeri', [GalleryController::class, 'index'])->name('gallery.index');
Route::get('/event', [EventController::class, 'index'])->name('events.index');
Route::get('/event/{slug}', [EventController::class, 'show'])->name('events.show');
Route::get('/keuangan', [FinanceController::class, 'index'])->name('finance.index');



// Member Registration
Route::get('/daftar', [MemberController::class, 'create'])->name('member.register');
Route::post('/daftar', [MemberController::class, 'store'])->name('member.store');

// Contact Message
Route::post('/kontak', [ContactController::class, 'store'])->name('contact.store');

// Admin Routes
Route::prefix('admin')->name('admin.')->middleware(['auth', 'verified'])->group(function () {
    // Dashboard
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Struktur Organisasi
    Route::resource('struktur', StrukturController::class);

    // Program Kerja
    Route::resource('program', AdminProgramController::class);

    // Artikel
    Route::resource('artikel', AdminArticleController::class);

    // Galeri
    Route::resource('galeri', AdminGalleryController::class);

    // Event
    Route::resource('event', AdminEventController::class);

    // Anggota
    Route::resource('anggota', AdminMemberController::class);
    Route::post('/anggota/{id}/verify', [AdminMemberController::class, 'verify'])->name('anggota.verify');
    Route::get('/anggota/export', [AdminMemberController::class, 'export'])->name('anggota.export');

    // Keuangan
    Route::resource('keuangan', AdminFinanceController::class);
    Route::get('/laporan-keuangan', [AdminFinanceController::class, 'report'])->name('keuangan.report');

    // Settings
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [SettingController::class, 'index'])->name('index');
        Route::post('/', [SettingController::class, 'update'])->name('update');
        Route::post('/logo', [SettingController::class, 'updateLogo'])->name('updateLogo');
        Route::get('/backup', [SettingController::class, 'backup'])->name('backup');
        Route::post('/favicon', [SettingController::class, 'favicon'])->name('favicon');
    });


    
    // Profile
    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

    // Profile Photo
    Route::post('/profile/photo', [ProfileController::class, 'updatePhoto'])->name('profile.photo.update');
    Route::delete('/profile/photo', [ProfileController::class, 'removePhoto'])->name('profile.photo.remove');

    // Change Password
    Route::get('/profile/change-password', [ProfileController::class, 'showChangePasswordForm'])->name('profile.change-password');
    Route::put('/profile/password', [ProfileController::class, 'changePassword'])->name('profile.password.change');

    // Settings
    Route::get('/profile/settings', [ProfileController::class, 'settings'])->name('profile.settings');
    Route::put('/profile/settings', [ProfileController::class, 'updateSettings'])->name('profile.settings.update');

    // Activities
    Route::get('/profile/activities', [ProfileController::class, 'activities'])->name('profile.activities');

    // Delete Account
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');

});

require __DIR__.'/auth.php';
