<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');
Route::view('/login', 'auth.login')->name('login');
Route::view('/register', 'auth.register')->name('register');
Route::view('/creator-studio', 'creator-studio')->name('creator.studio');
Route::view('/creator-studio/create', 'creator-studio-create')->name('creator.studio.create');
