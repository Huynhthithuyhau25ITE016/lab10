
<?php

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('pages.home');
});

Route::get('/product', function () {
    return view('pages.product');
});

Route::get('/news', function () {
    return view('pages.news');
});

Route::get('/contact', function () {
    return view('pages.contact');
});

Route::get('/admin', [App\Http\Controllers\AdminController::class, 'index']);

Route::get('/dashboard', [App\Http\Controllers\AdminController::class, 'show_dashboard']);