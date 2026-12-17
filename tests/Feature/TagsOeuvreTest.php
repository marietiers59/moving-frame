<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\Tag;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

// Association de tags existants à une œuvre (#24).

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    $this->commissaire = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);
    $this->salle = Salle::factory()->create(['user_id' => $this->commissaire->id, 'editable' => true]);
    $this->stopMotion = Tag::factory()->create(['intitule' => 'Stop motion']);
    $this->pixar = Tag::factory()->create(['intitule' => 'Pixar']);
    $this->ia = Tag::factory()->create(['intitule' => 'IA']);
});

function champsOeuvreTags(array $autres = []): array
{
    return array_merge([
        'nom' => 'Gertie le dinosaure',
        'auteur' => 'Winsor McCay',
        'description' => 'Un des premiers dessins animés.',
        'media' => UploadedFile::fake()->image('gertie.png'),
        'thumbnail' => UploadedFile::fake()->image('gertie-mini.png'),
    ], $autres);
}

test("les formulaires de création et de modification proposent les tags existants", function () {
    $this->actingAs($this->commissaire)->get(route('oeuvres.create'))
        ->assertOk()
        ->assertSee('name="tags[]"', false)
        ->assertSee('Stop motion')
        ->assertSee('Pixar');

    $oeuvre = Oeuvre::factory()->create(['salle_id' => $this->salle->id]);
    $oeuvre->tags()->attach($this->pixar);

    $this->actingAs($this->commissaire)->get(route('oeuvres.edit', $oeuvre))
        ->assertOk()
        ->assertSee('value="'.$this->pixar->id.'" checked', false)
        ->assertDontSee('value="'.$this->ia->id.'" checked', false);
});

test("une œuvre créée reçoit les tags cochés", function () {
    $this->actingAs($this->commissaire)->post(route('oeuvres.store'), champsOeuvreTags([
        'tags' => [$this->stopMotion->id, $this->ia->id],
    ]))->assertRedirect();

    expect(Oeuvre::sole()->tags->pluck('id')->sort()->values()->all())
        ->toBe(collect([$this->stopMotion->id, $this->ia->id])->sort()->values()->all());
});

test("une œuvre peut être créée sans tag", function () {
    $this->actingAs($this->commissaire)->post(route('oeuvres.store'), champsOeuvreTags())
        ->assertRedirect();

    expect(Oeuvre::sole()->tags)->toHaveCount(0);
});

test("un tag inexistant est refusé", function () {
    $this->actingAs($this->commissaire)->post(route('oeuvres.store'), champsOeuvreTags([
        'tags' => [9999],
    ]))->assertSessionHasErrors('tags.0');

    expect(Oeuvre::count())->toBe(0);
});

test("la modification remplace les tags de l'œuvre", function () {
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $this->salle->id]);
    $oeuvre->tags()->attach([$this->stopMotion->id, $this->pixar->id]);

    $this->actingAs($this->commissaire)->put(route('oeuvres.update', $oeuvre), [
        'nom' => $oeuvre->nom,
        'auteur' => $oeuvre->auteur,
        'description' => $oeuvre->description,
        'tags' => [$this->ia->id],
    ])->assertRedirect(route('oeuvres.show', $oeuvre));

    expect($oeuvre->fresh()->tags->pluck('id')->all())->toBe([$this->ia->id]);
});

test("tout décocher retire tous les tags de l'œuvre", function () {
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $this->salle->id]);
    $oeuvre->tags()->attach($this->pixar);

    $this->actingAs($this->commissaire)->put(route('oeuvres.update', $oeuvre), [
        'nom' => $oeuvre->nom,
        'auteur' => $oeuvre->auteur,
        'description' => $oeuvre->description,
    ])->assertRedirect();

    expect($oeuvre->fresh()->tags)->toHaveCount(0);
});
