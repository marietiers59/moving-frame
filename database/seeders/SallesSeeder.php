<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SallesSeeder extends Seeder
{
    /**
     * Les cinq salles du musée, dans l'ordre du parcours (ids 1 à 5 : ParcoursSeeder s'en sert).
     *
     * @return void
     */
    public function run()
    {
        $salles = [
            [
                'nom' => 'Le pixel en mouvement',
                'theme' => 'Pixel art et jeu vidéo',
                'description' => 'Tout commence par un carré de lumière. Dans les années 1970, les premiers jeux vidéo n\'ont que quelques pixels pour donner vie à un personnage. Cette contrainte invente un langage : des sprites de 8 ou 16 pixels, deux images qui alternent, et l\'imagination du joueur fait le reste. De Pong à Celeste, découvrez comment le pixel est devenu un style à part entière.',
                'plan_url' => 'images/salles/salle-2.jpeg',
            ],
            [
                'nom' => 'Le dessin numérique',
                'theme' => 'Animation 2D numérique',
                'description' => 'Pendant soixante ans, l\'animation 2D se dessine à la main, image par image, puis s\'encre sur des feuilles de celluloïd. À partir de 1990, l\'ordinateur entre dans les studios : il colorise, compose et aide à dessiner. Cette salle raconte la transition du crayon à la tablette, sans que le geste de l\'animateur disparaisse.',
                'plan_url' => 'images/salles/salle-2.jpeg',
            ],
            [
                'nom' => 'La 3D',
                'theme' => 'Images de synthèse',
                'description' => 'En 1982, Tron montre au public des mondes calculés par ordinateur. Treize ans plus tard, Toy Story devient le premier long métrage entièrement en images de synthèse. Ici, on ne dessine plus : on modélise, on éclaire, on fait bouger des marionnettes virtuelles. Parcourez quarante ans de 3D, des premiers polygones aux textures peintes à la main d\'Arcane.',
                'plan_url' => 'images/salles/salle-3.jpeg',
            ],
            [
                'nom' => 'Les algorithmes',
                'theme' => 'Art génératif',
                'description' => 'Et si l\'artiste écrivait des règles plutôt que des images ? Dans cette salle, le mouvement naît du code : des fractales infinies, des nuées d\'oiseaux qui volent seules, des armées entières et des univers de milliards de planètes. L\'animateur devient programmeur, et l\'œuvre peut surprendre son propre auteur.',
                'plan_url' => 'images/salles/salle-1.jpeg',
            ],
            [
                'nom' => 'L\'intelligence artificielle',
                'theme' => 'Création par IA',
                'description' => 'Dernière étape : des machines qui apprennent à partir de millions d\'images et en créent de nouvelles. Peintre automatique, rêves de réseaux de neurones, vidéos générées à partir d\'une phrase : l\'IA bouscule la question de l\'auteur. Qui crée vraiment ? La salle se termine par une œuvre réalisée par notre équipe avec une IA, Claude, pour vous laisser juger.',
                'plan_url' => 'images/salles/salle-2.jpeg',
            ],
        ];

        foreach ($salles as $salle) {
            DB::table('salles')->insert($salle + ['created_at' => now(), 'updated_at' => now()]);
        }
    }
}
