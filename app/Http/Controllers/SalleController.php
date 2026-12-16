<?php

namespace App\Http\Controllers;

use App\Models\Salle;
use Illuminate\Http\Request;

class SalleController extends Controller
{
    public function show(Salle $salle){
        return view('salles.show', ['salle' => $salle]);
    }

    public function visite(Salle $salle){
        $salle = Salle::where('entree', true)->firstOrFail();
        return redirect()->route('salles.show', $salle);
    }
}
