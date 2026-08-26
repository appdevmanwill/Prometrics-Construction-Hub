<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\PageController;

Route::get('/', [PageController::class, 'home'])->name('home');
Route::get('/about', [PageController::class, 'about'])->name('about');
Route::get('/services', [PageController::class, 'services'])->name('services');
Route::get('/projects', [PageController::class, 'projects'])->name('projects');
Route::get('/projects/{project}', [PageController::class, 'showProject'])->name('projects.show');
Route::get('/rentals', [PageController::class, 'rentals'])->name('rentals');
Route::post('/rentals', [PageController::class, 'submitRental'])->middleware('throttle:5,1')->name('rentals.submit');
Route::get('/calculators', [PageController::class, 'calculators'])->name('calculators');
Route::get('/contact', [PageController::class, 'contact'])->name('contact');
Route::post('/contact', [PageController::class, 'submitContact'])->middleware('throttle:5,1')->name('contact.submit');
Route::get('/quote', [PageController::class, 'quote'])->name('quote');
Route::post('/quote', [PageController::class, 'submitQuote'])->middleware('throttle:5,1')->name('quote.submit');

Route::get('/sitemap.xml', [PageController::class, 'sitemap'])->name('sitemap');
Route::get('/robots.txt', [PageController::class, 'robots'])->name('robots');

Route::middleware('guest')->group(function () {
    Route::get('/login', [PageController::class, 'login'])->name('login');
    Route::post('/login', [PageController::class, 'authenticate'])->middleware('throttle:5,1')->name('login.submit');
});

Route::post('/logout', [PageController::class, 'logout'])->name('logout');
Route::get('/admin/login', [PageController::class, 'adminLogin']);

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
use App\Http\Controllers\Admin\TeamController;
use App\Http\Controllers\Admin\TestimonialController;

// admin.role (no arguments) requires Super Admin or Operations Manager;
// Operator accounts are reserved for future staff-facing features.
Route::middleware(['auth', 'admin.role'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('projects', ProjectController::class)->except(['show']);
    Route::resource('services', ServiceController::class)->except(['show']);
    Route::resource('inquiries', InquiryController::class)->only(['index', 'show', 'destroy']);
    Route::resource('inventory', InventoryController::class)->except(['show']);
    Route::resource('team', TeamController::class)->except(['show']);
    Route::resource('testimonials', TestimonialController::class)->except(['show']);

    Route::get('/profile', [ProfileController::class, 'index'])->name('profile.index');
    Route::post('/profile/update', [ProfileController::class, 'update'])->name('profile.update');
    Route::post('/profile/password', [ProfileController::class, 'updatePassword'])->name('profile.password');

    Route::get('/content', [ContentController::class, 'index'])->name('content.index');
    Route::post('/content/update', [ContentController::class, 'update'])->name('content.update');

    Route::middleware('admin.role:Super Admin')->group(function () {
        Route::get('/settings', [SiteSettingController::class, 'index'])->name('settings.index');
        Route::post('/settings/toggle', [SiteSettingController::class, 'toggle'])->name('settings.toggle');
        Route::patch('/settings/update', [SiteSettingController::class, 'update'])->name('settings.update');

        Route::resource('users', UserController::class)->except(['show']);
        Route::resource('audit-logs', AuditLogController::class)->only(['index', 'show']);

        Route::get('/seo', [SEOController::class, 'index'])->name('seo.index');
        Route::post('/seo/update', [SEOController::class, 'update'])->name('seo.update');
    });
});
