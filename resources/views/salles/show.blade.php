@extends("layout.app")

@section("contenu")
    <x-visite-salle :salle="$salle" :oeuvres="$oeuvres">
        @include("partials.salles-nav")
    </x-visite-salle>
@endsection
