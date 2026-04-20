<?php

use Illuminate\Support\Facades\Route;

/* Welcome */
Route::get('/', function () {
    return view('welcome');
});

/* Dashboard */
Route::get('/dashboard', function () {
    return view('dashboard');
});

/* Companies */
Route::get('/companies', function () {
    return view('companies');
});

/* Investors */
Route::get('/investors', function () {
    return view('investors');
});

/* Trades */
Route::get('/trades', function () {
    return view('trades');
});

/* Reports */
Route::get('/reports', function () {
    return view('reports');
});

/* Stocks */
Route::get('/stocks', function () {
    return view('stocks');
});

/* Logout (frontend only simulation) */
Route::get('/logout', function () {
    return redirect('/');
});