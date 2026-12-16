<?php

use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
    // SalleFactory fabrique sinon un créateur avec un mot de passe déjà haché
    $this->createur = User::factory()->create(['password' => 'password']);
    Storage::fake('public');
});

// Bug #50 : la case « Salle d'entrée » du formulaire de création était ignorée.

function donneesNouvelleSalle(array $ajouts = []): array
{
    return array_merge([
        'nom' => 'Animation 2D',
        'theme' => 'Animation 2D',
        'description' => 'Image par image et calques.',
        'plan' => UploadedFile::fake()->image('plan.jpg', 800, 400),
    ], $ajouts);
}

test("la case cochée fait de la nouvelle salle l'unique salle d'entrée", function () {
    $commissaire = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);
    $ancienne = Salle::factory()->create(['user_id' => $this->createur->id, 'entree' => true]);

    $this->actingAs($commissaire)
        ->post(route('salles.store'), donneesNouvelleSalle(['entree' => '1']))
        ->assertRedirect(route('salles.index'));

    $nouvelle = Salle::where('nom', 'Animation 2D')->firstOrFail();
    expect($nouvelle->entree)->toBeTrue()
        ->and($ancienne->fresh()->entree)->toBeFalse()
        ->and(Salle::where('entree', true)->count())->toBe(1);
});

test("la case décochée ne change pas la salle d'entrée", function () {
    $commissaire = User::factory()->create(['role' => Role::COMMISSAIRE->value, 'password' => 'password']);
    $ancienne = Salle::factory()->create(['user_id' => $this->createur->id, 'entree' => true]);

    // Le formulaire envoie toujours entree=0 grâce au champ caché
    $this->actingAs($commissaire)
        ->post(route('salles.store'), donneesNouvelleSalle(['entree' => '0']))
        ->assertRedirect(route('salles.index'));

    expect(Salle::where('nom', 'Animation 2D')->firstOrFail()->entree)->toBeFalse()
        ->and($ancienne->fresh()->entree)->toBeTrue();
});
