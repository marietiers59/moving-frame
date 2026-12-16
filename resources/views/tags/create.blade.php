@extends("layout.app", ['title' => 'Ajouter un tag'])

@section("contenu")
    <section class="tags-admin">
        <h1 class="tags-admin__titre">Ajouter un tag</h1>

        @if ($errors->any())
            <ul class="message message--erreur" role="alert">
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        @endif

        <form class="tags-admin__form" method="POST" action="{{ route('tags.store') }}">
            @csrf
            <p class="champ">
                <label class="champ__label" for="intitule">Intitulé (20 caractères maximum)</label>
                <input class="champ__input" type="text" id="intitule" name="intitule"
                       value="{{ old('intitule') }}" maxlength="20" required>
            </p>
            <p class="tags-admin__boutons">
                <button class="bouton bouton--valider" type="submit">Créer</button>
                <a class="bouton bouton--annuler" href="{{ route('tags.index') }}">Annuler</a>
            </p>
        </form>
    </section>
@endsection
