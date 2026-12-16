@extends("layout.app", ['title' => $salle->nom])

@section("contenu")
<div class="accueil">
    <section class="salle-page">
        <h1>{{ $salle->nom }}</h1>
        <p>{{ $salle->description }}</p>
        <div class="salle-plan" style="position: relative; height: 600px; background-image: url('{{ Storage::url($salle->plan_url) }}')">
            @foreach($salle->oeuvres as $oeuvre)
                <a href="{{ route('oeuvres.show', $oeuvre) }}" style="position: absolute; left: {{ $oeuvre->coord_x }}px; top: {{ $oeuvre->coord_y }}px;">
                    <img src="{{ Storage::url($oeuvre->thumbnail_url) }}" alt="{{ $oeuvre->nom }}">
                </a>
            @endforeach
        </div>

        <nav class="salle-suivantes" aria-label="Salles suivantes">
            @forelse($salle->suivantes as $suivante)
                <a href="{{ route('salles.show', $suivante) }}">
                    Aller vers {{ $suivante->nom }}
                </a>
            @empty
                <p>Fin de la visite.</p>
            @endforelse
        </nav>
    </section>

    @include("partials.salles-nav")
</div>
@endsection
