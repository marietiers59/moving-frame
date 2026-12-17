<?php

use App\Models\Commentaire;
use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use Database\Seeders\LikesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->withoutVite();
});

test("un commentaire de démonstration a une note entre 1 et 5", function () {
    $user = User::factory()->create(['password' => 'password']);
    $salle = Salle::factory()->create(['user_id' => $user->id]);
    $oeuvre = Oeuvre::factory()->create(['salle_id' => $salle->id]);

    Commentaire::factory()->count(30)->create(['user_id' => $user->id, 'oeuvre_id' => $oeuvre->id]);

    expect(Commentaire::whereBetween('note', [1, 5])->count())->toBe(30);
});

test("les likes de démonstration mélangent « j'aime » et « je n'aime pas »", function () {
    $users = User::factory()->count(20)->create(['password' => 'password']);
    $salle = Salle::factory()->create(['user_id' => $users->first()->id]);
    Oeuvre::factory()->count(10)->create(['salle_id' => $salle->id]);

    $this->seed(LikesSeeder::class);

    expect(DB::table('likes')->where('avis', true)->count())->toBeGreaterThan(0)
        ->and(DB::table('likes')->where('avis', false)->count())->toBeGreaterThan(0);
});

test("la page de démonstration de Vite n'est plus en ligne", function () {
    $this->get('/test-vite')->assertNotFound();
});
