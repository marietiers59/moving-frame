@extends("layout.app")

@section("contenu")

Bienvenue {{Auth::user()->name}} sur le site du marathon du web avec le rôle {{Auth::user()->role}}.

@endsection
