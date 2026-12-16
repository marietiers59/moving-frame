<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Vite;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    $this->createur = User::factory()->create(['password' => 'password']);
});

test("chaque œuvre de la visite mène à sa page", function () {
    $salle = Salle::factory()->create(['user_id' => $this->createur->id]);
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $salle->id]);

    $this->get(route('salles.show', $salle))
        ->assertOk()
        ->assertSee(str_replace('/', '\/', route('oeuvres.show', $oeuvre)), false);
});

test("au-delà de 5 salles, les tickets reprennent au premier", function () {
    // Sans manifeste Vite, asset() renvoie une chaîne vide : on lui fait renvoyer le chemin demandé
    Vite::partialMock()->shouldReceive('asset')->andReturnUsing(fn ($chemin) => '/' . $chemin);
    $salles = Salle::factory(6)->create(['user_id' => $this->createur->id]);

    $this->get(route('salles.show', $salles->first()))
        ->assertOk()
        ->assertSee('Salle 6 : ' . e($salles->last()->nom), false)
        ->assertSee('tickets/salle-1.png')
        ->assertDontSee('tickets/salle-6.png');
});
