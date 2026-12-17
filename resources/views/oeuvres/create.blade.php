@extends("layout.app", ['title' => "Créer une œuvre"])

@section("contenu")
    <h1>Créer une œuvre</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form method="POST" action="{{ route('oeuvres.store') }}" enctype="multipart/form-data">
        @csrf
        <p><label>Nom <input type="text" name="nom" value="{{ old('nom') }}"></label></p>
        <p><label>Auteur <input type="text" name="auteur" value="{{ old('auteur') }}"></label></p>
        <p><label>Description <textarea name="description">{{ old('description') }}</textarea></label></p>
        <p><label>Image, vidéo ou son <input type="file" name="media" accept="image/jpeg,image/png,image/webp,video/mp4,audio/mpeg,audio/ogg,audio/wav,audio/mp4,.mp3,.ogg,.wav,.m4a"></label></p>        <p><label>Miniature <input type="file" name="thumbnail"></label></p>

        <fieldset class="champ-tags">
            <legend>Tags (facultatif)</legend>
            @forelse($tags as $tag)
                <p>
                    <label>
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', [])))>
                        {{ $tag->intitule }}
                    </label>
                </p>
            @empty
                <p>Aucun tag n'existe encore.</p>
            @endforelse
        </fieldset>

        <fieldset>
            <legend>Exposer dans une salle (facultatif)</legend>
            <p>
                <label>Salle
                    <select name="salle_id">
                        <option value="">Aucune salle</option>
                        @foreach($salles as $salle)
                            <option value="{{ $salle->id }}">{{ $salle->nom }}</option>
                        @endforeach
                    </select>
                </label>
            </p>
            <p><label>Coord X <input type="number" name="coord_x" value="{{ old('coord_x') }}"></label></p>
            <p><label>Coord Y <input type="number" name="coord_y" value="{{ old('coord_y') }}"></label></p>
        </fieldset>

        <button type="submit">Créer</button>
    </form>
@endsection