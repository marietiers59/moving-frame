@extends("layout.app", ['title' => 'Liste des salles'])

@section("contenu")
    <h1>Liste des salles</h1>

    @if (session('success')) <p role="status">{{ session('success') }}</p> @endif

    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    @can('create', App\Models\Salle::class)
        <p><a href="{{ route('salles.create') }}">Créer une salle</a></p>
    @endcan

    {{-- aria-label donne un titre au tableau sans rien changer à l'affichage (RGAA 5.4) --}}
    <table aria-label="Salles du musée">
        <thead>
        <tr><th scope="col">Nom</th><th scope="col">Thème</th><th scope="col">Entrée</th><th scope="col">Éditable</th><th scope="col">Actions</th></tr>
        </thead>
        <tbody>
        @foreach ($salles as $salle)
            <tr>
                <td><a href="{{ route('salles.show', $salle) }}">{{ $salle->nom }}</a></td>
                <td>{{ $salle->theme }}</td>
                <td>{{ $salle->entree ? 'Oui' : 'Non' }}</td>
                <td>{{ $salle->editable ? 'Oui' : 'Non' }}</td>
                <td>
                    @can('update', $salle)
                        <a href="{{ route('salles.edit', $salle) }}" aria-label="Modifier la salle {{ $salle->nom }}">Modifier</a>
                    @endcan
                        <form method="POST" action="{{ route('salles.entree', $salle) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit" aria-label="Définir la salle {{ $salle->nom }} comme entrée">Définir comme entrée</button>
                        </form>

                        @can('verrouiller', $salle)
                            <form method="POST" action="{{ route('salles.verrouiller', $salle) }}" style="display:inline">
                                @csrf
                                @method('PATCH')
                                <button type="submit">
                                    {{ $salle->editable ? 'Verrouiller' : 'Déverrouiller' }}
                                </button>
                            </form>
                        @endcan

                        @unless ($salle->editable)
                            <span>🔒 Verrouillée</span>
                        @endunless

                        @can('update', $salle)
                            <a href="{{ route('parcours.edit', $salle) }}" aria-label="Définir le parcours de la salle {{ $salle->nom }}">Définir le parcours</a>
                            {{-- Glisser-déposer des œuvres sur le plan (#29) --}}
                            <a href="{{ route('salles.placement', $salle) }}" aria-label="Placer les œuvres de la salle {{ $salle->nom }}">Placer les œuvres</a>
                        @endcan
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection