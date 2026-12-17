<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Exposer une œuvre dans une salle, ou l'en retirer (#21).

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->create(['role' => Role::ADMIN->value, 'password' => 'password']);
    $this->commissaire = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);
    $this->visiteur = User::factory()->create(['password' => 'password']);
    $this->salle = Salle::factory()->create(['user_id' => $this->commissaire->id, 'editable' => true]);
});

test('le commissaire expose une œuvre sans salle dans sa salle', function () {
    $oeuvre = Oeuvre::factory()->create(['salle_id' => null, 'coord_x' => null, 'coord_y' => null]);

    $this->actingAs($this->commissaire)->get(route('oeuvres.show', $oeuvre))
        ->assertOk()
        ->assertSee(route('oeuvres.expose', $oeuvre));

    $this->actingAs($this->commissaire)->post(route('oeuvres.expose', $oeuvre), [
        'salle_id' => $this->salle->id, 'coord_x' => 15, 'coord_y' => 30,
    ])->assertRedirect(route('salles.show', $this->salle));

    $oeuvre->refresh();
    expect($oeuvre->salle_id)->toBe($this->salle->id)
        ->and($oeuvre->coord_x)->toBe(15)
        ->and($oeuvre->coord_y)->toBe(30);
});

test("un commissaire ne peut pas exposer dans la salle d'un autre", function () {
    $autre = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);
    $oeuvre = Oeuvre::factory()->create(['salle_id' => null]);

    $this->actingAs($autre)->post(route('oeuvres.expose', $oeuvre), [
        'salle_id' => $this->salle->id, 'coord_x' => 0, 'coord_y' => 0,
    ])->assertForbidden();

    expect($oeuvre->refresh()->salle_id)->toBeNull();
});

test('une œuvre déjà exposée ne change pas de salle', function () {
    $autreSalle = Salle::factory()->create(['user_id' => $this->commissaire->id]);
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $autreSalle->id]);

    $this->actingAs($this->admin)->post(route('oeuvres.expose', $oeuvre), [
        'salle_id' => $this->salle->id, 'coord_x' => 0, 'coord_y' => 0,
    ])->assertSessionHasErrors('salle_id');

    expect($oeuvre->refresh()->salle_id)->toBe($autreSalle->id);
});

test('le commissaire retire une œuvre de sa salle', function () {
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $this->salle->id, 'coord_x' => 5, 'coord_y' => 5]);

    $this->actingAs($this->commissaire)->patch(route('oeuvres.retirer', $oeuvre))
        ->assertRedirect(route('salles.show', $this->salle));

    $oeuvre->refresh();
    expect($oeuvre->salle_id)->toBeNull()
        ->and($oeuvre->coord_x)->toBeNull();
});

test('un visiteur ne peut ni exposer ni retirer, et ne voit aucun des deux formulaires', function () {
    $exposee = Oeuvre::factory()->create(['salle_id' => $this->salle->id]);
    $libre = Oeuvre::factory()->create(['salle_id' => null]);

    $this->actingAs($this->visiteur)->get(route('oeuvres.show', $exposee))
        ->assertOk()->assertDontSee(route('oeuvres.retirer', $exposee));
    $this->actingAs($this->visiteur)->get(route('oeuvres.show', $libre))
        ->assertOk()->assertDontSee(route('oeuvres.expose', $libre));

    $this->actingAs($this->visiteur)->patch(route('oeuvres.retirer', $exposee))->assertForbidden();
    $this->actingAs($this->visiteur)->post(route('oeuvres.expose', $libre), [
        'salle_id' => $this->salle->id, 'coord_x' => 0, 'coord_y' => 0,
    ])->assertForbidden();
});
