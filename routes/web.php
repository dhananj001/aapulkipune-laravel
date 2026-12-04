<?php

use App\Http\Controllers\Admin\AuthController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SettingsController;
use App\Http\Controllers\HomeController;
use Illuminate\Support\Facades\Route;

// Public Website (Marathi Default)
Route::middleware('locale:mr')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery.index');
    Route::post('/inquiries', [HomeController::class, 'storeInquiry'])->middleware('throttle:5,1')->name('inquiries.store');
});

// Public Website (English)
Route::prefix('en')->name('en.')->middleware('locale:en')->group(function () {
    Route::get('/', [HomeController::class, 'index'])->name('home');
    Route::get('/gallery', [HomeController::class, 'gallery'])->name('gallery.index');
    Route::post('/inquiries', [HomeController::class, 'storeInquiry'])->middleware('throttle:5,1')->name('inquiries.store');
});

// Admin Authentication
Route::get('/admin/login', [AuthController::class, 'showLogin'])->name('admin.login');
Route::post('/admin/login', [AuthController::class, 'login'])->middleware('throttle:5,1')->name('admin.login.post');
Route::post('/admin/logout', [AuthController::class, 'logout'])->name('admin.logout');

// Protected Admin Panel
Route::prefix('admin')->name('admin.')->middleware('auth')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::get('/settings', [SettingsController::class, 'edit'])->name('settings.edit');
    Route::put('/settings', [SettingsController::class, 'update'])->name('settings.update');

    Route::get('/slides', [ContentController::class, 'slidesIndex'])->name('slides.index');
    Route::post('/slides', [ContentController::class, 'slidesStore'])->name('slides.store');
    Route::delete('/slides/{slide}', [ContentController::class, 'slidesDestroy'])->name('slides.destroy');

    Route::get('/programs', [ContentController::class, 'programsIndex'])->name('programs.index');
    Route::post('/programs', [ContentController::class, 'programsStore'])->name('programs.store');
    Route::put('/programs/{program}', [ContentController::class, 'programsUpdate'])->name('programs.update');
    Route::delete('/programs/{program}', [ContentController::class, 'programsDestroy'])->name('programs.destroy');

    Route::get('/campaigns', [ContentController::class, 'campaignsIndex'])->name('campaigns.index');
    Route::post('/campaigns', [ContentController::class, 'campaignsStore'])->name('campaigns.store');
    Route::patch('/campaigns/{campaign}/feature', [ContentController::class, 'campaignsFeature'])->name('campaigns.feature');
    Route::delete('/campaigns/{campaign}', [ContentController::class, 'campaignsDestroy'])->name('campaigns.destroy');

    Route::get('/trustees', [ContentController::class, 'trusteesIndex'])->name('trustees.index');
    Route::post('/trustees', [ContentController::class, 'trusteesStore'])->name('trustees.store');
    Route::put('/trustees/{trustee}', [ContentController::class, 'trusteesUpdate'])->name('trustees.update');
    Route::delete('/trustees/{trustee}', [ContentController::class, 'trusteesDestroy'])->name('trustees.destroy');

    Route::get('/gallery', [ContentController::class, 'galleryIndex'])->name('gallery.index');
    Route::post('/gallery', [ContentController::class, 'galleryStore'])->name('gallery.store');
    Route::patch('/gallery/{item}/toggle', [ContentController::class, 'galleryToggle'])->name('gallery.toggle');
    Route::delete('/gallery/{item}', [ContentController::class, 'galleryDestroy'])->name('gallery.destroy');

    Route::get('/inquiries', [ContentController::class, 'inquiriesIndex'])->name('inquiries.index');
    Route::patch('/inquiries/{inquiry}/read', [ContentController::class, 'inquiriesMarkRead'])->name('inquiries.read');
    Route::delete('/inquiries/{inquiry}', [ContentController::class, 'inquiriesDestroy'])->name('inquiries.destroy');
});
