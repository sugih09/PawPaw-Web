<?php


use Illuminate\Support\Facades\Route;


Route::get('/', function () {
return view('landing');
});

Route::get('/auth', function () {
return view('auth');
});

Route::get('/login', function () {
return view('login');
});

Route::get('/register', function () {
    return view('register');
})->name('register');


Route::get('/dashboard', function () {
return view('dashboard');
})->name('dashboard');


Route::get('/grooming', function () {
return view('grooming');
})->name('grooming');
