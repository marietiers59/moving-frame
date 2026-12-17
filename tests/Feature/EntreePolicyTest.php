<?php

use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    // SalleFactory fabrique sinon un créateur avec un mot de passe déjà haché
    $this->createur = User::factory()->create(['password' => 'password']);
});

// Bug #48 : SallePolicy::entree() renvoyait toujours true.

test("un visiteur connecté ne peut pas choisir la salle d'entrée", function () {
    $visiteur = User::factory()->create(['role' => Role::USER->value, 'password' => 'password']);
    $salle = Salle::factory()->create(['user_id' => $this->createur->id, 'entree' => false]);

    $this->actingAs($visiteur)->patch(route('salles.entree', $salle))->assertForbidden();

    expect($salle->fresh()->entree)->toBeFalse();
});

test("l'admin et les commissaires peuvent choisir la salle d'entrée", function (Role $role) {
    $membre = User::factory()->create(['role' => $role->value, 'password' => 'password']);
    $ancienne = Salle::factory()->create(['user_id' => $this->createur->id, 'entree' => true]);
    $salle = Salle::factory()->create(['user_id' => $this->createur->id, 'entree' => false]);

    $this->actingAs($membre)->patch(route('salles.entree', $salle))
        ->assertRedirect(route('salles.index'));

    expect($salle->fresh()->entree)->toBeTrue()
        ->and($ancienne->fresh()->entree)->toBeFalse();
})->with([Role::ADMIN, Role::COMMISSAIRE]);
