@extends("layout.app", ['title' => 'Inscription'])

@section('contenu')
<div class="auth">
    <form class="auth__carte" action="{{ route('register') }}" method="post">
        @csrf
        <h1 class="auth__titre">Inscription</h1>

        @if ($errors->any())
            <p class="auth__erreur" role="alert">{{ $errors->first() }}</p>
        @endif

        <div class="champ">
            <label class="champ__label" for="name">Nom</label>
            <input class="champ__input" type="text" id="name" name="name" value="{{ old('name') }}" required autofocus autocomplete="name">
        </div>

        <div class="champ">
            <label class="champ__label" for="email">Email</label>
            <input class="champ__input" type="email" id="email" name="email" value="{{ old('email') }}" required autocomplete="email">
        </div>

        <div class="champ">
            <label class="champ__label" for="password">Mot de passe</label>
            <input class="champ__input" type="password" id="password" name="password" required autocomplete="new-password">
        </div>

        <div class="champ">
            <label class="champ__label" for="password_confirmation">Confirmer le mot de passe</label>
            <input class="champ__input" type="password" id="password_confirmation" name="password_confirmation" required autocomplete="new-password">
        </div>

        <button class="btn-salles auth__bouton" type="submit">Créer mon compte</button>

        <p class="auth__lien">Déjà un compte ? <a href="{{ route('login') }}">Se connecter</a></p>
    </form>
</div>
@endsection
