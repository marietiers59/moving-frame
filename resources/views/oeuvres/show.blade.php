@extends("layout.app")

@section("contenu")
    <h1>{{ $oeuvre->nom }}</h1>
    <img src="{{ Storage::url($oeuvre->media_url) }}" alt="{{ $oeuvre->nom }}">
    <p>Auteur : {{ $oeuvre->auteur }}</p>
    <p>Thème : {{ $oeuvre->salle->theme }}</p>
    <p>{{ $oeuvre->description }}</p>

    <h2>Tags</h2>
    @forelse ($oeuvre->tags as $tag)
        <span>{{ $tag->intitule }}</span>
    @empty
        <p>Aucun tag.</p>
    @endforelse

    @if ($oeuvre->likes->count() > 1)
        <p>{{ $oeuvre->likes->count() }} likes</p>
    @else
        <p>{{ $oeuvre->likes->count() }} like</p>
    @endif

    <h2>Commentaires</h2>
    @forelse ($oeuvre->commentaires as $commentaire)
        <h3>{{ $commentaire->titre }} ({{ $commentaire->user->name }})</h3>
        <p>{{ $commentaire->contenu }}</p>
    @empty
        <p>Aucun commentaire.</p>
    @endforelse

    <a href="{{ route('salles.show', $oeuvre->salle_id) }}">Retour à la salle</a>
@endsection