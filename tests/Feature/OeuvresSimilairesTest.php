<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Ticket #28 : œuvres similaires (même thème et/ou tags communs) sur la page d'une œuvre.

beforeEach(function () {
    $this->withoutVite();
    $commissaire = User::factory()->create(['password' => 'password']);

    $this->salle2D = Salle::factory()->create(['theme' => 'Animation 2D', 'user_id' => $commissaire->id]);
    $autreSalle2D = Salle::factory()->create(['theme' => 'Animation 2D', 'user_id' => $commissaire->id]);
    $salleIA = Salle::factory()->create(['theme' => 'Animation générative', 'user_id' => $commissaire->id]);

    $pixel = Tag::factory()->create(['intitule' => 'pixel']);
    $boucle = Tag::factory()->create(['intitule' => 'boucle']);
    $muet = Tag::factory()->create(['intitule' => 'muet']);

    $this->reference = Oeuvre::factory()->for($this->salle2D)->create(['nom' => 'Référence']);
    $this->reference->tags()->attach([$pixel->id, $boucle->id]);

    // Deux tags communs, autre thème
    $this->deuxTags = Oeuvre::factory()->for($salleIA)->create(['nom' => 'Deux tags']);
    $this->deuxTags->tags()->attach([$pixel->id, $boucle->id]);

    // Un tag commun et même thème
    $this->unTagMemeTheme = Oeuvre::factory()->for($autreSalle2D)->create(['nom' => 'Un tag même thème']);
    $this->unTagMemeTheme->tags()->attach($pixel->id);

    // Un tag commun, autre thème
    $this->unTag = Oeuvre::factory()->for($salleIA)->create(['nom' => 'Un tag']);
    $this->unTag->tags()->attach($boucle->id);

    // Même thème seulement
    $this->memeTheme = Oeuvre::factory()->for($autreSalle2D)->create(['nom' => 'Même thème']);

    // Rien en commun
    $this->etrangere = Oeuvre::factory()->for($salleIA)->create(['nom' => 'Étrangère']);
    $this->etrangere->tags()->attach($muet->id);
});

test('les œuvres similaires sont classées par tags communs, puis par thème', function () {
    $noms = $this->reference->similaires(10)->pluck('nom')->all();

    expect($noms)->toBe(['Deux tags', 'Un tag même thème', 'Un tag', 'Même thème']);
});

test('l\'œuvre elle-même et les œuvres sans point commun sont exclues', function () {
    $ids = $this->reference->similaires(10)->pluck('id');

    expect($ids)->not->toContain($this->reference->id)
        ->and($ids)->not->toContain($this->etrangere->id);
});

test('les œuvres non validées ne sont pas proposées', function () {
    $this->deuxTags->forceFill(['valide' => false])->save();

    expect($this->reference->similaires(10)->pluck('id'))->not->toContain($this->deuxTags->id);
});

test('le nombre d\'œuvres proposées est limité', function () {
    expect($this->reference->similaires(2))->toHaveCount(2);
});

test('la page de l\'œuvre affiche les œuvres similaires avec un lien', function () {
    $this->get(route('oeuvres.show', $this->reference))
        ->assertOk()
        ->assertSee('Œuvres similaires')
        ->assertSee(route('oeuvres.show', $this->deuxTags), false)
        ->assertSee('2 tags communs')
        ->assertDontSee('Étrangère');
});

test('une œuvre sans point commun affiche un message', function () {
    // Seule de son thème et sans tag : aucune autre œuvre ne lui ressemble
    $salleSeule = Salle::factory()->create(['theme' => 'Rotoscopie', 'user_id' => $this->salle2D->user_id]);
    $isolee = Oeuvre::factory()->for($salleSeule)->create(['nom' => 'Isolée']);

    $this->get(route('oeuvres.show', $isolee))
        ->assertOk()
        ->assertSee('Aucune œuvre similaire pour le moment.');
});
