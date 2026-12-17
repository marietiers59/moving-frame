<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// #47 : l'accueil lit la table salles (menu des salles) et charge les fichiers Vite.
// En test, on crée donc les tables (RefreshDatabase) et on se passe du build Vite.
test("la page d'entrée s'affiche en premier et mène à la visite", function () {
    $this->withoutVite();

    $this->get('/')->assertOk()->assertSee('Entrer dans le musée')->assertSee(route('salles.visite'));
});

test("la page d'accueil s'affiche", function () {
    $this->withoutVite();

    $this->get('/accueil')->assertOk();
});
