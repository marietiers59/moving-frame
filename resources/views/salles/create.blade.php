@extends("layout.app")

@section("contenu")
    <h1>Créer une salle</h1>

    @if ($errors->any())
        <ul>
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
        <p><label>Plan <input type="file" name="plan"></label></p>
        <button type="submit">Créer</button>
    </form>
@endsection