<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\CreatorStudioController;
use App\Http\Controllers\Api\MediaController;
use App\Http\Controllers\Api\MediaImageController;
use App\Http\Controllers\Api\UserCollectionController;
use Illuminate\Support\Facades\Route;

Route::post('register', [AuthController::class, 'register']);
Route::post('login', [AuthController::class, 'login']);
Route::get('media', [MediaController::class, 'index']);
Route::get('media/{media}', [MediaController::class, 'show']);

Route::get('users', [UserCollectionController::class, 'index']);
Route::get('users/{user}/collection', [UserCollectionController::class, 'show']);
Route::post('users/{user}/collection/{media}', [UserCollectionController::class, 'store']);
Route::delete('users/{user}/collection/{media}', [UserCollectionController::class, 'destroy']);

Route::middleware('auth.jwt')->group(function (): void {
    Route::get('me', [AuthController::class, 'me']);
    Route::post('logout', [AuthController::class, 'logout']);
});

Route::middleware(['auth.jwt', 'role:creator'])->group(function (): void {
    Route::post('media', [MediaController::class, 'store']);
    Route::match(['put', 'patch'], 'media/{media}', [MediaController::class, 'update']);
    Route::delete('media/{media}', [MediaController::class, 'destroy']);

    Route::apiResource('creator/media', CreatorStudioController::class)
        ->parameters(['media' => 'media']);
    Route::post('creator/media/{media}/image', [MediaImageController::class, 'store']);
});
