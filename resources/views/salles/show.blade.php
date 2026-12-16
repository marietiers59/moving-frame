@extends("layout.app")

@section("contenu")
<div class="accueil">
    <section class="salle-page">
        <h1>{{ $salle->nom }}</h1>
        <p>{{ $salle->description }}</p>
        <div class="salle-plan" style="position: relative; height: 600px; background-image: url('{{ Storage::url($salle->plan_url) }}')">
            @foreach($salle->oeuvres as $oeuvre)
                <img src="{{ Storage::url($oeuvre->thumbnail_url) }}" alt="{{ $oeuvre->nom }}"
                style="position: absolute; left: {{ $oeuvre->coord_x }}px; top: {{ $oeuvre->coord_y }}px;">
            @endforeach
        </div>
    </section>

    @include("partials.salles-nav")
</div>
@endsection
