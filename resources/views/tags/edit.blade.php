@extends("layout.app", ['title' => 'Modifier le tag'])

@section("contenu")
    <section class="tags-admin">
        <h1 class="tags-admin__titre">Modifier le tag</h1>

        @if ($errors->any())
            <ul class="message message--erreur" role="alert">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        @endif

        <form class="tags-admin__form" method="POST" action="{{ route('tags.update', $tag) }}">
            @csrf
            @method('PUT')
            <p class="champ">
                <label class="champ__label" for="intitule">Intitulé (20 caractères maximum)</label>
                <input class="champ__input" type="text" id="intitule" name="intitule"
                       value="{{ old('intitule', $tag->intitule) }}" maxlength="20" required>
            </p>
            <p class="tags-admin__boutons">
                <button class="bouton bouton--valider" type="submit">Enregistrer</button>
                <a class="bouton bouton--annuler" href="{{ route('tags.index') }}">Annuler</a>
            </p>
        </form>
    </section>
@endsection
