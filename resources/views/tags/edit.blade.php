@extends("layout.app", ['title' => 'Modifier le tag'])

@section("contenu")
    <section class="admin">
        <div class="admin__carte">
            <h1 class="admin__titre">Modifier le tag</h1>

            @if ($errors->any())
                <ul class="admin__message admin__message--erreur" role="alert">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="admin__form" method="POST" action="{{ route('tags.update', $tag) }}">
                @csrf
                @method('PUT')
                <p class="champ">
                    <label class="champ__label" for="intitule">Intitulé (20 caractères maximum)</label>
                    <input class="champ__input" type="text" id="intitule" name="intitule"
                           value="{{ old('intitule', $tag->intitule) }}" maxlength="20" required>
                </p>
                <p class="admin__boutons">
                    <button class="bouton" type="submit">Enregistrer</button>
                    <a class="bouton bouton--secondaire" href="{{ route('tags.index') }}">Annuler</a>
                </p>
            </form>
        </div>
    </section>
@endsection
