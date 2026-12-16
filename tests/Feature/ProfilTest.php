<?php

use App\Models\Commentaire;
use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Les tests n'ont pas besoin des fichiers compilés par Vite (CSS/JS).
    $this->withoutVite();
});

// Crée un utilisateur avec le rôle demandé (mot de passe en clair : le cast 'hashed' le chiffre).
function membreProfil(Role $role = Role::USER, array $attributs = []): User
{
    return User::factory()->create(array_merge(['role' => $role->value, 'password' => 'password'], $attributs));
}

// Crée une œuvre dans une salle appartenant à un autre utilisateur.
function oeuvreProfil(string $nom): Oeuvre
{
    $salle = Salle::factory()->create(['user_id' => membreProfil(Role::COMMISSAIRE)->id]);

    return Oeuvre::factory()->create(['nom' => $nom, 'salle_id' => $salle->id]);
}

test('un visiteur non connecté est renvoyé vers la connexion', function () {
    $this->get(route('profil.show'))->assertRedirect(route('login'));
    $this->put(route('profil.update'), ['name' => 'Intrus'])->assertRedirect(route('login'));
});

test('la page affiche les œuvres aimées et pas aimées dans la bonne liste', function () {
    $user = membreProfil();
    $aimee = oeuvreProfil('Oeuvre aimee');
    $detestee = oeuvreProfil('Oeuvre detestee');
    $user->likes()->attach($aimee->id, ['avis' => true]);
    $user->likes()->attach($detestee->id, ['avis' => false]);

    $reponse = $this->actingAs($user)->get(route('profil.show'))->assertOk();

    $reponse->assertSeeInOrder([
        "Œuvres que j'aime", 'Oeuvre aimee',
        "Œuvres que je n'aime pas", 'Oeuvre detestee',
        'Mes commentaires',
    ], false);
});

test('la page affiche les commentaires de la personne et pas ceux des autres', function () {
    $user = membreProfil();
    $oeuvre = oeuvreProfil('Une oeuvre');
    Commentaire::factory()->create(['user_id' => $user->id, 'oeuvre_id' => $oeuvre->id, 'titre' => 'Mon avis']);
    Commentaire::factory()->create(['user_id' => membreProfil()->id, 'oeuvre_id' => $oeuvre->id, 'titre' => 'Avis d un autre']);

    $this->actingAs($user)->get(route('profil.show'))
        ->assertOk()
        ->assertSee('Mon avis')
        ->assertDontSee('Avis d un autre');
});

test('les listes vides affichent un message', function () {
    $this->actingAs(membreProfil())->get(route('profil.show'))
        ->assertOk()
        ->assertSee('Aucune.')
        ->assertSee('Aucun.');
});

test('un commissaire voit ses salles avec un lien de gestion', function () {
    $commissaire = membreProfil(Role::COMMISSAIRE);
    $salle = Salle::factory()->create(['user_id' => $commissaire->id, 'nom' => 'Salle du commissaire']);
    Salle::factory()->create(['user_id' => membreProfil(Role::COMMISSAIRE)->id, 'nom' => 'Salle d un collegue']);

    $this->actingAs($commissaire)->get(route('profil.show'))
        ->assertOk()
        ->assertSee('Mes salles')
        ->assertSee('Salle du commissaire')
        ->assertSee(route('salles.edit', $salle), false)
        ->assertDontSee('Salle d un collegue');
});

test('un simple utilisateur ne voit pas la partie des salles', function () {
    $this->actingAs(membreProfil())->get(route('profil.show'))
        ->assertOk()
        ->assertDontSee('Mes salles');
});

test('on peut changer son nom', function () {
    $user = membreProfil(Role::USER, ['name' => 'Ancien nom']);

    $this->actingAs($user)->from(route('profil.show'))
        ->put(route('profil.update'), ['name' => 'Nouveau nom'])
        ->assertRedirect(route('profil.show'));

    expect($user->fresh()->name)->toBe('Nouveau nom');
});

test('le nom est obligatoire et limité à 255 caractères', function (string $nom) {
    $user = membreProfil(Role::USER, ['name' => 'Ancien nom']);

    $this->actingAs($user)->from(route('profil.show'))
        ->put(route('profil.update'), ['name' => $nom])
        ->assertSessionHasErrors('name');

    expect($user->fresh()->name)->toBe('Ancien nom');
})->with([
    'vide' => [''],
    'trop long' => [str_repeat('a', 256)],
]);

test('on peut envoyer un avatar, enregistré sur le disque public', function () {
    Storage::fake('public');
    $user = membreProfil();

    $this->actingAs($user)->put(route('profil.update'), [
        'name' => $user->name,
        'avatar' => UploadedFile::fake()->image('moi.png', 200, 200),
    ])->assertSessionHasNoErrors();

    $chemin = $user->fresh()->avatar;
    expect($chemin)->toStartWith('images/avatars/');
    Storage::disk('public')->assertExists($chemin);

    $this->actingAs($user->fresh())->get(route('profil.show'))->assertSee(Storage::url($chemin), false);
});

test('un avatar qui n\'est pas une image ou trop lourd est refusé', function (UploadedFile $fichier) {
    Storage::fake('public');
    $user = membreProfil();
    $avatarAvant = $user->avatar;

    $this->actingAs($user)->put(route('profil.update'), ['name' => $user->name, 'avatar' => $fichier])
        ->assertSessionHasErrors('avatar');

    expect($user->fresh()->avatar)->toBe($avatarAvant);
})->with([
    'pas une image' => fn () => UploadedFile::fake()->create('virus.pdf', 10, 'application/pdf'),
    'plus de 2 Mo' => fn () => UploadedFile::fake()->image('enorme.png')->size(3000),
]);

test('le nom de la personne connectée dans l\'en-tête mène à sa page', function () {
    $user = membreProfil();

    $this->actingAs($user)->get(route('profil.show'))
        ->assertSee('href="'.route('profil.show').'"', false);
});
