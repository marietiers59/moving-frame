@extends("layout.app")

@section("contenu")
    <h1>{{ $oeuvre->nom }}</h1>
    @if ($oeuvre->estAudio())
        {{-- Œuvre sonore : vignette + lecteur audio personnalisé (#40) --}}
        <img src="{{ Storage::url($oeuvre->thumbnail_url) }}" alt="{{ $oeuvre->nom }}">
        @include('partials.lecteur-audio', ['pistes' => $pistes, 'debut' => $debut])
    @else
        <img src="{{ Storage::url($oeuvre->media_url) }}" alt="{{ $oeuvre->nom }}">
    @endif
    <p>Auteur : {{ $oeuvre->auteur }}</p>
    <p>Thème : {{ $oeuvre->salle->theme }}</p>
    <p>{{ $oeuvre->description }}</p>

    <h2>Tags</h2>
    @forelse ($oeuvre->tags as $tag)
        <span>{{ $tag->intitule }}</span>
    @empty
        <p>Aucun tag.</p>
    @endforelse

    <div id="avis">
        @if ($likes > 1)
            <p>{{ $likes }} likes</p>
        @else
            <p>{{ $likes }} like</p>
        @endif

        @if ($dislikes > 1)
            <p>{{ $dislikes }} dislikes</p>
        @else
            <p>{{ $dislikes }} dislike</p>
        @endif

        @auth
            <form method="POST" action="{{ route('oeuvres.avis', $oeuvre) }}">
                @csrf
                <button name="avis" value="1">J'aime</button>
                <button name="avis" value="0">J'aime pas</button>
            </form>
        @endauth
    </div>

    <h2>Commentaires</h2>
    @forelse ($oeuvre->commentaires as $commentaire)
        <h3>{{ $commentaire->titre }} ({{ $commentaire->user->name }})</h3>
        <p>{{ $commentaire->contenu }}</p>
    @empty
        <p>Aucun commentaire.</p>
    @endforelse

    <a href="{{ route('salles.show', $oeuvre->salle_id) }}">Retour à la salle</a>
@endsection