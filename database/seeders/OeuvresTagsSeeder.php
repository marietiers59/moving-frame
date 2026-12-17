<?php

namespace Database\Seeders;

use App\Models\Oeuvre;
use App\Models\Tag;
use Illuminate\Database\Seeder;

class OeuvresTagsSeeder extends Seeder
{
    /**
     * Les tags de chaque œuvre, retrouvés par nom pour ne pas dépendre des ids.
     *
     * @return void
     */
    public function run()
    {
        $liens = [
            'Space Invaders' => ['pixel-art', 'sprite', 'jeu-vidéo'],
            'Pac-Man' => ['pixel-art', 'sprite'],
            'Super Mario Bros.' => ['pixel-art', 'sprite'],
            'Celeste' => ['pixel-art'],
            'La Faim / Hunger' => ['2D', 'interpolation', 'court-métrage', 'pionnier'],
            'Bernard et Bianca au pays des kangourous' => ['2D', 'encrage-numérique', 'cinéma'],
            'Paperman' => ['2D', '3D', 'court-métrage', 'Oscar'],
            'Klaus' => ['2D', 'lumière', 'cinéma'],
            'J\'ai perdu mon corps' => ['2D', '3D', 'cinéma', 'France'],
            'Toy Story' => ['3D', 'cinéma', 'pionnier'],
            'Shrek' => ['3D', 'cinéma', 'Oscar'],
            'Happy Feet' => ['3D', 'motion-capture', 'cinéma', 'Oscar'],
            'Arcane' => ['2D', '3D', 'série', 'France'],
            'Catalog' => ['génératif', 'court-métrage', 'pionnier'],
            'Pixillation' => ['génératif', 'court-métrage', 'pionnier'],
            'L\'ensemble de Mandelbrot' => ['génératif', 'fractale', 'France'],
            'Boids' => ['génératif', 'simulation', 'cinéma'],
            'No Man\'s Sky' => ['génératif', 'procédural', 'jeu-vidéo'],
            'AARON' => ['IA', 'pionnier'],
            'Sora' => ['IA'],
        ];

        $tags = Tag::pluck('id', 'intitule');
        foreach ($liens as $nom => $intitules) {
            Oeuvre::where('nom', $nom)->firstOrFail()->tags()->attach($tags->only($intitules)->values());
        }
    }
}
