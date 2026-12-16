@extends("layout.app")

@section("contenu")
    {{-- Bannière d'accueil --}}
    <section class="accueil-hero">
        <h1 class="accueil-hero__titre">MOVING FRAME</h1>
        <p class="accueil-hero__sous-titre">L'animation à l'ère du numérique</p>
        <p class="accueil-hero__texte">
            Du dessin image par image aux images générées par l'intelligence artificielle,
            traversez un siècle d'animation en trois salles.
        </p>
        <a class="bouton" href="{{ route('salles.visite') }}">Démarrer la visite</a>
    </section>

    {{-- Articles mis en avant : une carte par salle --}}
    <section class="accueil-salles">
        <h2 class="accueil-salles__titre">Les salles</h2>

        <div class="cartes">
            <article class="carte carte--2d">
                <div class="carte__visuel" aria-hidden="true">2D</div>
                <div class="carte__contenu">
                    <h3 class="carte__titre">Animation 2D</h3>
                    <p class="carte__texte">
                        Dessins image par image, calques sur celluloïd, puis passage au numérique
                        dans les années 1990 : la naissance du mouvement dessiné.
                    </p>
                </div>
            </article>

            <article class="carte carte--3d">
                <div class="carte__visuel" aria-hidden="true">3D</div>
                <div class="carte__contenu">
                    <h3 class="carte__titre">Animation 3D</h3>
                    <p class="carte__texte">
                        Les images de synthèse prennent le relais : modélisation, éclairage
                        et rendu par ordinateur, des premiers longs métrages aux studios actuels.
                    </p>
                </div>
            </article>

            <article class="carte carte--ia">
                <div class="carte__visuel" aria-hidden="true">IA</div>
                <div class="carte__contenu">
                    <h3 class="carte__titre">Animation générative</h3>
                    <p class="carte__texte">
                        Algorithmes et intelligence artificielle : quand la machine
                        participe à la création des images et du mouvement.
                    </p>
                </div>
            </article>
        </div>
    </section>
@endsection
