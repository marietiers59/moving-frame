<?php

use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test("l'accueil propose de rejouer l'intro, avec une info-bulle", function () {
    $this->get(route('accueil'))
        ->assertOk()
        ->assertSee('href="'.route('entree').'"', false)
        ->assertSee("Rejouer l'intro", false)
        ->assertSee("title=\"Cliquer ici pour rejouer l'animation vidéo d'introduction.\"", false);
});
