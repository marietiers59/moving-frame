<?php

use App\Models\Oeuvre;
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

// Bug #49 : supprimer une salle qui contient des œuvres provoquait une erreur 500.

test('supprimer une salle garde ses œuvres, sans salle ni coordonnées', function () {
    $admin = User::factory()->create(['role' => Role::ADMIN->value, 'password' => 'password']);
    $salle = Salle::factory()->create(['user_id' => $this->createur->id, 'entree' => false]);
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $salle->id, 'coord_x' => 120, 'coord_y' => 40]);

    $this->actingAs($admin)->delete(route('salles.destroy', $salle))
        ->assertRedirect(route('salles.index'));

    expect(Salle::find($salle->id))->toBeNull();
    $oeuvre->refresh();
    expect($oeuvre->salle_id)->toBeNull()
        ->and($oeuvre->coord_x)->toBeNull()
        ->and($oeuvre->coord_y)->toBeNull();
});

test('la fiche et la recherche affichent une œuvre sans salle', function () {
    $salle = Salle::factory()->create(['user_id' => $this->createur->id, 'entree' => false]);
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $salle->id, 'nom' => 'Orpheline']);
    $salle->delete();

    $this->get(route('oeuvres.show', $oeuvre))
        ->assertOk()
        ->assertSee('Orpheline')
        ->assertDontSee('Retour à la salle');

    $this->get(route('oeuvres.index'))
        ->assertOk()
        ->assertSee('Orpheline');
});

test("la salle d'entrée ou une salle du parcours reste protégée", function () {
    $admin = User::factory()->create(['role' => Role::ADMIN->value, 'password' => 'password']);
    $entree = Salle::factory()->create(['user_id' => $this->createur->id, 'entree' => true]);

    $this->actingAs($admin)->delete(route('salles.destroy', $entree))
        ->assertSessionHasErrors('salle');

    expect(Salle::find($entree->id))->not->toBeNull();
});
