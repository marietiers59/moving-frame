@extends("layout.app")

@section("contenu")
    <x-visite-salle :salle="$salle" :oeuvres="$oeuvres">
        @include("partials.salles-nav")

        {{-- Parcours : salles voisines, sous la liste des salles --}}
        @foreach($salle->precedentes->take(1) as $precedente)
            <a class="btn-salles btn-salles--parcours" href="{{ route('salles.show', $precedente) }}" aria-label="Salle précédente : salle {{ $precedente->id }}, {{ $precedente->nom }}">
                <span>← Salle {{ $precedente->id }} - {{ $precedente->nom }}</span>
            </a>
        @endforeach
        @foreach($salle->suivantes->take(1) as $suivante)
            <a class="btn-salles btn-salles--parcours" href="{{ route('salles.show', $suivante) }}" aria-label="Salle suivante : salle {{ $suivante->id }}, {{ $suivante->nom }}">
                <span>Salle {{ $suivante->id }} - {{ $suivante->nom }} →</span>
            </a>
        @endforeach
    </x-visite-salle>
@endsection
