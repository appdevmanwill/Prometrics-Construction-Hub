<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/projects/{project}', [PageController::class, 'showProject'])->name('projects.show');
Route::get('/rentals', [PageController::class, 'rentals'])->name('rentals');
Route::post('/rentals', [PageController::class, 'submitRental'])->name('rentals.submit');
Route::get('/calculators', [PageController::class, 'calculators'])->name('calculators');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->name('contact.submit');
Route::get('/quote', [PageController::class, 'quote'])->name('quote');
Route::post('/quote', [PageController::class, 'submitQuote'])->name('quote.submit');

Route::middleware('guest')->group(function () {
    Route::get('/login', [PageController::class, 'login'])->name('login');
    Route::post('/login', [PageController::class, 'authenticate'])->name('login.submit');
});

Route::post('/logout', [PageController::class, 'logout'])->name('logout');
Route::get('/admin/login', function() { return redirect()->route('login'); });

// Admin Routes
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\SiteSettingController;
use App\Http\Controllers\Admin\ProjectController;
use App\Http\Controllers\Admin\ServiceController;
use App\Http\Controllers\Admin\InquiryController;
use App\Http\Controllers\Admin\InventoryController;
use App\Http\Controllers\Admin\UserController;
use App\Http\Controllers\Admin\SEOController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\ContentController;
use App\Http\Controllers\Admin\AuditLogController;

Route::middleware(['auth'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
    Route::post('/settings/toggle', [SiteSettingController::class, 'toggle'])->name('settings.toggle');
    Route::patch('/settings/update', [SiteSettingController::class, 'update'])->name('settings.update');

    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('inquiries', InquiryController::class)->only(['index', 'show', 'destroy']);
    Route::resource('inventory', InventoryController::class);
    Route::resource('users', UserController::class)->middleware('admin.role:Super Admin');
    Route::resource('audit-logs', AuditLogController::class)->only(['index', 'show'])->middleware('admin.role:Super Admin');

    Route::get('/seo', [SEOController::class, 'index'])->name('seo.index');
    Route::post('/seo/update', [SEOController::class, 'update'])->name('seo.update');

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/content', [ContentController::class, 'index'])->name('content.index');
    Route::post('/content/update', [ContentController::class, 'update'])->name('content.update');
});
