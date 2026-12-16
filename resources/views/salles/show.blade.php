@extends("layout.app")

@section("contenu")
    <h1>{{ $salle->nom }}</h1>
    <p>{{ $salle->description }}</p>
    <div class="salle-plan" style="background-image: url('{{ Storage::url($salle->plan_url) }}')"></div>
@endsection