<?php

use App\Http\Controllers\Frontendcontroller;
use App\Http\Controllers\Usercontroller;
use Illuminate\Support\Facades\Route;


Route::get('/',[Frontendcontroller::class,'index'])->name('home');
Route::get('/explore',[Frontendcontroller::class,'explore'])->name('explore');
Route::get('/following',[Frontendcontroller::class,'following'])->name('following');
Route::get('/profile/{id}',[Frontendcontroller::class,'user_profile'])->name('user_profile');
Route::get('/like/{id}',[Frontendcontroller::class,'toggleLike'])->name('togglelike');
Route::get('/search-feed', [Frontendcontroller::class, 'searchFeedPage'])->name('search.feed');

