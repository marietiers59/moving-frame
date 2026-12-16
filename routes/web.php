<?php

use App\Http\Controllers\SalleController;
use App\Models\User;
use Illuminate\Support\Facades\Route;


Route::get('/', function () {
    return view('welcome');
})->name("accueil");

Route::get('/contact', function () {
    return view('contact');
})->name("contact");

Route::get('/test-vite', function () {
    return view('test-vite');
})->name("test-vite");

Route::get('/home', function () {
    return view('home');
})->name("home");

Route::get('/salles/{salle}', [SalleController::class, 'show'])->name("salles.show");

Route::get('/visite', [SalleController::class, 'visite'])->name("salles.visite");

