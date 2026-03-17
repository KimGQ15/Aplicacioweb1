<?php

use Illuminate\Support\Facades\Route;

/*Route::view('/', 'welcome')->name('home');

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});*/
Route::get('/', function(){
    return view('main');
});

Route::get('/main', function () {
    return view('main');
});

Route::get('/books', function () {
    return view('books');
});

Route::get('/authors', function () {
    return view('authors');
});

Route::get('/publishers', function () {
    return view('publishers');
});

require __DIR__.'/settings.php';
