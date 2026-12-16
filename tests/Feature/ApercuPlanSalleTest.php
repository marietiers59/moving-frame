<?php

use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

// Ticket #16 : prévisualiser le plan (plan_url) avant de valider la création ou la modification d'une salle.

beforeEach(function () {
    $this->withoutVite();
    Storage::fake('public');
    $this->admin = User::factory()->create(['password' => 'password', 'role' => Role::ADMIN->value]);
});

test('le formulaire de création propose le champ plan avec son aperçu, sans plan actuel', function () {
    $this->actingAs($this->admin)
        ->get(route('salles.create'))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('x-data="apercuPlan(null)"', false)
        ->assertSee('@change="choisir($event)"', false)
        ->assertSee(':src="url"', false)
        ->assertSee('class="apercu-plan__image"', false);
});

test('le formulaire de modification montre le plan actuel et accepte un fichier', function () {
    $salle = Salle::factory()->create(['user_id' => $this->admin->id, 'plan_url' => 'plans/ancien.png']);

    $this->actingAs($this->admin)
        ->get(route('salles.edit', $salle))
        ->assertOk()
        ->assertSee('enctype="multipart/form-data"', false)
        ->assertSee('plans\/ancien.png', false)
        ->assertSee('name="plan"', false);
});

test('aucun style n\'est écrit dans l\'aperçu du plan', function () {
    $this->actingAs($this->admin)
        ->get(route('salles.create'))
        ->assertDontSee('style=', false)
        ->assertDontSee('x-show', false);
});

test('modifier une salle avec un nouveau plan remplace l\'ancien fichier', function () {
    Storage::disk('public')->put('plans/ancien.png', 'ancien');
    $salle = Salle::factory()->create(['user_id' => $this->admin->id, 'plan_url' => 'plans/ancien.png']);

    $this->actingAs($this->admin)->put(route('salles.update', $salle), [
        'nom' => 'Animation 2D',
        'theme' => 'Animation 2D',
        'description' => 'Image par image.',
        'plan' => UploadedFile::fake()->image('nouveau.png', 400, 200),
    ])->assertRedirect(route('salles.index'));

    $salle->refresh();
    expect($salle->plan_url)->not->toBe('plans/ancien.png')->toStartWith('plans/');
    Storage::disk('public')->assertExists($salle->plan_url);
    Storage::disk('public')->assertMissing('plans/ancien.png');
});

test('modifier une salle sans fichier garde le plan actuel', function () {
    $salle = Salle::factory()->create(['user_id' => $this->admin->id, 'plan_url' => 'plans/ancien.png']);

    $this->actingAs($this->admin)->put(route('salles.update', $salle), [
        'nom' => 'Nouveau nom',
        'theme' => 'Animation 2D',
        'description' => 'Image par image.',
    ])->assertRedirect(route('salles.index'));

    expect($salle->refresh())
        ->nom->toBe('Nouveau nom')
        ->plan_url->toBe('plans/ancien.png');
});

test('un plan qui n\'est pas une image est refusé', function () {
    $salle = Salle::factory()->create(['user_id' => $this->admin->id, 'plan_url' => 'plans/ancien.png']);

    $this->actingAs($this->admin)->put(route('salles.update', $salle), [
        'nom' => 'Animation 2D',
        'theme' => 'Animation 2D',
        'description' => 'Image par image.',
        'plan' => UploadedFile::fake()->create('plan.pdf', 10, 'application/pdf'),
    ])->assertSessionHasErrors('plan');

    expect($salle->refresh()->plan_url)->toBe('plans/ancien.png');
});
