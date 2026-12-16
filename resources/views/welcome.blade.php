@extends("layout.app")

@section("contenu")
<div class="accueil">
    <section class="intro">
        <h1 class="intro__titre">L'art à l'ère du numérique</h1>
        <p class="intro__texte">
            Œuvres génératives et créations en réseau. Un lieu pour voir, toucher et
            traverser l'image en mouvement.
        </p>
        <a class="btn-salles" href="{{ route('salles.visite') }}">Découvrir les différentes salles</a>
    </section>

    @include("partials.salles-nav")
</div>
@endsection
