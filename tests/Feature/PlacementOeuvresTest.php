<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Ticket #29 : le commissaire ou l'admin place une œuvre sur le plan par glisser-déposer (coord_x, coord_y).

beforeEach(function () {
    $this->withoutVite();
    $this->commissaire = User::factory()->create(['password' => 'password', 'role' => Role::COMMISSAIRE->value]);
    $this->salle = Salle::factory()->create(['user_id' => $this->commissaire->id, 'editable' => true]);
    $this->oeuvre = Oeuvre::factory()->for($this->salle)->create(['nom' => 'Fantasmagorie']);
});

test('le commissaire de la salle voit la page de placement avec ses œuvres', function () {
    $this->actingAs($this->commissaire)
        ->get(route('salles.placement', $this->salle))
        ->assertOk()
        ->assertSee('placementOeuvres(', false)
        ->assertSee('Fantasmagorie')
        ->assertSee('@drop="lacher($event)"', false)
        ->assertSee('draggable="true"', false)
        ->assertDontSee('style=', false);
});

test('la liste des salles propose le lien de placement au commissaire', function () {
    $this->actingAs($this->commissaire)
        ->get(route('salles.index'))
        ->assertSee(route('salles.placement', $this->salle), false);
});

test('le commissaire enregistre la position d\'une œuvre en JSON', function () {
    $this->actingAs($this->commissaire)
        ->patchJson(route('oeuvres.position', $this->oeuvre), ['coord_x' => 120, 'coord_y' => 45])
        ->assertOk()
        ->assertJson(['id' => $this->oeuvre->id, 'coord_x' => 120, 'coord_y' => 45]);

    expect($this->oeuvre->refresh())
        ->coord_x->toBe(120)
        ->coord_y->toBe(45);
});

test('l\'admin peut placer une œuvre de n\'importe quelle salle', function () {
    $admin = User::factory()->create(['password' => 'password', 'role' => Role::ADMIN->value]);

    $this->actingAs($admin)
        ->patchJson(route('oeuvres.position', $this->oeuvre), ['coord_x' => 10, 'coord_y' => 20])
        ->assertOk();
});

test('un visiteur ou un autre commissaire ne peut pas déplacer l\'œuvre', function () {
    $visiteur = User::factory()->create(['password' => 'password']);
    $autre = User::factory()->create(['password' => 'password', 'role' => Role::COMMISSAIRE->value]);

    $this->actingAs($visiteur)->patchJson(route('oeuvres.position', $this->oeuvre), ['coord_x' => 1, 'coord_y' => 1])->assertForbidden();
    $this->actingAs($autre)->patchJson(route('oeuvres.position', $this->oeuvre), ['coord_x' => 1, 'coord_y' => 1])->assertForbidden();
    $this->actingAs($autre)->get(route('salles.placement', $this->salle))->assertForbidden();
});

test('une salle verrouillée ne peut plus être réarrangée par son commissaire', function () {
    $this->salle->update(['editable' => false]);

    $this->actingAs($this->commissaire)
        ->patchJson(route('oeuvres.position', $this->oeuvre), ['coord_x' => 1, 'coord_y' => 1])
        ->assertForbidden();
});

test('un invité est renvoyé vers la connexion', function () {
    $this->get(route('salles.placement', $this->salle))->assertRedirect(route('login'));
    $this->patchJson(route('oeuvres.position', $this->oeuvre), ['coord_x' => 1, 'coord_y' => 1])->assertUnauthorized();
});

test('les coordonnées doivent être des entiers positifs', function () {
    $this->actingAs($this->commissaire)
        ->patchJson(route('oeuvres.position', $this->oeuvre), ['coord_x' => -5, 'coord_y' => 'haut'])
        ->assertUnprocessable()
        ->assertJsonValidationErrors(['coord_x', 'coord_y']);
});
