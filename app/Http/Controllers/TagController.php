<?php

namespace App\Http\Controllers;

use App\Models\Tag;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/**
 * CRUD des tags (#23), réservé à l'administrateur.
 */
class TagController extends Controller
{
    public function index(): View
    {
        Gate::authorize('viewAny', Tag::class);

        return view('tags.index', [
            'tags' => Tag::withCount('oeuvres')->orderBy('intitule')->get(),
        ]);
    }

    public function create(): View
    {
        Gate::authorize('create', Tag::class);

        return view('tags.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Tag::class);

        $data = $request->validate([
            'intitule' => 'required|string|max:20|unique:tags,intitule',
        ]);

        Tag::create($data);

        return redirect()->route('tags.index')
            ->with('success', 'Le tag a été créé.');
    }

    public function edit(Tag $tag): View
    {
        Gate::authorize('update', $tag);

        return view('tags.edit', ['tag' => $tag]);
    }

    public function update(Request $request, Tag $tag): RedirectResponse
    {
        Gate::authorize('update', $tag);

        $data = $request->validate([
            // On ignore le tag lui-même, sinon garder le même nom serait refusé.
            'intitule' => ['required', 'string', 'max:20', Rule::unique('tags', 'intitule')->ignore($tag->id)],
        ]);

        $tag->update($data);

        return redirect()->route('tags.index')
            ->with('success', 'Le tag a été modifié.');
    }

    public function destroy(Tag $tag): RedirectResponse
    {
        Gate::authorize('delete', $tag);

        // On retire d'abord le tag des œuvres (table pivot oeuvre_tag).
        $tag->oeuvres()->detach();
        $tag->delete();

        return redirect()->route('tags.index')
            ->with('success', 'Le tag a été supprimé.');
    }
}
