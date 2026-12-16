<?php

namespace App\Http\Controllers;

use App\Models\Oeuvre;
use Illuminate\Http\Request;

class OeuvreController extends Controller
{
    public function show(Oeuvre $oeuvre)
    {
        return view('oeuvres.show', [
            'oeuvre' => $oeuvre,
            'likes' => $oeuvre->likes()->wherePivot('avis', true)->count(),
            'dislikes' => $oeuvre->likes()->wherePivot('avis', false)->count(),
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

        return back();
    }

    public function annulerAvis(Request $request, Oeuvre $oeuvre){
        $oeuvre->likes()->detach($request->user()->id);
        return back();
    }
}
