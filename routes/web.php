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


Route::middleware(['auth'])->group(function () {
    Route::get('/salles', [SalleController::class, 'index'])->name('salles.index');
    Route::get('/salles/create', [SalleController::class, 'create'])->name('salles.create');
    Route::post('/salles', [SalleController::class, 'store'])->name('salles.store');
    Route::get('/salles/{salle}/edit', [SalleController::class, 'edit'])->name('salles.edit');
    Route::put('/salles/{salle}', [SalleController::class, 'update'])->name('salles.update');
    Route::delete('/salles/{salle}', [SalleController::class, 'destroy'])->name('salles.destroy');
});

Route::get('/salles/{salle}', [SalleController::class, 'show'])->name("salles.show");

Route::get('/visite', [SalleController::class, 'visite'])->name("salles.visite");

Route::middleware('auth')->group(function () {
    Route::get('/salles/{salle}/parcours', [ParcoursController::class, 'edit'])->name('parcours.edit');
    Route::put('/salles/{salle}/parcours', [ParcoursController::class, 'update'])->name('parcours.update');
});

