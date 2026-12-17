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

<main id="contenu" class="entree" x-data="entree" @click="lancer()" @resize.window="redimensionner()"
      :class="{ 'entree--peinture': etat === 'peinture', 'entree--fini': etat === 'fini', 'entree--blanc': blanc }">
    <canvas class="entree__toile" x-ref="toile" aria-hidden="true"></canvas>

    <div class="entree__scene">
        <img class="entree__logo" src="{{ Vite::asset('resources/images/entree/logo.png') }}" alt="">
        @if ($video)
            {{-- Animation du logo (Higgsfield), sur fond blanc : le fond disparaît en mix-blend-mode multiply --}}
            <video class="entree__video" x-ref="video" src="{{ Vite::asset('resources/images/entree/logo.mp4') }}"
                   muted playsinline preload="auto" aria-hidden="true"></video>
        @endif
    </div>

    <div class="entree__bas">
        <h1 class="entree__titre">
            <img src="{{ Vite::asset('resources/images/entree/titre.png') }}" alt="Moving Frame">
            <span>L'animation à l'ère du numérique</span>
        </h1>
        <button class="entree__colorier" type="button" x-show="etat === 'attente'">Cliquez pour colorier</button>
        <a class="entree__entrer" x-ref="entrer" x-show="etat === 'fini'" x-cloak href="{{ route('salles.visite') }}">Entrer dans le musée</a>
    </div>

    <button class="entree__passer" type="button" x-show="etat !== 'fini'" @click.stop="finir()">Passer</button>

    <noscript>
        <a class="entree__sans-js" href="{{ route('salles.visite') }}">Entrer dans le musée</a>
    </noscript>
</main>
</body>
</html>
