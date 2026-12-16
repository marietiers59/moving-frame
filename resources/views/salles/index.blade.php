@extends("layout.app")

@section("contenu")
    <h1>Liste des salles</h1>

    @if (session('success')) <p>{{ session('success') }}</p> @endif

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    @can('create', App\Models\Salle::class)
        <p><a href="{{ route('salles.create') }}">Créer une salle</a></p>
    @endcan

    <table>
        <thead>
        <tr><th>Nom</th><th>Thème</th><th>Entrée</th><th>Éditable</th><th>Actions</th></tr>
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
                        <a href="{{ route('salles.edit', $salle) }}">Modifier</a>
                    @endcan
                        <form method="POST" action="{{ route('salles.entree', $salle) }}">
                            @csrf
                            @method('PATCH')
                            <button type="submit">Définir comme entrée</button>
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
                            <a href="{{ route('parcours.edit', $salle) }}">Définir le parcours</a>
                        @endcan
                </td>
            </tr>
        @endforeach
        </tbody>
    </table>
@endsection