@extends("layout.app", ['title' => 'Modifier la salle ' . $salle->nom])

@section("contenu")
    <h1>Modifier la salle {{ $salle->nom }}</h1>

    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('salles.update', $salle) }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <p><label>Nom <input type="text" name="nom" value="{{ old('nom', $salle->nom) }}"></label></p>
        <p><label>Thème <input type="text" name="theme" value="{{ old('theme', $salle->theme) }}"></label></p>
        <p><label>Description <textarea name="description">{{ old('description', $salle->description) }}</textarea></label></p>
        {{-- Changer le plan, avec aperçu avant validation (#16). Laisser vide garde le plan actuel. --}}
        @include('partials.apercu-plan', ['urlActuelle' => Storage::url($salle->plan_url)])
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


    <form method="POST" action="{{ route('salles.destroy', $salle) }}"
          onsubmit="return confirm('Supprimer cette salle ?');">
        @csrf
        @method('DELETE')
        <button type="submit">Supprimer la salle</button>
    </form>
@endsection