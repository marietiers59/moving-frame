@extends("layout.app", ['title' => 'Modifier la salle ' . $salle->nom])

@section("contenu")
    <section class="admin">
        <div class="admin__carte">
            <h1 class="admin__titre">Modifier la salle {{ $salle->nom }}</h1>

            @if ($errors->any())
                <ul class="admin__message admin__message--erreur" role="alert">
                    @foreach ($errors->all() as $erreur)
                        <li>{{ $erreur }}</li>
                    @endforeach
                </ul>
            @endif

            <form class="admin__form" method="POST" action="{{ route('salles.update', $salle) }}" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                <p class="champ">
                    <label class="champ__label" for="nom">Nom</label>
                    <input class="champ__input" type="text" id="nom" name="nom" value="{{ old('nom', $salle->nom) }}">
                </p>
                <p class="champ">
                    <label class="champ__label" for="theme">Thème</label>
                    <input class="champ__input" type="text" id="theme" name="theme" value="{{ old('theme', $salle->theme) }}">
                </p>
                <p class="champ">
                    <label class="champ__label" for="description">Description</label>
                    <textarea class="champ__input admin__textarea" id="description" name="description">{{ old('description', $salle->description) }}</textarea>
                </p>
                {{-- Changer le plan, avec aperçu avant validation (#16). Laisser vide garde le plan actuel. --}}
                @include('partials.apercu-plan', ['urlActuelle' => Storage::url($salle->plan_url)])
                <p class="champ">
                    <input type="hidden" name="entree" value="0">
                    <label class="champ__label">
                        <input type="checkbox" name="entree" value="1" {{ old('entree', $salle->entree) ? 'checked' : '' }}>
                        Salle d'entrée
                    </label>
                </p>
                <p class="admin__boutons">
                    <button class="bouton" type="submit">Enregistrer</button>
                    <a class="bouton bouton--secondaire" href="{{ route('salles.index') }}">Annuler</a>
                </p>
            </form>

            <form class="admin__form-suppression" method="POST" action="{{ route('salles.destroy', $salle) }}"
                  onsubmit="return confirm('Supprimer cette salle ?');">
                @csrf
                @method('DELETE')
                <button class="bouton bouton--danger" type="submit">Supprimer la salle</button>
            </form>
        </div>
    </section>
@endsection
