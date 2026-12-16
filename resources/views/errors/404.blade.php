@extends('layout.app', ['title' => 'Page introuvable – Moving Frame'])

{{-- Style propre à la page 404 (visuel MMI, #39) : chargé seulement ici --}}
@push('styles')
    @vite('resources/css/erreur-404.css')
@endpush

@section('contenu')
    <section class="erreur" aria-labelledby="erreur-titre">
        <img class="erreur__illustration" src="{{ Vite::asset('resources/images/erreur-404.png') }}"
             alt="Illustration : « ERROR 404 » au-dessus du guichet du musée, fermé par une pancarte « CLOSED »"
             width="2400" height="1500">
        <div class="erreur__panneau">
            <p class="erreur__code">Erreur 404</p>
            <h1 class="erreur__titre" id="erreur-titre">Cette salle n'existe pas</h1>
            <p class="erreur__texte">La page demandée est introuvable ou a été déplacée.</p>
            <a class="erreur__lien" href="{{ route('accueil') }}">Retour à l'accueil du musée</a>
        </div>
    </section>
@endsection
