<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use App\Models\Salle;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

/**
 * Ticket #29 : positionnement interactif des œuvres sur le plan d'une salle (glisser-déposer).
 *
 * Analogie : le plan est un tableau de liège et les œuvres sont des punaises.
 * La page affiche le tableau ; chaque fois qu'on lâche une punaise, le navigateur
 * envoie juste ses nouvelles coordonnées (coord_x, coord_y) au serveur, sans recharger la page.
 *
 * Droits : ceux de la modification de la salle (SallePolicy::update),
 * donc l'admin, ou le commissaire responsable d'une salle non verrouillée.
 */
class PlacementController extends Controller
{
    /** Page de placement : le plan de la salle et ses œuvres à déplacer. */
    public function edit(Salle $salle): View
    {
        Gate::authorize('update', $salle);

        $oeuvres = $salle->oeuvres()->orderBy('nom')->get()->map(fn (Oeuvre $oeuvre) => [
            'id' => $oeuvre->id,
            'nom' => $oeuvre->nom,
            'vignette' => Storage::url($oeuvre->thumbnail_url),
            'x' => (int) $oeuvre->coord_x,
            'y' => (int) $oeuvre->coord_y,
            'url' => route('oeuvres.position', $oeuvre),
        ]);

        return view('salles.placement', [
            'salle' => $salle,
            'oeuvres' => $oeuvres,
        ]);
    }

    /**
     * Enregistre la nouvelle position d'une œuvre (appel fetch en JSON).
     * Les coordonnées sont en pixels de l'image du plan, à sa taille réelle,
     * comme celles utilisées par la page de la salle.
     */
    public function update(Request $request, Oeuvre $oeuvre): JsonResponse
    {
        Gate::authorize('update', $oeuvre->salle);

        $data = $request->validate([
            'coord_x' => 'required|integer|min:0|max:100000',
            'coord_y' => 'required|integer|min:0|max:100000',
        ]);

        // Oeuvre n'a pas de $fillable : on affecte les deux colonnes une à une
        $oeuvre->coord_x = $data['coord_x'];
        $oeuvre->coord_y = $data['coord_y'];
        $oeuvre->save();

        return response()->json([
            'id' => $oeuvre->id,
            'coord_x' => $oeuvre->coord_x,
            'coord_y' => $oeuvre->coord_y,
            'message' => "« {$oeuvre->nom} » placée en ({$oeuvre->coord_x}, {$oeuvre->coord_y}).",
        ]);
    }
}
