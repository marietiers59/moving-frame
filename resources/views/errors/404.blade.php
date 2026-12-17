@extends('layout.app', ['title' => 'Page introuvable – Moving Frame'])

@section('contenu')
    <section class="erreur">
        <div class="erreur__carte">
            <h1 class="erreur__titre">Cette salle n'existe pas</h1>
            <p class="erreur__texte">La page demandée est introuvable ou a été déplacée.</p>
            <a class="btn-salles" href="{{ route('accueil') }}">Page d'accueil</a>
        </div>
    </section>
@endsection
