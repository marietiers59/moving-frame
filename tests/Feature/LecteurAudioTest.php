<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Ticket #40 : lecteur audio personnalisé sur la page d'une œuvre sonore.

beforeEach(function () {
    $this->withoutVite();
    $commissaire = User::factory()->create(['password' => 'password']);
    $this->salle = Salle::factory()->create(['user_id' => $commissaire->id]);
});

test('une œuvre sonore affiche le lecteur personnalisé, sans les contrôles natifs', function () {
    $oeuvre = Oeuvre::factory()->for($this->salle)->create([
        'nom' => 'Bande-son de Fantasmagorie',
        'media_url' => 'sons/fantasmagorie.mp3',
    ]);

    $reponse = $this->get(route('oeuvres.show', $oeuvre))->assertOk();

    $reponse->assertSee('class="lecteur-audio"', false)
        ->assertSee('lecteurAudio(', false)
        ->assertSee('fantasmagorie.mp3', false)
        ->assertSee('lecteur-audio__barre', false)
        ->assertSee('lecteur-audio__jauge', false)
        ->assertDontSee(' controls', false);

    foreach (['precedent', 'rembobiner', 'reculer', 'lecture', 'stop', 'avancer', 'suivant', 'aleatoire', 'repetition'] as $bouton) {
        $reponse->assertSee("lecteur-audio__bouton--$bouton", false);
    }
});

test('la liste de lecture regroupe les sons de la salle et démarre sur l\'œuvre ouverte', function () {
    $premier = Oeuvre::factory()->for($this->salle)->create(['nom' => 'Son A', 'media_url' => 'sons/a.mp3']);
    Oeuvre::factory()->for($this->salle)->create(['nom' => 'Image B', 'media_url' => 'images/b.jpg']);
    $second = Oeuvre::factory()->for($this->salle)->create(['nom' => 'Son C', 'media_url' => 'sons/c.ogg']);

    // Thème différent : sinon « Son ailleurs » apparaîtrait dans les œuvres similaires (#28)
    $autreSalle = Salle::factory()->create(['user_id' => $this->salle->user_id, 'theme' => 'Autre thème que ' . $this->salle->theme]);
    Oeuvre::factory()->for($autreSalle)->create(['nom' => 'Son ailleurs', 'media_url' => 'sons/z.mp3']);

    $reponse = $this->get(route('oeuvres.show', $second))->assertOk();

    $reponse->assertSee('lecteur-audio__liste', false)
        ->assertSeeInOrder(['Son A', 'Son C'])
        ->assertDontSee('Son ailleurs')
        ->assertSee(', 1)"', false); // la piste de départ est la 2e (indice 1)

    // La page de l'image n'affiche aucun lecteur
    $this->assertStringNotContainsString('lecteur-audio', $this->get(route('oeuvres.show', $premier->id + 1))->getContent());
});

test('une œuvre image n\'affiche pas de lecteur audio', function () {
    $oeuvre = Oeuvre::factory()->for($this->salle)->create(['media_url' => 'images/oeuvres/oeuvre-1.jpg']);

    $this->get(route('oeuvres.show', $oeuvre))
        ->assertOk()
        ->assertDontSee('lecteur-audio', false);
});

test('estAudio reconnaît les sons d\'après l\'extension', function (string $url, bool $attendu) {
    expect((new Oeuvre)->forceFill(['media_url' => $url])->estAudio())->toBe($attendu);
})->with([
    ['sons/a.mp3', true],
    ['sons/b.OGG', true],
    ['https://exemple.fr/c.wav?v=2', true],
    ['images/d.jpg', false],
    ['videos/e.mp4', false],
]);
