<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{isset($title) ? $title : "L'art à l'ère du numérique"}}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">

    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<header class="site-header">
    <a href="{{ route('accueil') }}" class="logo" aria-label="Retour à l'accueil">
        <img src="{{ Vite::asset('resources/images/logo.png') }}" alt="Logo Moving Frame">
    </a>
    @auth
        <span class="site-header__user">{{Auth::user()->name}}</span>
        <form action="{{route("logout")}}" method="post">
            @csrf
            <button class="btn-login" type="submit">Logout</button>
        </form>
    @else
        <a class="btn-login" href="{{route("login")}}">Login</a>
    @endauth
</header>

<main>
    @yield("contenu")
</main>
</body>
</html>
