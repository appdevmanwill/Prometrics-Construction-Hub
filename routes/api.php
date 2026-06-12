<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::middleware(['auth:sanctum', 'admin.role'])->group(function () {
    Route::apiResource('projects', \App\Http\Controllers\Api\ProjectController::class);
    Route::apiResource('services', \App\Http\Controllers\Api\ServiceController::class);
    Route::apiResource('team-members', \App\Http\Controllers\Api\TeamMemberController::class);
    Route::apiResource('inquiries', \App\Http\Controllers\Api\InquiryController::class);
    Route::apiResource('inventory', \App\Http\Controllers\Api\InventoryController::class);

    Route::middleware('admin.role:Super Admin')->group(function () {
        Route::get('/site-settings', [\App\Http\Controllers\Api\SiteSettingController::class, 'index']);
        Route::post('/site-settings', [\App\Http\Controllers\Api\SiteSettingController::class, 'update']);
        Route::apiResource('users', \App\Http\Controllers\Api\UserController::class);
    });
});
