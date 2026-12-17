@extends("layout.app", ['title' => 'Liste des salles'])

@section("contenu")
    <section class="admin">
        <div class="admin__carte">
            <h1 class="admin__titre">Liste des salles</h1>

            @if (session('success'))
                <p class="admin__message admin__message--succes" role="status">{{ session('success') }}</p>
            @endif

            @if ($errors->any())
                <ul class="admin__message admin__message--erreur" role="alert">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            @endif

            @can('create', App\Models\Salle::class)
                <p><a class="bouton" href="{{ route('salles.create') }}">Créer une salle</a></p>
            @endcan

            {{-- aria-label donne un titre au tableau sans rien changer à l'affichage (RGAA 5.4) --}}
            <div class="admin__table-wrap">
                <table class="admin__table" aria-label="Salles du musée">
                    <thead>
                    <tr><th scope="col">Nom</th><th scope="col">Thème</th><th scope="col">Entrée</th><th scope="col">Éditable</th><th scope="col">Actions</th></tr>
                    </thead>
                    <tbody>
                    @foreach ($salles as $salle)
                        <tr>
                            <td data-label="Nom"><a href="{{ route('salles.show', $salle) }}">{{ $salle->nom }}</a></td>
                            <td data-label="Thème">{{ $salle->theme }}</td>
                            <td data-label="Entrée">{{ $salle->entree ? 'Oui' : 'Non' }}</td>
                            <td data-label="Éditable">{{ $salle->editable ? 'Oui' : 'Non' }}</td>
                            <td data-label="Actions"><div class="admin__actions-ligne">
                                @can('update', $salle)
                                    <a class="bouton bouton--petit bouton--secondaire" href="{{ route('salles.edit', $salle) }}" aria-label="Modifier la salle {{ $salle->nom }}">Modifier</a>
                                @endcan
                                <form method="POST" action="{{ route('salles.entree', $salle) }}">
                                    @csrf
                                    @method('PATCH')
                                    <button class="bouton bouton--petit bouton--secondaire" type="submit" aria-label="Définir la salle {{ $salle->nom }} comme entrée">Définir comme entrée</button>
                                </form>

                                @can('verrouiller', $salle)
                                    <form method="POST" action="{{ route('salles.verrouiller', $salle) }}">
                                        @csrf
                                        @method('PATCH')
                                        <button class="bouton bouton--petit bouton--secondaire" type="submit">
                                            {{ $salle->editable ? 'Verrouiller' : 'Déverrouiller' }}
                                        </button>
                                    </form>
                                @endcan

                                @unless ($salle->editable)
                                    <span>Verrouillée</span>
                                @endunless

                                @can('update', $salle)
                                    <a class="bouton bouton--petit bouton--secondaire" href="{{ route('parcours.edit', $salle) }}" aria-label="Définir le parcours de la salle {{ $salle->nom }}">Définir le parcours</a>
                                    {{-- Glisser-déposer des œuvres sur le plan (#29) --}}
                                    <a class="bouton bouton--petit bouton--secondaire" href="{{ route('salles.placement', $salle) }}" aria-label="Placer les œuvres de la salle {{ $salle->nom }}">Placer les œuvres</a>
                                @endcan
                            </div></td>
                        </tr>
                    @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </section>
@endsection
