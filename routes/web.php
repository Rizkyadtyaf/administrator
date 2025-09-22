<?php

use Illuminate\Support\Facades\Route;

// Login route - hardcode redirect ke dashboard
Route::get('/login', function () {
    return view('pages.auth.login');
})->name('login');

// Redirect root ke login
Route::get('/', function () {
    return redirect()->route('login');
});

// Dashboard route
Route::get('/dashboard', function () {
    return view('pages.dashboard.dashboard');
})->name('dashboard');

// Kelola Pengguna route
Route::get('/kelola-pengguna', function () {
    return view('pages.kelola-pengguna.kelola-pengguna');
})->name('kelola-pengguna');

Route::get('/pengaturan', function () {
    return view('pages.pengaturan.pengaturan');
})->name('pengaturan');

Route::get('/kelola-report', function () {
    return view('pages.kelola-report.kelola-report');
})->name('kelola-report');

// Kelola Response route
Route::get('/kelola-response', function () {
    return view('pages.kelola-response.kelola-response');
})->name('kelola-response');