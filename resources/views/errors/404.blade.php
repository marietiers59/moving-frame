@extends('layout.app', ['title' => 'Page introuvable – Moving Frame'])

@section('contenu')
    <main class="erreur">
        <p class="erreur__code">404</p>
        <h1 class="erreur__titre">Cette salle n'existe pas</h1>
        <p class="erreur__texte">La page demandée est introuvable ou a été déplacée.</p>
        <a class="erreur__lien" href="{{ route('accueil') }}">Retour à l'accueil du musée</a>
    </main>
@endsection
