@extends("layout.app", ['title' => 'Placer les œuvres · ' . $salle->nom])

@section("contenu")
    {{--
        Ticket #29 : placement des œuvres sur le plan par glisser-déposer (Alpine, resources/js/placement-oeuvres.js).
        Aucun style ici. Pour les MMI : chaque .placement__oeuvre porte data-x et data-y
        (pixels de l'image du plan, à sa taille réelle), à utiliser pour dessiner les repères.
    --}}
    <section class="placement" x-data="placementOeuvres(@js($oeuvres), @js(csrf_token()))">
        <h1>Placer les œuvres de la salle {{ $salle->nom }}</h1>

        <p id="placement-aide" class="placement__aide">
            Faites glisser une œuvre de la liste et lâchez-la sur le plan : sa position est enregistrée aussitôt.
            Au clavier : sélectionnez une œuvre avec Tab, déplacez-la avec les flèches (Maj pour aller plus finement),
            puis appuyez sur Entrée pour enregistrer.
        </p>

        <figure class="placement__plan" @dragover="survoler($event)" @drop="lacher($event)">
            <img class="placement__image" x-ref="plan" src="{{ Storage::url($salle->plan_url) }}"
                 alt="Plan de la salle {{ $salle->nom }}" draggable="false">
            <figcaption class="placement__legende">Plan de la salle (zone où lâcher les œuvres)</figcaption>
        </figure>

        @if ($oeuvres->isEmpty())
            <p>Cette salle n'a pas encore d'œuvre.</p>
        @else
            <ul class="placement__liste" aria-describedby="placement-aide">
                <template x-for="oeuvre in oeuvres" :key="oeuvre.id">
                    <li class="placement__oeuvre" draggable="true" tabindex="0"
                        :data-id="oeuvre.id" :data-x="oeuvre.x" :data-y="oeuvre.y"
                        :class="{ 'placement__oeuvre--attrapee': enCours === oeuvre.id }"
                        :aria-label="`${oeuvre.nom}, position ${oeuvre.x}, ${oeuvre.y}`"
                        @dragstart="attraper($event, oeuvre)" @dragend="enCours = null"
                        @keydown="clavier($event, oeuvre)">
                        <img class="placement__vignette" :src="oeuvre.vignette" alt="" draggable="false">
                        <span class="placement__nom" x-text="oeuvre.nom"></span>
                        <span class="placement__coordonnees">(<span x-text="oeuvre.x"></span>, <span x-text="oeuvre.y"></span>)</span>
                    </li>
                </template>
            </ul>
        @endif

        {{-- Annonce des enregistrements pour les lecteurs d'écran --}}
        <p class="placement__statut" role="status" aria-live="polite" x-text="message"></p>

        <p><a href="{{ route('salles.show', $salle) }}">Voir la salle</a></p>
    </section>
@endsection
