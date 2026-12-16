<?php

use App\Models\Tag;
use App\Models\User;
use App\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    // Les tests n'ont pas besoin des fichiers compilés par Vite (CSS/JS).
    $this->withoutVite();
});

// Crée un utilisateur avec le rôle demandé.
// Le mot de passe est donné en clair : le cast 'hashed' de User le chiffre.
function utilisateur(Role $role): User
{
    return User::factory()->create(['role' => $role->value, 'password' => 'password']);
}

function admin(): User
{
    return utilisateur(Role::ADMIN);
}

test('un visiteur non connecté est renvoyé vers la connexion', function () {
    $this->get(route('tags.index'))->assertRedirect(route('login'));
});

test('un utilisateur ou un commissaire ne peut pas gérer les tags', function (Role $role) {
    $user = utilisateur($role);
    $tag = Tag::factory()->create();

    $this->actingAs($user)->get(route('tags.index'))->assertForbidden();
    $this->actingAs($user)->post(route('tags.store'), ['intitule' => 'pixel'])->assertForbidden();
    $this->actingAs($user)->put(route('tags.update', $tag), ['intitule' => 'pixel'])->assertForbidden();
    $this->actingAs($user)->delete(route('tags.destroy', $tag))->assertForbidden();
})->with([Role::USER, Role::COMMISSAIRE]);

test("l'admin voit la liste des tags", function () {
    Tag::factory()->create(['intitule' => 'stop-motion']);

    $this->actingAs(admin())->get(route('tags.index'))
        ->assertOk()
        ->assertSee('stop-motion');
});

test("l'admin crée un tag", function () {
    $this->actingAs(admin())->post(route('tags.store'), ['intitule' => 'rotoscopie'])
        ->assertRedirect(route('tags.index'));

    expect(Tag::where('intitule', 'rotoscopie')->exists())->toBeTrue();
});

test('un intitulé vide, trop long ou en double est refusé', function (string $intitule) {
    Tag::factory()->create(['intitule' => 'pixel']);

    $this->actingAs(admin())->post(route('tags.store'), ['intitule' => $intitule])
        ->assertSessionHasErrors('intitule');
})->with(['', str_repeat('a', 21), 'pixel']);

test("l'admin modifie un tag, et peut garder le même nom", function () {
    $tag = Tag::factory()->create(['intitule' => 'ancien']);

    $this->actingAs(admin())->put(route('tags.update', $tag), ['intitule' => 'ancien'])
        ->assertSessionHasNoErrors();
    $this->actingAs(admin())->put(route('tags.update', $tag), ['intitule' => 'nouveau'])
        ->assertRedirect(route('tags.index'));

    expect($tag->fresh()->intitule)->toBe('nouveau');
});

test("l'admin supprime un tag", function () {
    $tag = Tag::factory()->create();

    $this->actingAs(admin())->delete(route('tags.destroy', $tag))
        ->assertRedirect(route('tags.index'));

    expect(Tag::find($tag->id))->toBeNull();
});
