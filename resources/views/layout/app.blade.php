<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title . ' · MOVING FRAME' : 'MOVING FRAME · L\'animation à l\'ère du numérique' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ Vite::asset('resources/images/favicon.ico') }}">

    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="site">

{{-- En-tête : logo + titre de l'expo (façade du musée, à styliser par les MMI) --}}
<header class="site-header">
    <a class="site-header__marque" href="{{ route('accueil') }}">
        <img class="site-header__logo" src="{{ Vite::asset('resources/images/logo.jpg') }}" alt="Logo MOVING FRAME">
        <span class="site-header__titres">
            <span class="site-header__titre">MOVING FRAME</span>
            <span class="site-header__sous-titre">L'animation à l'ère du numérique</span>
        </span>
    </a>

    {{-- Navigation (le « guichet » du musée) --}}
    <nav class="site-nav">
        <a class="site-nav__lien" href="{{ route('accueil') }}">Accueil</a>
        <a class="site-nav__lien" href="{{ route('salles.visite') }}">Visiter</a>
        <a class="site-nav__lien" href="{{ route('oeuvres.index') }}">Rechercher une œuvre</a>
        <a class="site-nav__lien" href="{{ route('contact') }}">Contact</a>

        @auth
            <span class="site-nav__utilisateur">{{ Auth::user()->name }}</span>
            <a class="site-nav__lien" href="{{ route('logout') }}"
               onclick="document.getElementById('logout').submit(); return false;">Déconnexion</a>
            <form id="logout" action="{{ route('logout') }}" method="post" hidden>
                @csrf
            </form>
        @else
            <a class="site-nav__lien" href="{{ route('login') }}">Connexion</a>
            <a class="site-nav__lien site-nav__lien--accent" href="{{ route('register') }}">Inscription</a>
        @endauth
    </nav>
</header>

<main class="site-main">
    @yield("contenu")
</main>

<footer class="site-footer">
    <p class="site-footer__titre">MOVING FRAME · L'animation à l'ère du numérique</p>
    <p>Marathon du web 2026 · Équipe Poupoune · IUT de Lens</p>
    <p><a href="{{ route('contact') }}">Contact</a></p>
</footer>
</body>
</html>
