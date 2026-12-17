<?php

namespace Database\Seeders;

use App\Models\Salle;
use Illuminate\Database\Seeder;

class ParcoursSeeder extends Seeder
{
    /**
     * Run the database seeds.
     * On donne ici un parcours statique.
     *  1 : Salle de départ
     *  Ordre chronologique 1 > 2 > 3 > 4 > 5 : la page d'une salle
     *  n'affiche qu'une salle suivante et qu'une salle précédente.
     *  5 : Salle de sortie (sans salle suivante)
     *  sync() : on peut relancer ce seeder seul sans créer de doublons.
     *
     *
     * @return void
     */
    public function run()
    {
        $salles = [];
        for ($i = 1; $i <= 5; $i++) {
            $salles[$i] = Salle::find($i);
        }
        $salles[1]->entree = true;
        $salles[1]->save();
        $salles[1]->suivantes()->sync([2]);
        $salles[2]->suivantes()->sync([3]);
        $salles[3]->suivantes()->sync([4]);
        $salles[4]->suivantes()->sync([5]);
        $salles[5]->editable = true;
        $salles[5]->save();
    }
}
