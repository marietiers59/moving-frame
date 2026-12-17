<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

// Création (#19), modification (#20) et suppression (#22) d'une œuvre.

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    $this->admin = User::factory()->create(['role' => Role::ADMIN->value, 'password' => 'password']);
    $this->commissaire = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);
    $this->visiteur = User::factory()->create(['password' => 'password']);
    $this->salle = Salle::factory()->create(['user_id' => $this->commissaire->id, 'editable' => true]);
});

function champsOeuvre(array $autres = []): array
{
    return array_merge([
        'nom' => 'Gertie le dinosaure',
        'auteur' => 'Winsor McCay',
        'description' => 'Un des premiers dessins animés.',
        'media' => UploadedFile::fake()->image('gertie.png'),
        'thumbnail' => UploadedFile::fake()->image('gertie-mini.png'),
    ], $autres);
}

test("un visiteur ne peut ni ouvrir ni envoyer le formulaire de création", function () {
    $this->get(route('oeuvres.create'))->assertRedirect(route('login'));
    $this->actingAs($this->visiteur)->get(route('oeuvres.create'))->assertForbidden();
    $this->actingAs($this->visiteur)->post(route('oeuvres.store'), champsOeuvre())->assertForbidden();
    expect(Oeuvre::count())->toBe(0);
});

test("un commissaire crée une œuvre sans salle", function () {
    $this->actingAs($this->commissaire)->get(route('oeuvres.create'))->assertOk();

    $this->actingAs($this->commissaire)->post(route('oeuvres.store'), champsOeuvre())
        ->assertRedirect(route('salles.index'));

    $oeuvre = Oeuvre::sole();
    expect($oeuvre->salle_id)->toBeNull()
        ->and($oeuvre->coord_x)->toBeNull()
        ->and($oeuvre->user_id)->toBe($this->commissaire->id);
    Storage::disk('public')->assertExists($oeuvre->media_url);
    Storage::disk('public')->assertExists($oeuvre->thumbnail_url);
});

test("un commissaire crée une œuvre dans sa salle, avec des coordonnées", function () {
    $this->actingAs($this->commissaire)->post(route('oeuvres.store'), champsOeuvre([
        'salle_id' => $this->salle->id, 'coord_x' => 10, 'coord_y' => 20,
    ]))->assertRedirect();

    $oeuvre = Oeuvre::sole();
    expect($oeuvre->salle_id)->toBe($this->salle->id)
        ->and($oeuvre->coord_x)->toBe(10);
});

test("un commissaire ne peut pas rattacher une œuvre à la salle d'un autre", function () {
    $autre = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);

    $this->actingAs($autre)->post(route('oeuvres.store'), champsOeuvre([
        'salle_id' => $this->salle->id, 'coord_x' => 10, 'coord_y' => 20,
    ]))->assertForbidden();

    expect(Oeuvre::count())->toBe(0);
});

test("le commissaire de la salle modifie l'œuvre et garde l'image si aucune n'est envoyée", function () {
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $this->salle->id]);
    $media = $oeuvre->media_url;

    $this->actingAs($this->commissaire)->get(route('oeuvres.edit', $oeuvre))->assertOk();
    $this->actingAs($this->commissaire)->put(route('oeuvres.update', $oeuvre), [
        'nom' => 'Nouveau nom', 'auteur' => 'Émile Cohl', 'description' => 'Fantasmagorie',
    ])->assertRedirect(route('oeuvres.show', $oeuvre));

    $oeuvre->refresh();
    expect($oeuvre->nom)->toBe('Nouveau nom')->and($oeuvre->media_url)->toBe($media);
});

test("un visiteur ne peut ni modifier ni supprimer une œuvre", function () {
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $this->salle->id]);

    $this->actingAs($this->visiteur)->get(route('oeuvres.edit', $oeuvre))->assertForbidden();
    $this->actingAs($this->visiteur)->delete(route('oeuvres.destroy', $oeuvre))->assertForbidden();
    expect(Oeuvre::find($oeuvre->id))->not->toBeNull();
});

test("le créateur d'une œuvre sans salle peut la modifier et la supprimer, pas un autre commissaire", function () {
    $oeuvre = Oeuvre::factory()->create(['salle_id' => null, 'user_id' => $this->commissaire->id]);
    $autre = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);

    $this->actingAs($autre)->get(route('oeuvres.edit', $oeuvre))->assertForbidden();
    $this->actingAs($this->commissaire)->get(route('oeuvres.edit', $oeuvre))->assertOk();

    $this->actingAs($this->commissaire)->delete(route('oeuvres.destroy', $oeuvre))
        ->assertRedirect(route('oeuvres.index'));
    expect(Oeuvre::find($oeuvre->id))->toBeNull();
});

test("supprimer une œuvre efface ses fichiers et ramène à sa salle", function () {
    Storage::disk('public')->put('oeuvres/a.png', 'a');
    Storage::disk('public')->put('oeuvres/miniatures/a.png', 'a');
    $oeuvre = Oeuvre::factory()->create([
        'salle_id' => $this->salle->id,
        'media_url' => 'oeuvres/a.png',
        'thumbnail_url' => 'oeuvres/miniatures/a.png',
    ]);

    $this->actingAs($this->admin)->delete(route('oeuvres.destroy', $oeuvre))
        ->assertRedirect(route('salles.show', $this->salle));

    expect(Oeuvre::find($oeuvre->id))->toBeNull();
    Storage::disk('public')->assertMissing('oeuvres/a.png');
    Storage::disk('public')->assertMissing('oeuvres/miniatures/a.png');
});

test("la liste des œuvres s'affiche avec une œuvre sans salle", function () {
    Oeuvre::factory()->create(['salle_id' => null]);

    $this->get(route('oeuvres.index'))->assertOk();
});

test("un commissaire peut envoyer une œuvre sonore en mp3", function () {
    $this->actingAs($this->commissaire)->post(route('oeuvres.store'), champsOeuvre([
        'media' => UploadedFile::fake()->create('generique.mp3', 200, 'audio/mpeg'),
    ]))->assertRedirect(route('salles.index'));

    $oeuvre = Oeuvre::sole();
    expect($oeuvre->estAudio())->toBeTrue();
    Storage::disk('public')->assertExists($oeuvre->media_url);
});

test("un fichier qui n'est ni une image, ni une vidéo, ni un son est refusé", function () {
    $this->actingAs($this->commissaire)->post(route('oeuvres.store'), champsOeuvre([
        'media' => UploadedFile::fake()->create('notes.pdf', 50, 'application/pdf'),
    ]))->assertSessionHasErrors('media');

    expect(Oeuvre::count())->toBe(0);
});
