<?php

use App\Http\Controllers\Creatorcontroller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Frontendcontroller;
use App\Http\Controllers\Usercontroller;

Route::post('register', [Frontendcontroller::class, 'register'])->name('resgister');
Route::post('login', [Frontendcontroller::class, 'login'])->name('login');
Route::post('/logout', [Frontendcontroller::class, 'logout'])->middleware('auth:sanctum');
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/videos-store', [Creatorcontroller::class, 'store']);
    Route::post('/videos/{video}/like', [Creatorcontroller::class, 'toggleLike']);
    Route::post('/videos/{id}/bookmark', [Creatorcontroller::class, 'toggleBookmark']);
    Route::post('/comments/{comment}/like', [Creatorcontroller::class, 'toggleLikeComment']);
    Route::post('/videos/{video}/comment', [Creatorcontroller::class, 'storeComment']);
    Route::post('/videos/{video}/share', [Creatorcontroller::class, 'share']);
    Route::post('/users/{user}/follow', [Usercontroller::class, 'followToggle']);
});

Route::get('/videos/random', [Creatorcontroller::class, 'randomVideos']);

Route::get('/videos/{video}/comments', [Creatorcontroller::class, 'allComment']);
Route::get('/users/following', [Usercontroller::class, 'followingList']);
Route::get('/videos/search', [Creatorcontroller::class, 'searchVideos']);




