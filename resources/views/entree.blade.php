<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>MOVING FRAME - L'animation à l'ère du numérique</title>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="icon" href="{{ Vite::asset('resources/images/favicon.ico') }}">

    @vite(["resources/css/normalize.css", 'resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
<a class="lien-evitement" href="#contenu">Aller au contenu</a>

{{-- Logo animé (#55) : la vidéo, dessinée en plein écran sur la toile, se lance quand la fenêtre est active
     et se fige sur sa dernière image ; puis un vortex s'ouvre au centre et dévoile l'accueil --}}
@php
    // Ce que le navigateur télécharge pendant la vidéo, du plus utile au moins utile :
    // l'accueil, puis la visite des salles (pages, images, début des vidéos des œuvres).
    $prechargement = [
        'accueil' => route('accueil'),
        'pages'   => $salles->map(fn ($salle) => route('salles.show', $salle))->values(),
        'fichiers' => collect([
            Vite::asset('resources/images/fond-accueil.png'),
            Vite::asset('resources/css/visite-salle.css'),
            Vite::asset('resources/js/visite-salle.js'),
            Vite::asset('resources/images/visite/mur.png'),
            Vite::asset('resources/images/visite/mascotte.png'),
        ])->merge(collect(range(1, 5))->map(fn ($n) => Vite::asset("resources/images/tickets/salle-$n.png")))
          ->merge($salles->flatMap->oeuvres->pluck('thumbnail_url')->filter()->map(fn ($url) => Storage::url($url)))
          ->values(),
        // une vidéo par salle, la première œuvre de chacune
        'videos' => $salles->map(fn ($salle) => $salle->oeuvres->first(fn ($oeuvre) => $oeuvre->media_url && ! $oeuvre->estAudio()))
            ->filter()->map(fn ($oeuvre) => Storage::url($oeuvre->media_url))->values(),
    ];
@endphp
<main id="contenu" class="entree" x-data="entree" @click="cliquer()"
      data-prechargement="{{ json_encode($prechargement) }}"
      :class="{ 'entree--peinture': video, 'entree--vortex': vortex }">
    <div class="entree__scene entree__cadre" x-show="!vortex">
        {{-- Image fixe : sans JavaScript, avec le mouvement réduit, ou si la vidéo ne peut pas se lancer --}}
        <img class="entree__logo" x-ref="image" src="{{ Vite::asset('resources/images/entree/logo-anime-derniere-image-720.jpg') }}"
             srcset="{{ Vite::asset('resources/images/entree/logo-anime-derniere-image-720.jpg') }} 1280w,
                     {{ Vite::asset('resources/images/entree/logo-anime-derniere-image-1080.webp') }} 1920w"
             sizes="100vw" width="1280" height="720" alt="">
        {{-- crossorigin : en développement, Vite sert la vidéo depuis une autre origine ; sans lui, la toile ne peut pas lire ses pixels pour le vortex --}}
        <video class="entree__video" x-ref="video" crossorigin="anonymous" muted playsinline preload="none" aria-hidden="true"
               @ended="finir()">
            {{-- La première source qui convient est jouée : la plus légère d'abord --}}
            <source src="{{ Vite::asset('resources/images/entree/logo-anime-720.webm') }}" type="video/webm; codecs=av01.0.05M.10" media="(max-width: 1280px)">
            <source src="{{ Vite::asset('resources/images/entree/logo-anime-1080.webm') }}" type="video/webm; codecs=av01.0.08M.10" media="(max-width: 1920px)">
            <source src="{{ Vite::asset('resources/images/entree/logo-anime-2160.webm') }}" type="video/webm; codecs=av01.0.12M.10">
            <source src="{{ Vite::asset('resources/images/entree/logo-anime-720.mp4') }}" type="video/mp4" media="(max-width: 1280px)">
            <source src="{{ Vite::asset('resources/images/entree/logo-anime-1080.mp4') }}" type="video/mp4">
        </video>
    </div>

    <div class="entree__bas" x-show="!vortex">
        <h1 class="entree__titre">
            <img src="{{ Vite::asset('resources/images/entree/titre.png') }}" alt="Moving Frame">
            <span>L'animation à l'ère du numérique</span>
        </h1>
        <a class="entree__entrer" x-ref="entrer" x-show="fini" x-cloak href="{{ route('accueil') }}"
           @click.prevent.stop="entrer()">Entrer dans le musée</a>
    </div>

    <button class="entree__passer" type="button" x-show="!vortex" @click.stop="entrer()">Passer</button>

    {{-- L'accueil, chargé pendant la vidéo et dévoilé par le vortex ; sa taille est celle de la fenêtre --}}
    <iframe class="entree__accueil" x-ref="accueil" x-show="vortex" x-cloak title="Accueil du musée"
            width="0" height="0" frameborder="0" tabindex="-1" aria-hidden="true"></iframe>

    {{-- Toile de la vidéo plein écran et du vortex : placée après la scène pour passer par-dessus --}}
    <canvas class="entree__toile" x-ref="toile" aria-hidden="true"></canvas>

    <noscript>
        <a class="entree__sans-js" href="{{ route('accueil') }}">Entrer dans le musée</a>
    </noscript>
</main>
</body>
</html>
