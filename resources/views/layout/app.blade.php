<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>{{ isset($title) ? $title . ' - MOVING FRAME' : 'MOVING FRAME - L\'animation à l\'ère du numérique' }}</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" href="{{ Vite::asset('resources/images/favicon.ico') }}">

    {{-- Arrivée depuis l'accueil (rideau.js) : la page reste couverte de la couleur du rideau
         jusqu'à ce qu'il se rouvre ; au plus 2 s si la page n'est pas une salle --}}
    <script>
        (function () {
            var couleur = sessionStorage.getItem('rideau-arrivee');
            if (!couleur) return;
            var html = document.documentElement;
            html.classList.add('rideau-arrivee');
            html.style.setProperty('--rideau-arrivee', couleur);
            setTimeout(function () {
                html.classList.remove('rideau-arrivee');
                sessionStorage.removeItem('rideau-arrivee');
            }, 2000);
        })();
    </script>
    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body>
{{-- Lien d'évitement (RGAA 12.7) : premier lien de la page, il permet de sauter l'en-tête au clavier --}}
<a class="lien-evitement" href="#contenu">Aller au contenu</a>

{{-- Sur écran étroit, le bouton Menu ouvre et ferme les liens et le compte (classe site-header--ouvert).
     Échap ou un clic en dehors de l'en-tête referment le menu. --}}
<header class="site-header" x-data="{ menuOuvert: false }" :class="{ 'site-header--ouvert': menuOuvert }"
        @keydown.escape="menuOuvert = false" @click.outside="menuOuvert = false">
    <div class="site-header__gauche">
        {{-- Lien image : l'alternative de l'image donne le nom du lien (RGAA 6.1) --}}
        <a href="{{ route('accueil') }}" class="logo">
            <img src="{{ Vite::asset('resources/images/logo-icone-noir.png') }}" alt="MOVING FRAME, retour à l'accueil">
        </a>
        <button class="site-header__bouton-menu" type="button" aria-controls="menu-principal menu-compte"
                aria-expanded="false" :aria-expanded="menuOuvert.toString()" @click="menuOuvert = !menuOuvert">
            Menu <i class="fa-solid fa-chevron-down site-header__fleche" aria-hidden="true"></i>
        </button>
        <nav class="site-header__liens" id="menu-principal" aria-label="Menu principal">
            <a href="{{ route('salles.visite') }}">La visite</a>
            <a href="{{ route('contact') }}">Contact</a>
            {{-- Recherche des œuvres (#27) --}}
            <a href="{{ route('oeuvres.index') }}">Rechercher une œuvre</a>
            {{-- Liens de gestion (#51) : affichés seulement si la policy l'autorise --}}
            @can('viewAny', App\Models\Salle::class)
                <a href="{{ route('salles.index') }}">Gérer les salles</a>
            @endcan
            @can('viewAny', App\Models\Tag::class)
                <a href="{{ route('tags.index') }}">Gérer les tags</a>
            @endcan
        </nav>
    </div>
    <div class="site-header__compte" id="menu-compte">
        @auth
            <a class="site-header__user" href="{{ route('profil.show') }}">
                <img class="site-header__avatar" src="{{ Auth::user()->avatar ? Storage::url(Auth::user()->avatar) : Vite::asset('resources/images/no-profile-picture.png') }}" alt="" width="36" height="36">
                <span>{{ Auth::user()->name }}</span>
            </a>
            <form action="{{ route('logout') }}" method="post">
                @csrf
                {{-- Texte en français, comme le reste de la page (RGAA 8.7) --}}
                <button class="btn-login" type="submit">Déconnexion</button>
            </form>
        @else
            <a class="site-header__lien" href="{{ route('register') }}">Inscription</a>
            <a class="btn-login" href="{{ route('login') }}">Connexion</a>
        @endauth
    </div>
</header>

{{-- id="contenu" : cible du lien d'évitement --}}
<main id="contenu">
    @yield("contenu")
</main>

<footer class="site-footer">
    <p class="site-footer__titre">MOVING FRAME</p>
    <p class="site-footer__texte">L'animation à l'ère du numérique</p>
    <p class="site-footer__texte">Marathon du web 2026</p>
    <p class="site-footer__texte">Équipe Poupoune</p>
    <p class="site-footer__texte">IUT de Lens</p>
    <p class="site-footer__contact"><a href="{{ route('contact') }}">Contact</a></p>
</footer>
</body>
</html>
