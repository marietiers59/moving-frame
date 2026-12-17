<?php

namespace Tests\Feature;

use App\Models\Oeuvre;
use App\Models\Salle;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class SeederTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        // UserFactory fournit un mot de passe déjà haché avec un coût de 10, alors que phpunit.xml fixe BCRYPT_ROUNDS à 4 : on remet 10 pour ce test
        config(['hashing.bcrypt.rounds' => 10]);
        $this->app->forgetInstance('hash');
        Hash::clearResolvedInstance('hash');
        Storage::fake('public');
    }

    public function test_le_seeder_cree_exactement_cinq_salles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $this->assertSame(5, Salle::count());
    }

    public function test_chaque_oeuvre_est_dans_une_des_cinq_salles(): void
    {
        $this->seed(DatabaseSeeder::class);

        $ids = Salle::pluck('id');
        $this->assertSame(0, Oeuvre::whereNotIn('salle_id', $ids)->count());
    }

    public function test_chaque_oeuvre_a_sa_video_et_sa_vignette(): void
    {
        $this->seed(DatabaseSeeder::class);

        foreach (Oeuvre::all() as $oeuvre) {
            Storage::disk('public')->assertExists([$oeuvre->media_url, $oeuvre->thumbnail_url]);
        }
    }
}
