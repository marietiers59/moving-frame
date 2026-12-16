@extends("layout.app", ['title' => $oeuvre->nom])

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
    @if ($oeuvre->tags->isNotEmpty())
        {{-- Une liste annonce le nombre de tags aux lecteurs d'écran (RGAA 9.3) --}}
        <ul class="oeuvre__tags">
            @foreach ($oeuvre->tags as $tag)
                <li>{{ $tag->intitule }}</li>
            @endforeach
        </ul>
    @else
        <p>Aucun tag.</p>
    @endif

    <section id="avis" aria-label="Avis des visiteurs">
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
                <button type="submit" name="avis" value="1">J'aime</button>
                <button type="submit" name="avis" value="0">Je n'aime pas</button>
            </form>
        @endauth
    </section>

    <h2>Commentaires</h2>

    @foreach ($oeuvre->commentaires as $commentaire)
        <h3>{{ $commentaire->titre }} - {{ $commentaire->note }}/5</h3>
        <p>Par {{ $commentaire->user->name }}</p>
        <p>{{ $commentaire->contenu }}</p>

        @can('update', $commentaire)
            <a href="{{ route('commentaires.edit', $commentaire) }}"
               aria-label="Modifier le commentaire « {{ $commentaire->titre }} »">Modifier</a>

            <form method="POST" action="{{ route('commentaires.destroy', $commentaire) }}">
                @csrf
                @method('DELETE')
                <button type="submit" aria-label="Supprimer le commentaire « {{ $commentaire->titre }} »">Supprimer</button>
            </form>
        @endcan
    @endforeach

    @auth
        <h3>Ajouter un commentaire</h3>

        <form method="POST" action="{{ route('commentaires.store', $oeuvre) }}">
            @csrf
            {{-- Un placeholder disparaît à la saisie et ne suffit pas comme étiquette (RGAA 11.1) :
                 aria-label donne un nom au champ sans changer l'affichage. --}}
            <input name="titre" placeholder="Titre" aria-label="Titre du commentaire" required>
            <textarea name="contenu" placeholder="Votre commentaire" aria-label="Votre commentaire" required></textarea>
            <input type="number" name="note" min="0" max="5" placeholder="Note" aria-label="Note sur 5" required>
            <button type="submit">Publier</button>
        </form>
    @endauth

    <a href="{{ route('salles.show', $oeuvre->salle_id) }}">Retour à la salle</a>
@endsection