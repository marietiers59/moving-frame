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
    {{-- Une œuvre peut ne plus avoir de salle si la sienne a été supprimée (#49) --}}
    <p>Thème : {{ $oeuvre->salle?->theme ?? 'aucune salle pour le moment' }}</p>
    <p>{{ $oeuvre->description }}</p>

    @can('update', $oeuvre)
        <a href="{{ route('oeuvres.edit', $oeuvre) }}" class="btn btn-primary">
            Modifier l'œuvre
        </a>
    @endcan

    @if (is_null($oeuvre->salle_id) && $salles->isNotEmpty())
        @if ($errors->any())
            <ul>
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        @endif

        <form action="{{ route('oeuvres.expose', $oeuvre) }}" method="POST">
            @csrf

            <div>
                <label for="salle_id">Salle</label>
                <select id="salle_id" name="salle_id" required>
                    @foreach ($salles as $choix)
                        <option value="{{ $choix->id }}" @selected(old('salle_id') == $choix->id)>{{ $choix->nom }}</option>
                    @endforeach
                </select>
            </div>

            <div>
                <label for="coord_x">Coordonnée X</label>
                <input id="coord_x" name="coord_x" type="number" min="0" value="{{ old('coord_x') }}" required>
            </div>

            <div>
                <label for="coord_y">Coordonnée Y</label>
                <input id="coord_y" name="coord_y" type="number" min="0" value="{{ old('coord_y') }}" required>
            </div>

            <button type="submit">Exposer dans la salle</button>
        </form>
    @endif

    @can('removeFromSalle', $oeuvre)
        <form action="{{ route('oeuvres.retirer', $oeuvre) }}" method="POST">
            @csrf
            @method('PATCH')
            <button type="submit">Retirer de la salle</button>
        </form>
    @endcan

    @can('delete', $oeuvre)
        <form action="{{ route('oeuvres.destroy', $oeuvre) }}" method="POST"
              onsubmit="return confirm('Voulez-vous vraiment supprimer cette œuvre ? Cette action est irréversible.');">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">
                Supprimer l'œuvre
            </button>
        </form>
    @endcan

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

    {{-- Statistiques de l'œuvre (#30) : note moyenne des commentaires.
         Les compteurs de likes et dislikes sont dans la section #avis juste en dessous,
         car le formulaire J'aime la recharge sans recharger la page. --}}
    <section class="oeuvre__statistiques" aria-labelledby="titre-statistiques">
        <h2 id="titre-statistiques">Statistiques</h2>
        @if ($noteMoyenne === null)
            <p class="oeuvre__note-moyenne">Pas encore de note.</p>
        @else
            <p class="oeuvre__note-moyenne">
                Note moyenne : <data value="{{ $noteMoyenne }}">{{ number_format($noteMoyenne, 1, ',', ' ') }}</data>/5
                ({{ $nbNotes }} {{ $nbNotes > 1 ? 'notes' : 'note' }})
            </p>
        @endif
    </section>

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

    @forelse ($oeuvre->commentaires as $commentaire)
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
    @empty
        <p>Aucun commentaire pour le moment.</p>
    @endforelse

    @auth
    @if ($oeuvre->commentaires->where('user_id', auth()->id())->isEmpty())
        <h3>Ajouter un commentaire</h3>

        <form method="POST" action="{{ route('commentaires.store', $oeuvre) }}">
            @csrf
            {{-- Un placeholder disparaît à la saisie et ne suffit pas comme étiquette (RGAA 11.1) :
                 aria-label donne un nom au champ sans changer l'affichage.
                 old() garde la saisie et @error affiche le message si la validation échoue. --}}
            <input name="titre" placeholder="Titre" aria-label="Titre du commentaire" value="{{ old('titre') }}" required>
            @error('titre') <p role="alert">{{ $message }}</p> @enderror
            <textarea name="contenu" placeholder="Votre commentaire" aria-label="Votre commentaire" required>{{ old('contenu') }}</textarea>
            @error('contenu') <p role="alert">{{ $message }}</p> @enderror
            <input type="number" name="note" min="0" max="5" placeholder="Note" aria-label="Note sur 5" value="{{ old('note') }}" required>
            @error('note') <p role="alert">{{ $message }}</p> @enderror
            <button type="submit">Publier</button>
        </form>
    @else
        <p>Vous avez déjà commenté cette œuvre.</p>
    @endif
    @endauth

    {{-- Œuvres similaires (#28) : tags communs et/ou même thème --}}
    <section class="oeuvres-similaires" aria-labelledby="titre-similaires">
        <h2 id="titre-similaires">Œuvres similaires</h2>
        @if ($similaires->isNotEmpty())
            <ul class="oeuvres-similaires__liste">
                @foreach ($similaires as $similaire)
                    <li class="oeuvres-similaires__item">
                        <a href="{{ route('oeuvres.show', $similaire) }}">
                            <img src="{{ Storage::url($similaire->thumbnail_url) }}" alt="">
                            {{ $similaire->nom }}
                        </a>
                        <p class="oeuvres-similaires__raison">
                            @if ($similaire->tags_communs_count > 0)
                                {{ $similaire->tags_communs_count }} {{ $similaire->tags_communs_count > 1 ? 'tags communs' : 'tag commun' }}
                            @endif
                            @if ($similaire->salle?->theme === $oeuvre->salle?->theme)
                                · même thème
                            @endif
                        </p>
                    </li>
                @endforeach
            </ul>
        @else
            <p>Aucune œuvre similaire pour le moment.</p>
        @endif
    </section>

    @if ($oeuvre->salle)
        <a href="{{ route('salles.show', $oeuvre->salle) }}">Retour à la salle</a>
    @endif
@endsection