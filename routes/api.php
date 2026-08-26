<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;

Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

// Name-prefixed so these never shadow the public web routes (e.g. projects.show).
Route::middleware(['auth:sanctum', 'admin.role'])->group(function () {
    Route::apiResource('projects', \App\Http\Controllers\Api\ProjectController::class)->names('api.projects');
    Route::apiResource('services', \App\Http\Controllers\Api\ServiceController::class)->names('api.services');
    Route::apiResource('team-members', \App\Http\Controllers\Api\TeamMemberController::class)->names('api.team-members');
    Route::apiResource('inquiries', \App\Http\Controllers\Api\InquiryController::class)->names('api.inquiries');
    Route::apiResource('inventory', \App\Http\Controllers\Api\InventoryController::class)->names('api.inventory');

    Route::middleware('admin.role:Super Admin')->group(function () {
        Route::get('/site-settings', [\App\Http\Controllers\Api\SiteSettingController::class, 'index']);
        Route::post('/site-settings', [\App\Http\Controllers\Api\SiteSettingController::class, 'update']);
        Route::apiResource('users', \App\Http\Controllers\Api\UserController::class);
    });
});
