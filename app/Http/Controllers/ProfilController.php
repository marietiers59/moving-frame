<?php

namespace App\Http\Controllers;

use App\Role;
use Illuminate\Http\Request;

class ProfilController extends Controller
{
    public function show(Request $request)
    {
        $user = $request->user();

        return view('profil', [
            'user' => $user,
            'aimees' => $user->likes()->wherePivot('avis', true)->get(),
            'pasAimees' => $user->likes()->wherePivot('avis', false)->get(),
            'commentaires' => $user->commentaires,
            'salles' => $user->salles,
            'commissaire' => $user->role === Role::COMMISSAIRE,
        ]);
    }

    public function update(Request $request)
    {
        $request->validate([
            'name' => 'required|max:255',
            'avatar' => 'nullable|image|max:2048',
        ]);

        $user = $request->user();
        $user->name = $request->name;

        if ($request->hasFile('avatar')) {
            $user->avatar = $request->file('avatar')->store('images/avatars', 'public');
        }

        $user->save();

        return back();
    }
}
