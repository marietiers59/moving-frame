@extends("layout.app", ['title' => 'Connexion'])

@section('contenu')
<div class="auth">
    <form class="auth__carte" action="{{ route('login') }}" method="post">
        @csrf
        <h1 class="auth__titre">Connexion</h1>

        @if ($errors->any())
            <p class="auth__erreur" role="alert">{{ $errors->first() }}</p>
        @endif

        <div class="champ">
            <label class="champ__label" for="email">Email</label>
            <input class="champ__input" type="email" id="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="email">
        </div>

        <div class="champ">
            <label class="champ__label" for="password">Mot de passe</label>
            <input class="champ__input" type="password" id="password" name="password" required autocomplete="current-password">
        </div>

        <label class="auth__souvenir">
            <input type="checkbox" name="remember">
            Se souvenir de moi
        </label>

        <button class="btn-salles auth__bouton" type="submit">Se connecter</button>

        <p class="auth__lien">Pas encore de compte ? <a href="{{ route('register') }}">Créer un compte</a></p>
    </form>
</div>
@endsection
