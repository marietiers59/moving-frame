@props(['salle', 'oeuvres'])
@php
    $donnees = [
        'mur'     => Vite::asset('resources/images/visite/mur.png'),
        'oeuvres' => $oeuvres->map(fn ($oeuvre) => [
            'nom'     => $oeuvre->nom,
            'lien'    => route('oeuvres.show', $oeuvre),
            'auteur'  => $oeuvre->auteur,
            'date'    => substr((string) $oeuvre->date_creation, 0, 4),
            'texte'   => $oeuvre->description,
            'tags'    => $oeuvre->tags->pluck('intitule')->values(),
            'image'   => Storage::url($oeuvre->thumbnail_url),
            'video'   => Storage::url($oeuvre->media_url),
            'likes'   => $oeuvre->likes()->wherePivot('avis', true)->count(),
            'dislikes' => $oeuvre->likes()->wherePivot('avis', false)->count(),
            'monAvis' => auth()->check() && ($vote = $oeuvre->likes()->find(auth()->id())) ? (bool) $vote->pivot->avis : null,
            'connecte' => auth()->check(),
            'csrf'    => csrf_token(),
            'avisUrl' => route('oeuvres.avis', $oeuvre),
            'login'   => route('login'),
            'page'    => route('oeuvres.show', $oeuvre),
            'commentaires' => $oeuvre->commentaires()->with('user')->get()->map(fn ($c) => [
                'titre'   => $c->titre,
                'contenu' => $c->contenu,
                'auteur'  => $c->user->name,
            ])->values(),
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

    {{-- Mascotte du musée : le perso du logo marche quand on change de mur (décorative) --}}
    <img class="visite-mascotte" src="{{ Vite::asset('resources/images/visite/mascotte.png') }}" alt="" aria-hidden="true">

    @if (trim($slot) !== '')
        <aside class="visite-salles">{{ $slot }}</aside>
    @endif

    <nav class="visite-barre" aria-label="Parcours des œuvres">
        <div class="visite-barre__bulle visite-barre__cote visite-barre__cote--gauche">{{ $precedentes ?? '' }}</div>

        <button class="visite-pas gauche" type="button" aria-label="Œuvre précédente">{!! $pas !!}</button>

        <div class="visite-barre__bulle visite-barre__infos">
            <h1 class="visite-barre__salle">{{ $salle->nom }}</h1>
            <span class="visite-barre__compteur"></span>
            <strong class="visite-barre__nom"></strong>
            <span class="visite-barre__meta"></span>
        </div>

        <button class="visite-barre__action" type="button">Voir la fiche</button>

        <button class="visite-pas droite" type="button" aria-label="Œuvre suivante">{!! $pas !!}</button>

        <div class="visite-barre__bulle visite-barre__cote visite-barre__cote--droite">{{ $suivantes ?? '' }}</div>
    </nav>
</div>
