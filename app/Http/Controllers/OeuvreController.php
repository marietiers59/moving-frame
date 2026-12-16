<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class OeuvreController extends Controller
{
    /**
     * Recherche et filtrage des œuvres (#27).
     *
     * Les filtres arrivent dans l'URL (formulaire en GET), par exemple :
     * /oeuvres?q=chat&theme=Animation+2D&auteur=Disney&tag=3
     * Chaque filtre est facultatif et ils se combinent entre eux (ET).
     */
    public function index(Request $request)
    {
        $filtres = $request->validate([
            'q' => 'nullable|string|max:100',
            'theme' => 'nullable|string|max:50',
            'auteur' => 'nullable|string|max:100',
            'tag' => 'nullable|integer|exists:tags,id',
        ]);

        $oeuvres = Oeuvre::query()
            ->with(['salle', 'tags'])
            ->where('valide', true)
            // Mot-clé : cherché dans le nom ou dans la description
            ->when($filtres['q'] ?? null, function ($requete, $q) {
                $requete->where(function ($sousRequete) use ($q) {
                    $sousRequete->where('nom', 'like', "%{$q}%")
                        ->orWhere('description', 'like', "%{$q}%");
                });
            })
            // Thème : il est porté par la salle de l'œuvre
            ->when($filtres['theme'] ?? null, function ($requete, $theme) {
                $requete->whereHas('salle', fn ($salle) => $salle->where('theme', $theme));
            })
            // Auteur : simple colonne texte de la table oeuvres
            ->when($filtres['auteur'] ?? null, function ($requete, $auteur) {
                $requete->where('auteur', 'like', "%{$auteur}%");
            })
            // Tag : passe par la table pivot oeuvre_tag
            ->when($filtres['tag'] ?? null, function ($requete, $tagId) {
                $requete->whereHas('tags', fn ($tag) => $tag->where('tags.id', $tagId));
            })
            ->orderBy('nom')
            ->paginate(12)
            ->withQueryString(); // garde les filtres dans les liens de pagination

        return view('oeuvres.index', [
            'oeuvres' => $oeuvres,
            'filtres' => $filtres,
            'themes' => Salle::query()->distinct()->orderBy('theme')->pluck('theme'),
            'tags' => Tag::query()->orderBy('intitule')->get(),
        ]);
    }

    public function show(Oeuvre $oeuvre)
    {
        // Lecteur audio (#40) : la liste de lecture regroupe les œuvres sonores de la salle.
        $pistes = [];
        $debut = 0;
        if ($oeuvre->estAudio()) {
            $sonores = Oeuvre::where('salle_id', $oeuvre->salle_id)->orderBy('id')->get()
                ->filter(fn (Oeuvre $o) => $o->estAudio())->values();
            $debut = (int) $sonores->search(fn (Oeuvre $o) => $o->is($oeuvre));
            $pistes = $sonores->map(fn (Oeuvre $o) => [
                'src' => Storage::url($o->media_url),
                'titre' => $o->nom,
                'auteur' => $o->auteur,
            ])->all();
        }

        return view('oeuvres.show', [
            'oeuvre' => $oeuvre,
            'pistes' => $pistes,
            'debut' => $debut,
            // Œuvres similaires (#28)
            'similaires' => $oeuvre->similaires(),
            'likes' => $oeuvre->likes()->wherePivot('avis', true)->count(),
            'dislikes' => $oeuvre->likes()->wherePivot('avis', false)->count(),
            // Statistiques (#30)
            'noteMoyenne' => $oeuvre->noteMoyenne(),
            'nbNotes' => $oeuvre->commentaires()->count(),
        ]);
    }

    public function avis(Request $request, Oeuvre $oeuvre)
    {
        $data = $request->validate(['avis' => 'required|boolean']);
        $userId = $request->user()->id;

        $existant = $oeuvre->likes()->find($userId);

        if ($existant && $existant->pivot->avis == $data['avis']) {
            $oeuvre->likes()->detach($userId);
        } else {
            $oeuvre->likes()->syncWithoutDetaching([$userId => ['avis' => $data['avis']]]);
        }

        if ($request->expectsJson()) {
            $mon = $oeuvre->likes()->find($userId);
            return response()->json([
                'likes' => $oeuvre->likes()->wherePivot('avis', true)->count(),
                'dislikes' => $oeuvre->likes()->wherePivot('avis', false)->count(),
                'monAvis' => $mon ? (bool) $mon->pivot->avis : null,
            ]);
        }

        return back();
    }

    public function annulerAvis(Request $request, Oeuvre $oeuvre){
        $oeuvre->likes()->detach($request->user()->id);
        return back();
    }
}
