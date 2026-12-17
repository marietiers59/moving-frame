<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\Tag;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use App\Role;
use Illuminate\Http\RedirectResponse;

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

        $user = auth()->user();
        $salles = collect();

        if ($user && is_null($oeuvre->salle_id)) {
            $salles = $user->role === Role::ADMIN
                ? Salle::all()
                : Salle::where('user_id', $user->id)
                    ->where('editable', true)
                    ->get();
        }

        return view('oeuvres.show', [
            'oeuvre' => $oeuvre,
            'salles' => $salles,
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

    public function create()
    {
        Gate::authorize('create', Oeuvre::class);

        $user = auth()->user();

        $salles = $user->role === Role::ADMIN
            ? Salle::all()
            : Salle::where('user_id', $user->id)
                ->where('editable', true)
                ->get();

        return view('oeuvres.create', [
            'salles' => $salles,
            'tags' => Tag::query()->orderBy('intitule')->get(),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Oeuvre::class);

        $data = $request->validate([
            'nom'         => 'required|string|max:100',
            'auteur'      => 'required|string|max:100',
            'description' => 'required|string',
            'media'       => 'required|file|mimes:jpg,jpeg,png,webp,mp4|max:51200',
            'thumbnail'   => 'required|image|mimes:jpg,jpeg,png,webp|max:5120',
            'salle_id'    => 'nullable|integer|exists:salles,id',
            'coord_x'     => 'nullable|integer|min:0|required_with:salle_id',
            'coord_y'     => 'nullable|integer|min:0|required_with:salle_id',
            'tags'        => 'nullable|array',
            'tags.*'      => 'integer|distinct|exists:tags,id',
        ]);

        $user = $request->user();

        if (! empty($data['salle_id'])) {
            $salle = Salle::findOrFail($data['salle_id']);

            if ($user->role !== Role::ADMIN && ($salle->user_id !== $user->id || ! $salle->editable)) {
                abort(403, "Vous ne pouvez pas rattacher une œuvre à cette salle.");
            }
        } else {
            $data['coord_x'] = $data['coord_y'] = null;
        }

        $oeuvre = Oeuvre::create([
            'user_id'       => $user->id,
            'salle_id'      => $data['salle_id'] ?? null,
            'nom'           => $data['nom'],
            'auteur'        => $data['auteur'],
            'description'   => $data['description'],
            'date_creation' => now(),
            'media_url'     => $request->file('media')->store('oeuvres', 'public'),
            'thumbnail_url' => $request->file('thumbnail')->store('oeuvres/miniatures', 'public'),
            'coord_x'       => $data['coord_x'],
            'coord_y'       => $data['coord_y'],
            'valide'        => true,
        ]);

        $oeuvre->tags()->sync($data['tags'] ?? []);

        return redirect()->route('salles.index')
            ->with('success', 'Œuvre créée avec succès.');
    }

    public function edit(Oeuvre $oeuvre)
    {
        Gate::authorize('update', $oeuvre);

        return view('oeuvres.edit', [
            'oeuvre' => $oeuvre,
            'tags' => Tag::query()->orderBy('intitule')->get(),
        ]);
    }

    public function update(Request $request, Oeuvre $oeuvre): RedirectResponse
    {
        Gate::authorize('update', $oeuvre);

        $data = $request->validate([
            'nom'         => 'required|string|max:100',
            'auteur'      => 'required|string|max:100',
            'description' => 'required|string',
            'media'       => 'nullable|file|mimes:jpg,jpeg,png,webp,mp4|max:51200',
            'thumbnail'   => 'nullable|image|mimes:jpg,jpeg,png,webp|max:5120',
            'tags'        => 'nullable|array',
            'tags.*'      => 'integer|distinct|exists:tags,id',
        ]);

        $updates = [
            'nom'         => $data['nom'],
            'auteur'      => $data['auteur'],
            'description' => $data['description'],
        ];

        if ($request->hasFile('media')) {
            if ($oeuvre->media_url) {
                Storage::disk('public')->delete($oeuvre->media_url);
            }
            $updates['media_url'] = $request->file('media')->store('oeuvres', 'public');
        }

        if ($request->hasFile('thumbnail')) {
            if ($oeuvre->thumbnail_url) {
                Storage::disk('public')->delete($oeuvre->thumbnail_url);
            }
            $updates['thumbnail_url'] = $request->file('thumbnail')->store('oeuvres/miniatures', 'public');
        }

        $oeuvre->update($updates);
        $oeuvre->tags()->sync($data['tags'] ?? []);

        return redirect()->route('oeuvres.show', $oeuvre)
            ->with('success', 'Œuvre modifiée avec succès.');
    }

    public function destroy(Oeuvre $oeuvre): RedirectResponse
    {
        Gate::authorize('delete', $oeuvre);

        $salleId = $oeuvre->salle_id;

        if ($oeuvre->media_url) {
            Storage::disk('public')->delete($oeuvre->media_url);
        }

        if ($oeuvre->thumbnail_url) {
            Storage::disk('public')->delete($oeuvre->thumbnail_url);
        }

        $oeuvre->delete();

        if ($salleId) {
            return redirect()->route('salles.show', $salleId)
                ->with('success', 'Œuvre supprimée avec succès.');
        }

        return redirect()->route('oeuvres.index')
            ->with('success', 'Œuvre supprimée avec succès.');
    }

    public function expose(Request $request, Oeuvre $oeuvre): RedirectResponse
    {
        $data = $request->validate([
            'salle_id' => 'required|integer|exists:salles,id',
            'coord_x'  => 'required|integer|min:0',
            'coord_y'  => 'required|integer|min:0',
        ]);

        if (! is_null($oeuvre->salle_id)) {
            return back()->withErrors([
                'salle_id' => "Cette œuvre est déjà exposée dans une salle. Retirez-la d'abord de sa salle actuelle.",
            ]);
        }

        $salle = Salle::findOrFail($data['salle_id']);

        Gate::authorize('expose', [$oeuvre, $salle]);

        $oeuvre->update([
            'salle_id' => $salle->id,
            'coord_x'  => $data['coord_x'],
            'coord_y'  => $data['coord_y'],
        ]);

        return redirect()->route('salles.show', $salle)
            ->with('success', 'Œuvre exposée dans la salle avec succès.');
    }

    public function retirer(Oeuvre $oeuvre): RedirectResponse
    {
        Gate::authorize('removeFromSalle', $oeuvre);

        $salle = $oeuvre->salle;

        $oeuvre->update([
            'salle_id' => null,
            'coord_x'  => null,
            'coord_y'  => null,
        ]);

        if ($salle) {
            return redirect()->route('salles.show', $salle)
                ->with('success', 'Œuvre retirée de la salle.');
        }

        return redirect()->route('oeuvres.show', $oeuvre)
            ->with('success', 'Œuvre retirée de la salle.');
    }
}
