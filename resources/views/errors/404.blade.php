@extends('layout.app', ['title' => 'Page introuvable – Moving Frame'])

@section('contenu')
    <section class="erreur">
        {{-- Illustration découpée en calques pour l'animer : fond, texte, perso, pancarte qui se balance --}}
        <div class="erreur__scene" aria-hidden="true">
            <img class="erreur__fond" src="{{ Vite::asset('resources/images/page404-fond.jpg') }}" alt="">
            <p class="erreur__code">Erreur 404</p>
            <img class="erreur__perso" src="{{ Vite::asset('resources/images/page404-perso.png') }}" alt="">
            <img class="erreur__pancarte" src="{{ Vite::asset('resources/images/page404-pancarte.png') }}" alt="">
        </div>

        <div class="erreur__carte">
            <h1 class="erreur__titre">Cette salle n'existe pas</h1>
            <p class="erreur__texte">La page demandée est introuvable ou a été déplacée.</p>
            <a class="btn-salles" href="{{ route('accueil') }}">Page d'accueil</a>
        </div>
    </section>
@endsection
