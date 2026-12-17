@extends("layout.app", ['title' => 'Mon profil'])

@section("contenu")
    <section class="profil">
        <div class="profil__carte">
            <h1 class="profil__titre">Ma page</h1>

            @if ($user->avatar)
                <img class="profil__avatar" src="{{ Storage::url($user->avatar) }}" alt="Mon avatar">
            @endif

            <div class="profil__bloc">
                <h2 class="profil__sous-titre">Modifier mon profil</h2>
                <form class="profil__formulaire" method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')

                    <div class="champ">
                        <label class="champ__label" for="name">Nom</label>
                        <input class="champ__input" id="name" name="name" value="{{ $user->name }}">
                    </div>

                    <div class="champ">
                        <label class="champ__label" for="avatar">Avatar</label>
                        <input class="champ__input profil__fichier" id="avatar" type="file" name="avatar" accept="image/*">
                    </div>

                    <button class="bouton bouton--rechercher" type="submit">Enregistrer</button>
                </form>
            </div>

            <div class="profil__bloc">
                <h2 class="profil__sous-titre">Œuvres que j'aime</h2>
                <ul class="profil__liste">
                    @forelse ($aimees as $oeuvre)
                        <li class="profil__item"><a class="profil__lien" href="{{ route('oeuvres.show', $oeuvre) }}">{{ $oeuvre->nom }}</a></li>
                    @empty
                        <li class="profil__vide">Aucune.</li>
                    @endforelse
                </ul>
            </div>

            <div class="profil__bloc">
                <h2 class="profil__sous-titre">Œuvres que je n'aime pas</h2>
                <ul class="profil__liste">
                    @forelse ($pasAimees as $oeuvre)
                        <li class="profil__item"><a class="profil__lien" href="{{ route('oeuvres.show', $oeuvre) }}">{{ $oeuvre->nom }}</a></li>
                    @empty
                        <li class="profil__vide">Aucune.</li>
                    @endforelse
                </ul>
            </div>

            <div class="profil__bloc">
                <h2 class="profil__sous-titre">Mes commentaires</h2>
                <ul class="profil__liste">
                    @forelse ($commentaires as $commentaire)
                        <li class="profil__item">
                            <a class="profil__lien" href="{{ route('oeuvres.show', $commentaire->oeuvre_id) }}">{{ $commentaire->titre }}</a>
                            : {{ $commentaire->contenu }}
                        </li>
                    @empty
                        <li class="profil__vide">Aucun.</li>
                    @endforelse
                </ul>
            </div>

            @if ($commissaire)
                <div class="profil__bloc">
                    <h2 class="profil__sous-titre">Mes salles</h2>
                    <ul class="profil__liste">
                        @forelse ($salles as $salle)
                            <li class="profil__item">
                                {{ $salle->nom }}
                                <a class="profil__lien" href="{{ route('salles.edit', $salle) }}">Gérer</a>
                            </li>
                        @empty
                            <li class="profil__vide">Aucune.</li>
                        @endforelse
                    </ul>
                </div>
            @endif
        </div>
    </section>
@endsection
