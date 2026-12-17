@extends("layout.app")

@section("contenu")
    <x-visite-salle :salle="$salle" :oeuvres="$oeuvres">
        @include("partials.salles-nav")

        {{-- Parcours : salles voisines, affichées de part et d'autre de la barre du bas --}}
        <x-slot:precedentes>
            @foreach($salle->precedentes->take(1) as $precedente)
                <a class="btn-salles visite-salle-lien" href="{{ route('salles.show', $precedente) }}" aria-label="Salle précédente : {{ $precedente->nom }}">
                    <svg class="visite-salle-lien__fleche" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M19 12H5M11 6l-6 6 6 6"/></svg>
                    <span class="visite-salle-lien__texte">Salle précédente ({{ $precedente->id }})</span>
                </a>
            @endforeach
        </x-slot:precedentes>

        <x-slot:suivantes>
            @foreach($salle->suivantes->take(1) as $suivante)
                <a class="btn-salles visite-salle-lien" href="{{ route('salles.show', $suivante) }}" aria-label="Salle suivante : {{ $suivante->nom }}">
                    <svg class="visite-salle-lien__fleche" viewBox="0 0 24 24" aria-hidden="true" focusable="false"><path d="M5 12h14M13 6l6 6-6 6"/></svg>
                    <span class="visite-salle-lien__texte">Salle suivante ({{ $suivante->id }})</span>
                </a>
            @endforeach
        </x-slot:suivantes>
    </x-visite-salle>
@endsection
