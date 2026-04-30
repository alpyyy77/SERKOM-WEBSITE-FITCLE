<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('home');
})->name('home');

Route::get('/articles', function () {
    return view('articles');
})->name('articles');

Route::get('/news', function () {
    return view('news');
})->name('news');

Route::get('/novel', function () {
    return view('novel');
})->name('novel');

Route::get('/writer', function () {
    return view('writer');
})->name('writer');

Route::get('/test-images', function () {
    return view('test_images');
});
