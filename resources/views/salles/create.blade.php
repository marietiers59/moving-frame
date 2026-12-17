@extends("layout.app", ['title' => 'Créer une salle'])

@section("contenu")
    <section class="admin">
        <div class="admin__carte">
            <h1 class="admin__titre">Créer une salle</h1>

            @if ($errors->any())
                <ul class="admin__message admin__message--erreur" role="alert">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="admin__form" method="POST" action="{{ route('salles.store') }}" enctype="multipart/form-data">
                @csrf
                <p class="champ">
                    <label class="champ__label" for="nom">Nom</label>
                    <input class="champ__input" type="text" id="nom" name="nom" value="{{ old('nom') }}">
                </p>
                <p class="champ">
                    <label class="champ__label" for="theme">Thème</label>
                    <input class="champ__input" type="text" id="theme" name="theme" value="{{ old('theme') }}">
                </p>
                <p class="champ">
                    <label class="champ__label" for="description">Description</label>
                    <textarea class="champ__input admin__textarea" id="description" name="description">{{ old('description') }}</textarea>
                </p>
                {{-- Aperçu du plan avant validation (#16) --}}
                @include('partials.apercu-plan', ['urlActuelle' => null])
                <p class="champ">
                    <input type="hidden" name="entree" value="0">
                    <label class="champ__label">
                        <input type="checkbox" name="entree" value="1" {{ old('entree') ? 'checked' : '' }}>
                        Salle d'entrée
                    </label>
                </p>
                <p class="admin__boutons">
                    <button class="bouton" type="submit">Créer</button>
                    <a class="bouton bouton--secondaire" href="{{ route('salles.index') }}">Annuler</a>
                </p>
            </form>
        </div>
    </section>
@endsection
