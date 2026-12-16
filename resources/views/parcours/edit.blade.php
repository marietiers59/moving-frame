@extends("layout.app")

@section("contenu")
    <h1>Parcours depuis « {{ $salle->nom }} »</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('parcours.update', $salle) }}">
        @csrf
        @method('PUT')

        <p>
            <label>Salles suivantes accessibles
                <select name="suivantes[]" multiple size="8">
                    @foreach ($disponibles as $s)
                        <option value="{{ $s->id }}"
                                {{ in_array($s->id, old('suivantes', $selection)) ? 'selected' : '' }}>
                            {{ $s->nom }}
                        </option>
                    @endforeach
                </select>
            </label>
        </p>
        <small>Ctrl + clic pour sélectionner plusieurs salles.</small>

        <p><button type="submit">Enregistrer</button></p>
    </form>
@endsection