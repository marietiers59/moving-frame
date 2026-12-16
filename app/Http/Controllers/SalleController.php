<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use App\Models\Salle;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class SalleController extends Controller
{
    public function show(Salle $salle){
        $oeuvres = $salle->oeuvres()
            ->where('valide', true)
            ->orderBy('id')
            ->get();

        return view('salles.show', [
            'title'   => $salle->nom,
            'salle'   => $salle,
            'oeuvres' => $oeuvres,
        ]);
    }

    public function visite(Salle $salle){
        $salle = Salle::where('entree', true)->firstOrFail();
        return redirect()->route('salles.show', $salle);
    }

    public function create(): View
    {
        Gate::authorize('create', Salle::class);

        return view('salles.create');
    }

    public function store(Request $request): RedirectResponse
    {
        Gate::authorize('create', Salle::class);

        $data = $request->validate([
            'nom'         => 'required|string|max:100',
            'theme'       => 'required|string|max:50',
            'description' => 'required|string',
            'plan'        => 'required|image|mimes:jpg,jpeg,png,webp|max:2048',
            // Case « Salle d'entrée » du formulaire (#50)
            'entree'      => 'boolean',
        ]);

        $salle = Salle::create([
            'user_id'     => $request->user()->id,
            'nom'         => $data['nom'],
            'theme'       => $data['theme'],
            'description' => $data['description'],
            'plan_url'    => $request->file('plan')->store('plans', 'public'),
            'editable'    => true,
        ]);

        // Une seule salle d'entrée : on éteint les autres, comme dans entree() (#50)
        if ($request->boolean('entree')) {
            DB::transaction(function () use ($salle) {
                Salle::where('entree', true)
                    ->where('id', '!=', $salle->id)
                    ->update(['entree' => false]);
                $salle->update(['entree' => true]);
            });
        }


        return redirect()->route('salles.index')
            ->with('success', 'Votre salle a été créée avec succès.');

    }


    public function update(Request $request, Salle $salle): RedirectResponse
    {
        Gate::authorize('update', $salle);

        $data = $request->validate([
            'nom'         => 'required|string|max:100',
            'theme'       => 'required|string|max:50',
            'description' => 'required|string',
            // Nouveau plan facultatif (#16) : sans fichier, on garde l'ancien
            'plan'        => 'nullable|image|mimes:jpg,jpeg,png,webp|max:2048',
        ]);

        $champs = collect($data)->only(['nom', 'theme', 'description'])->all();

        if ($request->hasFile('plan')) {
            $ancienPlan = $salle->plan_url;
            $champs['plan_url'] = $request->file('plan')->store('plans', 'public');
            // L'ancien fichier ne sert plus : on le supprime du disque public
            if ($ancienPlan && Storage::disk('public')->exists($ancienPlan)) {
                Storage::disk('public')->delete($ancienPlan);
            }
        }

        $salle->update($champs);

        return redirect()->route('salles.index')
            ->with('success', 'Salle mise à jour avec succès.');
    }

    public function destroy(Salle $salle): RedirectResponse
    {
        Gate::authorize('delete', $salle);

        $dansParcours = DB::table('parcours')
            ->where('salle_courante_id', $salle->id)
            ->orWhere('salle_suivante_id', $salle->id)
            ->exists();

        if ($salle->entree || $dansParcours) {
            return back()->withErrors(['salle' => "Suppression impossible : salle d'entrée ou présente dans le parcours."]);
        }

        $salle->oeuvres()->update(['salle_id' => null, 'coord_x' => null, 'coord_y' => null]);
        $salle->delete();

        return redirect()->route('salles.index')
            ->with('success', 'Salle supprimée avec succès.');
    }

    public function edit(Salle $salle): View
    {
        Gate::authorize('update', $salle);

        return view('salles.edit', compact('salle'));
    }

    public function index(): View
    {
        Gate::authorize('viewAny', Salle::class);

        return view('salles.index', ['salles' => Salle::orderBy('nom')->get()]);
    }

    public function entree(Salle $salle): RedirectResponse
    {
        Gate::authorize('entree', $salle);

        DB::transaction(function () use ($salle) {
            Salle::where('entree', true)
                ->where('id', '!=', $salle->id)
                ->update(['entree' => false]);

            $salle->update(['entree' => true]);
        });

        return redirect()->route('salles.index')
            ->with('success', 'La salle « ' . $salle->nom . ' » est maintenant la salle d\'entrée.');
    }

    public function verrouiller(Salle $salle): RedirectResponse
    {
        Gate::authorize('verrouiller', $salle);

        $salle->editable = ! $salle->editable;
        $salle->save();

        return redirect()->route('salles.index')
            ->with('success', 'La salle « ' . $salle->nom . ' » est maintenant ' . ($salle->editable ? 'déverrouillée.' : 'verrouillée.'));
    }

}
