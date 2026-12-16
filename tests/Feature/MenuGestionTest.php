<?php

use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

// Bug #51 : aucun lien du menu ne menait à /salles ni à /tags.

test("l'admin voit les liens de gestion des salles et des tags", function () {
    $admin = User::factory()->create(['role' => Role::ADMIN->value, 'password' => 'password']);

    $this->actingAs($admin)->get(route('oeuvres.index'))
        ->assertOk()
        ->assertSee('href="'.route('salles.index').'"', false)
        ->assertSee('href="'.route('tags.index').'"', false);
});

test('un commissaire voit la gestion des salles mais pas celle des tags', function () {
    $commissaire = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);

    $this->actingAs($commissaire)->get(route('oeuvres.index'))
        ->assertOk()
        ->assertSee('href="'.route('salles.index').'"', false)
        ->assertDontSee('href="'.route('tags.index').'"', false);
});

test('un visiteur, connecté ou non, ne voit aucun lien de gestion', function () {
    $visiteur = User::factory()->create(['role' => Role::USER->value, 'password' => 'password']);

    $this->actingAs($visiteur)->get(route('oeuvres.index'))
        ->assertOk()
        ->assertDontSee('href="'.route('salles.index').'"', false)
        ->assertDontSee('href="'.route('tags.index').'"', false);

    auth()->logout();

    $this->get(route('oeuvres.index'))
        ->assertOk()
        ->assertDontSee('href="'.route('salles.index').'"', false)
        ->assertDontSee('href="'.route('tags.index').'"', false);
});
