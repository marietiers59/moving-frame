{{--
    Ticket #40 : lecteur audio personnalisé, avec liste de lecture.
    Utilisation :
        @include('partials.lecteur-audio', [
            'pistes' => [['src' => $url, 'titre' => 'Nom', 'auteur' => 'Auteur'], ...],
            'debut'  => 0, // indice de la première piste jouée
        ])
    Les boutons natifs du navigateur sont remplacés par les nôtres (Alpine, resources/js/lecteur-audio.js).
    Reculer / avancer : un clic saute de 10 s, un appui long fait défiler rapidement.
    Aucun style ici : les classes lecteur-audio__* sont à habiller par les MMI.
    Accessibilité (#45) : chaque aria-label commence par le texte visible du bouton (WCAG 2.5.3),
    pour qu'une commande vocale « cliquer sur Stop » trouve le bouton.
--}}
<section class="lecteur-audio" x-data="lecteurAudio(@js($pistes), {{ (int) ($debut ?? 0) }})" aria-label="Lecteur audio">
    <p class="lecteur-audio__titre">
        <span class="lecteur-audio__piste" x-text="piste.titre">{{ $pistes[$debut ?? 0]['titre'] ?? '' }}</span>
        <span class="lecteur-audio__auteur" x-text="piste.auteur">{{ $pistes[$debut ?? 0]['auteur'] ?? '' }}</span>
    </p>

    <audio class="lecteur-audio__media" x-ref="audio" preload="metadata">
        <a href="{{ $pistes[$debut ?? 0]['src'] ?? '' }}">Télécharger le son</a>
    </audio>

    <div class="lecteur-audio__controles" role="group" aria-label="Commandes de lecture">
        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--precedent"
                x-on:click="precedent()" aria-label="Précédent : piste précédente">Précédent</button>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--rembobiner"
                x-on:click="rembobiner()" aria-label="Rembobiner : redémarrer depuis le début">Rembobiner</button>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--reculer"
                x-on:pointerdown="appuyer(-1)" x-on:pointerup="relacher()"
                x-on:pointerleave="relacher()" x-on:pointercancel="relacher()"
                x-on:click="cliquerPas(-1)"
                aria-label="Reculer de 10 secondes (maintenir pour reculer vite)">Reculer</button>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--lecture"
                x-on:click="basculer()"
                x-bind:class="{ 'lecteur-audio__bouton--actif': enLecture }"
                x-bind:aria-pressed="enLecture.toString()" aria-pressed="false"
                x-bind:aria-label="enLecture ? 'Pause' : 'Lecture'"
                x-text="enLecture ? 'Pause' : 'Lecture'">Lecture</button>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--stop"
                x-on:click="stop()" aria-label="Stop : arrêter la lecture">Stop</button>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--avancer"
                x-on:pointerdown="appuyer(1)" x-on:pointerup="relacher()"
                x-on:pointerleave="relacher()" x-on:pointercancel="relacher()"
                x-on:click="cliquerPas(1)"
                aria-label="Avancer de 10 secondes (maintenir pour avancer vite)">Avancer</button>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--suivant"
                x-on:click="suivant()" aria-label="Suivant : piste suivante">Suivant</button>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--aleatoire"
                x-on:click="basculerAleatoire()"
                x-bind:class="{ 'lecteur-audio__bouton--actif': aleatoire }"
                x-bind:aria-pressed="aleatoire.toString()" aria-pressed="false"
                aria-label="Lecture aléatoire">Aléatoire</button>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--repetition"
                x-on:click="basculerRepetition()"
                x-bind:class="{ 'lecteur-audio__bouton--actif': repetition }"
                x-bind:aria-pressed="repetition.toString()" aria-pressed="false"
                aria-label="Répétition : répéter la liste sans fin">Répétition</button>
    </div>

    <div class="lecteur-audio__reglages">
        <label class="lecteur-audio__progression">
            <span class="lecteur-audio__etiquette">Progression</span>
            <input type="range" class="lecteur-audio__barre" min="0" max="0" step="0.1" value="0"
                   x-bind:max="duree" x-bind:value="position"
                   x-on:input="chercher($event.target.value)"
                   x-bind:aria-valuetext="formater(position) + ' sur ' + formater(duree)">
        </label>

        <p class="lecteur-audio__temps">
            <span class="lecteur-audio__position" x-text="formater(position)">0:00</span>
            /
            <span class="lecteur-audio__duree" x-text="formater(duree)">0:00</span>
        </p>

        <button type="button" class="lecteur-audio__bouton lecteur-audio__bouton--muet"
                x-on:click="basculerMuet()"
                x-bind:class="{ 'lecteur-audio__bouton--actif': muet }"
                x-bind:aria-pressed="muet.toString()" aria-pressed="false"
                aria-label="Muet : couper le son">Muet</button>

        <label class="lecteur-audio__volume">
            <span class="lecteur-audio__etiquette">Volume</span>
            <input type="range" class="lecteur-audio__jauge" min="0" max="1" step="0.05" value="1"
                   x-bind:value="muet ? 0 : volume"
                   x-on:input="changerVolume($event.target.value)">
        </label>
    </div>

    @if (count($pistes) > 1)
        <ol class="lecteur-audio__liste" aria-label="Liste de lecture">
            @foreach ($pistes as $i => $p)
                <li class="lecteur-audio__element"
                    x-bind:class="{ 'lecteur-audio__element--en-cours': index === {{ $i }} }">
                    <button type="button" class="lecteur-audio__choix" x-on:click="choisir({{ $i }})"
                            x-bind:aria-current="index === {{ $i }} ? 'true' : null">{{ $p['titre'] }}</button>
                </li>
            @endforeach
        </ol>
    @endif
</section>
