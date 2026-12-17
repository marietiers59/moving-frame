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
            <a class="btn-salles btn-salles--secondaire" href="https://drive.google.com/drive/folders/1mYQMWE8rgAAfK5xnNEhEx1tVkwKOMwYV" target="_blank" rel="noopener noreferrer" aria-label="En savoir plus (s'ouvre dans un nouvel onglet)">En savoir plus</a>
        </div>
    </section>

    @include("partials.salles-nav")
</div>
@endsection
