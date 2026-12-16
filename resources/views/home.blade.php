@extends("layout.app", ['title' => 'Mon espace'])

@section("contenu")

Bienvenue {{Auth::user()->name}} sur le site du marathon du web avec le rôle {{Auth::user()->role}}.

@endsection
