@extends("layout.app")

@section("contenu")
<div class="accueil">
    <section class="intro">
        <h1 class="intro__titre">L'animation à l'ère du numérique</h1>
        <p class="intro__texte">
            Du premier pixel à l'intelligence artificielle, cinquante ans d'images qui bougent. 
            Prenez votre billet, faites défiler les murs, cliquez sur une œuvre.
        </p>
        <a class="btn-salles" href="{{ route('salles.visite') }}">Visiter les salles</a>
    </section>

    @include("partials.salles-nav")
</div>
@endsection
