@extends("layout.app", ['title' => 'Créer une salle'])

@section("contenu")
    <h1>Créer une salle</h1>

    @if ($errors->any())
        <ul role="alert">
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('salles.store') }}" enctype="multipart/form-data">
        @csrf
        <p><label>Nom <input type="text" name="nom" value="{{ old('nom') }}"></label></p>
        <p><label>Thème <input type="text" name="theme" value="{{ old('theme') }}"></label></p>
        <p><label>Description <textarea name="description">{{ old('description') }}</textarea></label></p>
        {{-- Aperçu du plan avant validation (#16) --}}
        @include('partials.apercu-plan', ['urlActuelle' => null])
        <p>
            <input type="hidden" name="entree" value="0">
            <label>
                <input type="checkbox" name="entree" value="1" {{ old('entree') ? 'checked' : '' }}>
                Salle d'entrée
            </label>
        </p>
        <button type="submit">Créer</button>
    </form>
@endsection