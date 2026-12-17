<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Fonctions retirées par la refonte visuelle puis remises (#54).

beforeEach(function () {
    $this->withoutVite();
    $this->admin = User::factory()->create(['role' => Role::ADMIN->value, 'password' => 'password']);
    $this->visiteur = User::factory()->create(['password' => 'password']);
    $this->salle = Salle::factory()->create(['user_id' => $this->admin->id, 'nom' => 'Animation 2D']);
    $this->oeuvre = Oeuvre::factory()->create(['salle_id' => $this->salle->id]);
});

test("l'administrateur voit les liens pour modifier et supprimer l'œuvre", function () {
    $this->actingAs($this->admin)->get(route('oeuvres.show', $this->oeuvre))
        ->assertOk()
        ->assertSee(route('oeuvres.edit', $this->oeuvre))
        ->assertSee(route('oeuvres.destroy', $this->oeuvre))
        ->assertSee(route('oeuvres.retirer', $this->oeuvre));
});

test("un visiteur ne voit pas les liens de gestion de l'œuvre", function () {
    $this->actingAs($this->visiteur)->get(route('oeuvres.show', $this->oeuvre))
        ->assertOk()
        ->assertDontSee(route('oeuvres.edit', $this->oeuvre))
        ->assertDontSee(route('oeuvres.retirer', $this->oeuvre));
});

test('un visiteur non connecté voit les compteurs de likes et de dislikes', function () {
    $this->oeuvre->likes()->attach($this->visiteur->id, ['avis' => true]);

    $this->get(route('oeuvres.show', $this->oeuvre))
        ->assertOk()
        ->assertSee('1 like')
        ->assertSee('0 dislike');
});

test('la page de la salle a pour titre le nom de la salle et mène aux salles suivantes', function () {
    $suivante = Salle::factory()->create(['user_id' => $this->admin->id, 'nom' => 'Animation 3D']);
    $this->salle->suivantes()->attach($suivante->id);

    $this->get(route('salles.show', $this->salle))
        ->assertOk()
        ->assertSee('<h1 class="visite-barre__salle">Animation 2D</h1>', false)
        ->assertSee(route('salles.show', $suivante))
        ->assertSee('Salle suivante ('.$suivante->id.')');
});
