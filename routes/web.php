<?php

use App\Http\Controllers\OeuvreController;
use App\Http\Controllers\ParcoursController;
use App\Http\Controllers\PlacementController;
use App\Http\Controllers\ProfilController;
use App\Http\Controllers\SalleController;
use App\Http\Controllers\TagController;
use App\Http\Controllers\CommentaireController;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Support\Facades\Route;


// Page d'entrée (#55) : les salles servent à précharger la visite pendant la vidéo du logo
Route::get('/', function () {
    $salles = Salle::with(['oeuvres' => fn ($requete) => $requete->where('valide', true)->orderBy('id')])
        ->orderByDesc('entree')
        ->get();

    return view('entree', ['salles' => $salles]);
})->name("entree");

Route::get('/accueil', function () {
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
})->middleware('auth')->name("home");


Route::middleware(['auth'])->group(function () {
    Route::get('/salles', [SalleController::class, 'index'])->name('salles.index');
    Route::patch('salles/{salle}/entree', [SalleController::class, 'entree'])->name('salles.entree');
    Route::get('/salles/create', [SalleController::class, 'create'])->name('salles.create');
    Route::post('/salles', [SalleController::class, 'store'])->name('salles.store');
    Route::get('/salles/{salle}/edit', [SalleController::class, 'edit'])->name('salles.edit');
    Route::put('/salles/{salle}', [SalleController::class, 'update'])->name('salles.update');
    Route::delete('/salles/{salle}', [SalleController::class, 'destroy'])->name('salles.destroy');
    Route::post('/oeuvres/{oeuvre}/avis', [OeuvreController::class, 'avis'])->name('oeuvres.avis');
    Route::post('/oeuvres/{oeuvre}/commentaires', [CommentaireController::class, 'store'])->name('commentaires.store');
    Route::get('/commentaires/{commentaire}/edit', [CommentaireController::class, 'edit'])->name('commentaires.edit');
    Route::put('/commentaires/{commentaire}', [CommentaireController::class, 'update'])->name('commentaires.update');
    Route::delete('/commentaires/{commentaire}', [CommentaireController::class, 'destroy'])->name('commentaires.destroy');
    Route::get('/profil', [ProfilController::class, 'show'])->name('profil.show');
    Route::put('/profil', [ProfilController::class, 'update'])->name('profil.update');
});

Route::get('/salles/{salle}', [SalleController::class, 'show'])->name("salles.show");

Route::get('/visite', [SalleController::class, 'visite'])->name("salles.visite");

// Recherche et filtrage des œuvres (#27) : à déclarer avant /oeuvres/{oeuvre}
Route::get('/oeuvres', [OeuvreController::class, 'index'])->name('oeuvres.index');

Route::middleware(['auth'])->group(function () {
    Route::get('/oeuvres/create', [OeuvreController::class, 'create'])->name('oeuvres.create');
    Route::post('/oeuvres', [OeuvreController::class, 'store'])->name('oeuvres.store');
    Route::get('/oeuvres/{oeuvre}/edit', [OeuvreController::class, 'edit'])->name('oeuvres.edit');
    Route::put('/oeuvres/{oeuvre}', [OeuvreController::class, 'update'])->name('oeuvres.update');
    Route::delete('/oeuvres/{oeuvre}', [OeuvreController::class, 'destroy'])->name('oeuvres.destroy');
    Route::post('/oeuvres/{oeuvre}/exposer', [OeuvreController::class, 'expose'])->name('oeuvres.expose');
    Route::patch('/oeuvres/{oeuvre}/retirer', [OeuvreController::class, 'retirer'])->name('oeuvres.retirer');
});


Route::get('/oeuvres/{oeuvre}', [OeuvreController::class, 'show'])->name('oeuvres.show');
Route::middleware('auth')->group(function () {
    Route::get('/salles/{salle}/parcours', [ParcoursController::class, 'edit'])->name('parcours.edit');
    Route::put('/salles/{salle}/parcours', [ParcoursController::class, 'update'])->name('parcours.update');
    // Placement des œuvres sur le plan par glisser-déposer (#29)
    Route::get('/salles/{salle}/placement', [PlacementController::class, 'edit'])->name('salles.placement');
    Route::patch('/oeuvres/{oeuvre}/position', [PlacementController::class, 'update'])->name('oeuvres.position');
});


Route::patch('/salles/{salle}/verrouillage', [SalleController::class, 'verrouiller'])
    ->name('salles.verrouiller')
    ->middleware('auth');

// Gestion des tags (#23) : réservée à l'admin (voir TagPolicy)
Route::resource('tags', TagController::class)
    ->except(['show'])
    ->middleware('auth');
