<?php

namespace App\Http\Controllers;

use App\Models\Commentaire;
use App\Models\Oeuvre;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class CommentaireController extends Controller
{
    public function store(Request $request, Oeuvre $oeuvre)
    {
        $request->validate([
            'titre' => 'required|max:100',
            'contenu' => 'required',
            'note' => 'required|integer|between:0,5',
        ]);

        if ($oeuvre->commentaires()->where('user_id', $request->user()->id)->exists()) {
            abort(403);
        }

        $commentaire = new Commentaire;
        $commentaire->titre = $request->titre;
        $commentaire->contenu = $request->contenu;
        $commentaire->note = $request->note;
        $commentaire->user_id = $request->user()->id;
        $commentaire->oeuvre_id = $oeuvre->id;
        $commentaire->save();

        return back();
    }

    public function edit(Commentaire $commentaire)
    {
        Gate::authorize('update', $commentaire);

        return view('commentaires.edit', ['commentaire' => $commentaire]);
    }

    public function update(Request $request, Commentaire $commentaire)
    {
        Gate::authorize('update', $commentaire);

        $request->validate([
            'titre' => 'required|max:100',
            'contenu' => 'required',
            'note' => 'required|integer|between:0,5',
        ]);

        $commentaire->titre = $request->titre;
        $commentaire->contenu = $request->contenu;
        $commentaire->note = $request->note;
        $commentaire->save();

        return redirect()->route('oeuvres.show', $commentaire->oeuvre_id);
    }

    public function destroy(Request $request, Commentaire $commentaire)
    {
        Gate::authorize('delete', $commentaire);

        $commentaire->delete();

        return back();
    }
}
