<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ParcoursController extends Controller
{
    public function edit(Salle $salle): View
    {
        Gate::authorize('update', $salle);

        $disponibles = Salle::where('id', '!=', $salle->id)->orderBy('nom')->get();
        $selection = $salle->suivantes()->pluck('salles.id')->all();

        return view('parcours.edit', compact('salle', 'disponibles', 'selection'));
    }

    public function update(Request $request, Salle $salle): RedirectResponse
    {
        Gate::authorize('update', $salle);

        $data = $request->validate([
            'suivantes'   => 'array',
            'suivantes.*' => ['integer', 'exists:salles,id', Rule::notIn([$salle->id])],
        ]);

        $salle->suivantes()->sync($data['suivantes'] ?? []);

        return redirect()->route('salles.index')
            ->with('success', 'Parcours de la salle « ' . $salle->nom . ' » mis à jour.');
    }
}