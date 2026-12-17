@extends("layout.app", ['title' => "Modifier " . $oeuvre->nom])

@section("contenu")
    <h1>Modifier l'œuvre « {{ $oeuvre->nom }} »</h1>

    @if ($errors->any())
        <ul>
            @foreach ($errors->all() as $erreur)
                <li>{{ $erreur }}</li>
            @endforeach
        </ul>
    @endif

    <form action="{{ route('oeuvres.update', $oeuvre) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div>
            <label for="nom">Nom</label>
            <input id="nom" name="nom" type="text" value="{{ old('nom', $oeuvre->nom) }}" required>
        </div>

        <div>
            <label for="auteur">Auteur</label>
            <input id="auteur" name="auteur" type="text" value="{{ old('auteur', $oeuvre->auteur) }}" required>
        </div>

        <div>
            <label for="description">Description</label>
            <textarea id="description" name="description" required>{{ old('description', $oeuvre->description) }}</textarea>
        </div>

        <div>
            <label for="media">Média (laisser vide pour conserver l'actuel)</label>
            <input id="media" name="media" type="file" accept="image/jpeg,image/png,image/webp,video/mp4,audio/mpeg,audio/ogg,audio/wav,audio/mp4,.mp3,.ogg,.wav,.m4a">        </div>

        <div>
            <label for="thumbnail">Miniature (laisser vide pour conserver l'actuelle)</label>
            <input id="thumbnail" name="thumbnail" type="file" accept="image/jpeg,image/png,image/webp">
        </div>

        <fieldset class="champ-tags">
            <legend>Tags (facultatif)</legend>
            @forelse($tags as $tag)
                <p>
                    <label>
                        <input type="checkbox" name="tags[]" value="{{ $tag->id }}" @checked(in_array($tag->id, old('tags', $oeuvre->tags->pluck('id')->all())))>
                        {{ $tag->intitule }}
                    </label>
                </p>
            @empty
                <p>Aucun tag n'existe encore.</p>
            @endforelse
        </fieldset>

        <button type="submit">Enregistrer les modifications</button>
    </form>
@endsection
