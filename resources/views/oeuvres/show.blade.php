@extends("layout.app", ['title' => $oeuvre->nom])

@section("contenu")
@php
    $monAvis = auth()->check() && ($vote = $oeuvre->likes()->find(auth()->id())) ? (bool) $vote->pivot->avis : null;
@endphp
<article class="oeuvre-page">
    <h1 class="oeuvre-page__titre">{{ $oeuvre->nom }}</h1>

    <div class="oeuvre-page__corps">
        <div class="oeuvre-page__media">
            @if ($oeuvre->estAudio())
                {{-- Œuvre sonore : vignette + lecteur audio personnalisé (#40) --}}
                <img src="{{ Storage::url($oeuvre->thumbnail_url) }}" alt="{{ $oeuvre->nom }}">
                @include('partials.lecteur-audio', ['pistes' => $pistes, 'debut' => $debut])
            @elseif (str_ends_with($oeuvre->media_url, '.mp4'))
                <video controls poster="{{ Storage::url($oeuvre->thumbnail_url) }}" src="{{ Storage::url($oeuvre->media_url) }}" aria-label="{{ $oeuvre->nom }}"></video>
            @else
                <img src="{{ Storage::url($oeuvre->media_url) }}" alt="{{ $oeuvre->nom }}">
            @endif
        </div>

        <div class="oeuvre-page__infos">
            <p class="oeuvre-page__auteur">{{ $oeuvre->auteur }}</p>
            {{-- Une œuvre peut ne plus avoir de salle si la sienne a été supprimée (#49) --}}
            <p class="oeuvre-page__meta">Thème : {{ $oeuvre->theme ?? $oeuvre->salle?->theme ?? 'non renseigné' }}</p>
            <p class="oeuvre-page__texte">{{ $oeuvre->description }}</p>

            {{-- Gestion de l'œuvre : modifier (#20), exposer ou retirer (#21), supprimer (#22) --}}
            <div class="oeuvre-page__gestion">
                @can('update', $oeuvre)
                    <a class="bouton bouton--secondaire oeuvre-page__modifier" href="{{ route('oeuvres.edit', $oeuvre) }}">Modifier l'œuvre</a>
                @endcan

                @if (is_null($oeuvre->salle_id) && $salles->isNotEmpty())
                    @if ($errors->any())
                        <ul class="oeuvre-page__erreurs">
                            @foreach ($errors->all() as $erreur)
                                <li>{{ $erreur }}</li>
                            @endforeach
                        </ul>
                    @endif

                    <form class="oeuvre-page__exposer" action="{{ route('oeuvres.expose', $oeuvre) }}" method="POST">
                        @csrf
                        <label for="salle_id">Salle</label>
                        <select id="salle_id" name="salle_id" required>
                            @foreach ($salles as $choix)
                                <option value="{{ $choix->id }}" @selected(old('salle_id') == $choix->id)>{{ $choix->nom }}</option>
                            @endforeach
                        </select>
                        <label for="coord_x">Coordonnée X</label>
                        <input id="coord_x" name="coord_x" type="number" min="0" value="{{ old('coord_x') }}" required>
                        <label for="coord_y">Coordonnée Y</label>
                        <input id="coord_y" name="coord_y" type="number" min="0" value="{{ old('coord_y') }}" required>
                        <button class="bouton" type="submit">Exposer dans la salle</button>
                    </form>
                @endif

                @can('removeFromSalle', $oeuvre)
                    <form class="oeuvre-page__retirer" action="{{ route('oeuvres.retirer', $oeuvre) }}" method="POST">
                        @csrf
                        @method('PATCH')
                        <button class="bouton bouton--secondaire" type="submit">Retirer de la salle</button>
                    </form>
                @endcan

                @can('delete', $oeuvre)
                    <form class="oeuvre-page__supprimer" action="{{ route('oeuvres.destroy', $oeuvre) }}" method="POST"
                          onsubmit="return confirm('Voulez-vous vraiment supprimer cette œuvre ? Cette action est irréversible.');">
                        @csrf
                        @method('DELETE')
                        <button class="bouton bouton--danger" type="submit">Supprimer l'œuvre</button>
                    </form>
                @endcan
            </div>

            <h2 class="oeuvre-page__titre-section">Tags</h2>
            @if ($oeuvre->tags->isNotEmpty())
                {{-- Une liste annonce le nombre de tags aux lecteurs d'écran (RGAA 9.3) --}}
                <ul class="oeuvre-page__tags">
                    @foreach ($oeuvre->tags as $tag)
                        <li>{{ $tag->intitule }}</li>
                    @endforeach
                </ul>
            @else
                <p>Aucun tag.</p>
            @endif

            {{-- Statistiques de l'œuvre (#30) : note moyenne des commentaires. --}}
            <section class="oeuvre-page__statistiques" aria-labelledby="titre-statistiques">
                <h2 class="oeuvre-page__titre-section" id="titre-statistiques">Statistiques</h2>
                @if ($noteMoyenne === null)
                    <p class="oeuvre-page__note">Pas encore de note.</p>
                @else
                    <p class="oeuvre-page__note">
                        Note moyenne : <data value="{{ $noteMoyenne }}">{{ number_format($noteMoyenne, 1, ',', ' ') }}</data>/5
                        ({{ $nbNotes }} {{ $nbNotes > 1 ? 'notes' : 'note' }})
                    </p>
                @endif
            </section>

            {{-- Les compteurs de likes et dislikes sont dans cette section : le vote se fait sans recharger la page --}}
            <section id="avis" class="oeuvre-page__avis" aria-label="Avis des visiteurs">
                @auth
                    <form method="POST" action="{{ route('oeuvres.avis', $oeuvre) }}" class="oeuvre-page__votes">
                        @csrf
                        <button class="coeur-bouton" type="submit" name="avis" value="1" aria-label="J'aime ({{ $likes }} {{ $likes > 1 ? 'likes' : 'like' }})" aria-pressed="{{ $monAvis === true ? 'true' : 'false' }}">
                            <i class="fa-solid fa-heart" aria-hidden="true"></i> {{ $likes }}
                        </button>
                        <button class="coeur-bouton" type="submit" name="avis" value="0" aria-label="J'aime pas ({{ $dislikes }} {{ $dislikes > 1 ? 'dislikes' : 'dislike' }})" aria-pressed="{{ $monAvis === false ? 'true' : 'false' }}">
                            <i class="fa-solid fa-heart-crack" aria-hidden="true"></i> {{ $dislikes }}
                        </button>
                    </form>
                @else
                    <p class="oeuvre-page__compteurs">
                        {{ $likes }} {{ $likes > 1 ? 'likes' : 'like' }},
                        {{ $dislikes }} {{ $dislikes > 1 ? 'dislikes' : 'dislike' }}
                    </p>
                    <a class="btn-salles" href="{{ route('login') }}">Connecte-toi pour aimer et commenter</a>
                @endauth
            </section>
        </div>
    </div>

    <section id="commentaires" class="oeuvre-panneau oeuvre-page__commentaires" aria-labelledby="titre-commentaires">
        <h2 class="oeuvre-page__titre-section" id="titre-commentaires">Commentaires</h2>

        @forelse ($oeuvre->commentaires as $commentaire)
            <div class="oeuvre-page__commentaire">
                <h3>{{ $commentaire->titre }} - {{ $commentaire->note }}/5</h3>
                <p>Par {{ $commentaire->user->name }}</p>
                <p>{{ $commentaire->contenu }}</p>

                @can('update', $commentaire)
                    <p class="oeuvre-page__actions">
                        <a href="{{ route('commentaires.edit', $commentaire) }}"
                           aria-label="Modifier le commentaire « {{ $commentaire->titre }} »">Modifier</a>

                        <form method="POST" action="{{ route('commentaires.destroy', $commentaire) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" aria-label="Supprimer le commentaire « {{ $commentaire->titre }} »">Supprimer</button>
                        </form>
                    </p>
                @endcan
            </div>
        @empty
            <p>Aucun commentaire pour le moment.</p>
        @endforelse

        @auth
        @if ($oeuvre->commentaires->where('user_id', auth()->id())->isEmpty())
            <h3 class="oeuvre-page__sous-titre">Ajouter un commentaire</h3>

            <form class="oeuvre-page__formulaire" method="POST" action="{{ route('commentaires.store', $oeuvre) }}">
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
                <button class="bouton" type="submit">Publier</button>
            </form>
        @else
            <p>Vous avez déjà commenté cette œuvre.</p>
        @endif
        @endauth
    </section>

    {{-- Œuvres similaires (#28) : tags communs et/ou même thème --}}
    <section class="oeuvre-panneau" aria-labelledby="titre-similaires">
        <h2 class="oeuvre-page__titre-section" id="titre-similaires">Œuvres similaires</h2>
        @if ($similaires->isNotEmpty())
            <ul class="oeuvres-similaires__liste">
                @foreach ($similaires as $similaire)
                    <li class="oeuvres-similaires__item">
                        <a href="{{ route('oeuvres.show', $similaire) }}">
                            <img src="{{ Storage::url($similaire->thumbnail_url) }}" alt="">
                            <span>{{ $similaire->nom }}</span>
                        </a>
                        <p class="oeuvres-similaires__raison">
                            @if ($similaire->tags_communs_count > 0)
                                {{ $similaire->tags_communs_count }} {{ $similaire->tags_communs_count > 1 ? 'tags communs' : 'tag commun' }}
                            @endif
                            @if ($similaire->salle?->theme === $oeuvre->salle?->theme)
                                {{ $similaire->tags_communs_count > 0 ? ', ' : '' }}même thème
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
        <a class="oeuvre-page__retour" href="{{ route('salles.show', $oeuvre->salle) }}">Retour à la salle</a>
    @endif
</article>
@endsection
