<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class TagsSeeder extends Seeder
{
    /**
     * Les tags du musée, rangés par famille.
     *
     * @return void
     */
    public function run()
    {
        $tags = [
            [
                'intitule' => 'pixel-art',
                'famille' => 'Technique',
            ],
            [
                'intitule' => 'sprite',
                'famille' => 'Technique',
            ],
            [
                'intitule' => '2D',
                'famille' => 'Technique',
            ],
            [
                'intitule' => '3D',
                'famille' => 'Technique',
            ],
            [
                'intitule' => 'rotoscopie',
                'famille' => 'Technique',
            ],
            [
                'intitule' => 'motion-capture',
                'famille' => 'Technique',
            ],
            [
                'intitule' => 'interpolation',
                'famille' => 'Technique',
            ],
            [
                'intitule' => 'encrage-numérique',
                'famille' => 'Technique',
            ],
            [
                'intitule' => 'lumière',
                'famille' => 'Technique',
            ],
            [
                'intitule' => 'génératif',
                'famille' => 'Code et IA',
            ],
            [
                'intitule' => 'fractale',
                'famille' => 'Code et IA',
            ],
            [
                'intitule' => 'procédural',
                'famille' => 'Code et IA',
            ],
            [
                'intitule' => 'simulation',
                'famille' => 'Code et IA',
            ],
            [
                'intitule' => 'IA',
                'famille' => 'Code et IA',
            ],
            [
                'intitule' => 'réseau-de-neurones',
                'famille' => 'Code et IA',
            ],
            [
                'intitule' => 'GAN',
                'famille' => 'Code et IA',
            ],
            [
                'intitule' => 'jeu-vidéo',
                'famille' => 'Support',
            ],
            [
                'intitule' => 'cinéma',
                'famille' => 'Support',
            ],
            [
                'intitule' => 'court-métrage',
                'famille' => 'Support',
            ],
            [
                'intitule' => 'série',
                'famille' => 'Support',
            ],
            [
                'intitule' => 'installation',
                'famille' => 'Support',
            ],
            [
                'intitule' => 'pionnier',
                'famille' => 'Repères',
            ],
            [
                'intitule' => 'Oscar',
                'famille' => 'Repères',
            ],
            [
                'intitule' => 'France',
                'famille' => 'Repères',
            ],
        ];

        foreach ($tags as $tag) {
            DB::table('tags')->insert($tag + ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
