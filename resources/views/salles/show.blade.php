@extends("layout.app")

@section("contenu")
    <x-visite-salle :salle="$salle" :oeuvres="$oeuvres">
        @include("partials.salles-nav")

        {{-- Parcours : salles accessibles depuis celle-ci --}}
        @foreach($salle->suivantes as $suivante)
            <a class="btn-salles" href="{{ route('salles.show', $suivante) }}">Aller vers {{ $suivante->nom }}</a>
        @endforeach
    </x-visite-salle>
@endsection
