@extends("layout.app")

@section("contenu")
    <img src="{{ Vite::asset('resources/images/logo.jpg') }}" alt="logo">
    <h1>MOVING FRAME</h1>
    <p>L'animation à l'ère du numérique</p>
    <a href="{{ route('salles.visite') }}">Démarrer la visite</a>
@endsection