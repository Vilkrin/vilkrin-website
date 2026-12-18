<?php

use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::view('/about', 'about')->name('about');

Route::view('/blog', 'blog')->name('blog');

Route::view('/gallery', 'gallery')->name('gallery');

Route::view('/games', 'games')->name('games');

Route::view('/contact', 'contact')->name('contact');
