<?php

use App\Models\Commentaire;
use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Ticket #30 : statistiques d'une œuvre (note moyenne, likes et dislikes).

beforeEach(function () {
    $this->withoutVite();
    $commissaire = User::factory()->create(['password' => 'password']);
    $salle = Salle::factory()->create(['user_id' => $commissaire->id]);
    $this->oeuvre = Oeuvre::factory()->for($salle)->create();
});

function commenter(Oeuvre $oeuvre, int $note): void {
    Commentaire::factory()->create([
        'oeuvre_id' => $oeuvre->id,
        'user_id' => User::factory()->create(['password' => 'password'])->id,
        'note' => $note,
    ]);
}

test('sans commentaire, il n\'y a pas de note moyenne', function () {
    expect($this->oeuvre->noteMoyenne())->toBeNull();

    $this->get(route('oeuvres.show', $this->oeuvre))
        ->assertOk()
        ->assertSee('Pas encore de note.');
});

test('la note moyenne est la moyenne des notes des commentaires, à une décimale', function () {
    commenter($this->oeuvre, 4);
    commenter($this->oeuvre, 5);
    commenter($this->oeuvre, 2);

    expect($this->oeuvre->noteMoyenne())->toBe(3.7);

    $this->get(route('oeuvres.show', $this->oeuvre))
        ->assertOk()
        ->assertSee('<data value="3.7">3,7</data>/5', false)
        ->assertSee('(3 notes)');
});

test('les commentaires des autres œuvres ne comptent pas', function () {
    $autre = Oeuvre::factory()->for($this->oeuvre->salle)->create();
    commenter($autre, 0);
    commenter($this->oeuvre, 4);

    expect($this->oeuvre->noteMoyenne())->toBe(4.0);
});

test('la page compte séparément les likes et les dislikes', function () {
    $fans = User::factory()->count(3)->create(['password' => 'password']);
    $critique = User::factory()->create(['password' => 'password']);
    foreach ($fans as $fan) {
        $this->oeuvre->likes()->attach($fan->id, ['avis' => true]);
    }
    $this->oeuvre->likes()->attach($critique->id, ['avis' => false]);

    $this->get(route('oeuvres.show', $this->oeuvre))
        ->assertOk()
        ->assertSee('3 likes')
        ->assertSee('1 dislike');
});
