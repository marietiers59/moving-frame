@props(['salle', 'oeuvres'])
@php
    $donnees = [
        'mur'     => Vite::asset('resources/images/visite/mur.png'),
        'oeuvres' => $oeuvres->map(fn ($oeuvre) => [
            'nom'   => $oeuvre->nom,
            'image' => Storage::url($oeuvre->media_url),
            'lien'  => route('oeuvres.show', $oeuvre),
        ])->values(),
    ];
    $pas = file_get_contents(resource_path('images/visite/pas.svg'));
@endphp

@vite(['resources/css/visite-salle.css', 'resources/js/visite-salle.js'])

<div class="visite">
    <script type="application/json" class="visite-donnees">@json($donnees)</script>

    <div class="visite-scene">
        <div class="visite-camera"><div class="visite-anneau"></div></div>
    </div>

    <a class="visite-hud visite-quitter" href="{{ route('accueil') }}">‹ Quitter la visite</a>

    <header class="visite-hud visite-titre">
        <h1>{{ $salle->nom }}</h1>
        <p class="visite-legende" aria-live="polite"></p>
    </header>

    @if (trim($slot) !== '')
        <aside class="visite-salles">{{ $slot }}</aside>
    @endif

    <button class="visite-pas gauche" type="button" aria-label="Œuvre précédente">{!! $pas !!}</button>
    <button class="visite-pas droite" type="button" aria-label="Œuvre suivante">{!! $pas !!}</button>
</div>
