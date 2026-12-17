@extends("layout.app")

@section("contenu")
<div class="accueil">
    <section class="intro">
        <h1 class="intro__titre">L'animation à l'ère du numérique</h1>
        <p class="intro__texte">
            Du premier pixel à l'intelligence artificielle, cinquante ans d'images qui bougent. 
            Prenez votre billet, faites défiler les murs, cliquez sur une œuvre.
        </p>
        <div class="intro__actions">
            <a class="btn-salles" href="{{ route('salles.visite') }}">Visiter les salles</a>
            <a class="btn-salles btn-salles--secondaire" href="https://drive.google.com/file/d/14mnW-Kli4We9_Vrq0_3ykKwjfx5qA1zC/view?usp=sharing" target="_blank" rel="noopener noreferrer" aria-label="En savoir plus (s'ouvre dans un nouvel onglet)">En savoir plus</a>
        </div>
        {{-- Rejouer l'intro (#55) : l'info-bulle au survol vient de l'attribut title --}}
        <a class="rejouer-intro" href="{{ route('entree') }}" title="Cliquer ici pour rejouer l'animation vidéo d'introduction.">
            <span class="rejouer-intro__icone" aria-hidden="true">↻</span>
            <span class="rejouer-intro__texte">Rejouer l'intro</span>
        </a>
    </section>

    @include("partials.salles-nav")
</div>
@endsection
