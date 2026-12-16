<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Ticket #27 : recherche et filtrage des œuvres par mot-clé, thème, auteur et tag.

beforeEach(function () {
    $this->withoutVite();

    // On donne nous-mêmes le propriétaire des salles, avec un mot de passe en clair
    // (le hash tout fait de UserFactory est refusé en test, BCRYPT_ROUNDS=4).
    $commissaire = User::factory()->create(['password' => 'password']);

    $salle2D = Salle::factory()->create(['theme' => 'Animation 2D', 'user_id' => $commissaire->id]);
    $salleIA = Salle::factory()->create(['theme' => 'Animation générative', 'user_id' => $commissaire->id]);

    $this->tagPixel = Tag::factory()->create(['intitule' => 'pixel art']);

    Oeuvre::factory()->for($salle2D)->create([
        'nom' => 'Le petit chat', 'auteur' => 'Émile Cohl', 'description' => 'Un dessin animé.',
    ])->tags()->attach($this->tagPixel);

    Oeuvre::factory()->for($salle2D)->create([
        'nom' => 'Fantasmagorie', 'auteur' => 'Émile Cohl', 'description' => 'Le premier dessin animé.',
    ]);

    Oeuvre::factory()->for($salleIA)->create([
        'nom' => 'Rêve de réseau', 'auteur' => 'Studio Neurone', 'description' => 'Une vidéo générée.',
    ])->tags()->attach($this->tagPixel);
});

test('la page de recherche liste toutes les œuvres sans filtre', function () {
    $this->get(route('oeuvres.index'))
        ->assertOk()
        ->assertSee('Le petit chat')
        ->assertSee('Fantasmagorie')
        ->assertSee('Rêve de réseau');
});

test('on filtre par mot-clé dans le nom ou la description', function () {
    $this->get(route('oeuvres.index', ['q' => 'chat']))
        ->assertSee('Le petit chat')
        ->assertDontSee('Fantasmagorie')
        ->assertDontSee('Rêve de réseau');

    $this->get(route('oeuvres.index', ['q' => 'générée']))
        ->assertSee('Rêve de réseau')
        ->assertDontSee('Le petit chat');
});

test('on filtre par thème (celui de la salle)', function () {
    $this->get(route('oeuvres.index', ['theme' => 'Animation générative']))
        ->assertSee('Rêve de réseau')
        ->assertDontSee('Le petit chat')
        ->assertDontSee('Fantasmagorie');
});

test('on filtre par auteur, même avec une partie du nom', function () {
    $this->get(route('oeuvres.index', ['auteur' => 'Cohl']))
        ->assertSee('Le petit chat')
        ->assertSee('Fantasmagorie')
        ->assertDontSee('Rêve de réseau');
});

test('on filtre par tag', function () {
    $this->get(route('oeuvres.index', ['tag' => $this->tagPixel->id]))
        ->assertSee('Le petit chat')
        ->assertSee('Rêve de réseau')
        ->assertDontSee('Fantasmagorie');
});

test('les filtres se combinent', function () {
    $this->get(route('oeuvres.index', ['auteur' => 'Cohl', 'tag' => $this->tagPixel->id]))
        ->assertSee('Le petit chat')
        ->assertDontSee('Fantasmagorie')
        ->assertDontSee('Rêve de réseau');
});

test('un message s’affiche quand rien ne correspond', function () {
    $this->get(route('oeuvres.index', ['q' => 'introuvable']))
        ->assertOk()
        ->assertSee('Aucune œuvre ne correspond');
});

test('les œuvres non validées ne sortent pas dans la recherche', function () {
    Oeuvre::factory()->for(Salle::first())->create(['nom' => 'Brouillon caché', 'valide' => false]);

    $this->get(route('oeuvres.index'))->assertDontSee('Brouillon caché');
});

test('un tag inexistant est refusé', function () {
    $this->get(route('oeuvres.index', ['tag' => 9999]))->assertSessionHasErrors('tag');
});

test('la pagination garde les filtres dans ses liens', function () {
    Oeuvre::factory()->count(15)->for(Salle::first())->create(['auteur' => 'Émile Cohl']);

    $this->get(route('oeuvres.index', ['auteur' => 'Cohl']))
        ->assertOk()
        ->assertSee('auteur=Cohl&amp;page=2', false);
});
