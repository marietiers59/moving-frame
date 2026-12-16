@extends("layout.app")

@section("contenu")
    <h1>Modifier la salle {{ $salle->nom }}</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('salles.update', $salle) }}">
        @csrf
        @method('PUT')
        <p><label>Nom <input type="text" name="nom" value="{{ old('nom', $salle->nom) }}"></label></p>
        <p><label>Thème <input type="text" name="theme" value="{{ old('theme', $salle->theme) }}"></label></p>
        <p><label>Description <textarea name="description">{{ old('description', $salle->description) }}</textarea></label></p>
        <p>
            <input type="hidden" name="entree" value="0">
            <label>
                <input type="checkbox" name="entree" value="1"
                        {{ old('entree', $salle->entree) ? 'checked' : '' }}>
                Salle d'entrée
            </label>
        </p>
        <button type="submit">Enregistrer</button>
    </form>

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

    <form method="POST" action="{{ route('salles.destroy', $salle) }}"
          onsubmit="return confirm('Supprimer cette salle ?');">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer la salle</button>
    </form>
@endsection