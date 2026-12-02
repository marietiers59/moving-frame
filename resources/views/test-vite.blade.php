@extends('layout.app')

@section("contenu")
    @vite(['resources/css/test-vite.css'])
    @fonts()

    <div class="container">
        <h1>Test de Vite</h1>
        <img class="logo" src="{{Vite::asset('resources/images/logo.jpg')}}" alt="Logo">
        <h2>Ressource statique</h2>
        <p>Après avoir ajouté le code :</p>
        <pre><code class="language-javascript">import.meta.glob([
    '../images/**',
    '../fonts/**',
]);</code></pre>
        <p>dans le fichier <code>resources/js/app.js</code>.</p>
        <pre><code>&lt;img class="img-land" src="&lcub;&lcub;Vite::asset('resources/images/arbre.jpg')&rcub;&rcub;" alt="Arbre"&gt;</code></pre>

        <img class="img-land" src="{{Vite::asset('resources/images/arbre.jpg')}}" alt="Arbre">
        <h2>Ressource uploadée</h2>
        <p>Soit une image qui a été téléversée sur le serveur dans le répertoire
            <code>storage/app/public/images/surfer.jpg</code>.</p>
        <p>Il faut aussi avoir modifié la variable d'environnement <code>FILESYSTEM_DISK</code> en lui donnant comme
            valeur
            :</p>
        <pre><code>FILESYSTEM_DISK=public</code></pre>
        <p>Dans le fichier <code>.env</code>.</p>
        <p>Comme un lien existe entre <code>public/storage</code> et <code>storage/app/public</code>
            (résultat de la commande <code>php artisan storage:link</code>), on peut utiliser
            la fonction <code>Storage::url</code> pour construire le lien vers l'image.</p>
        <p><strong>Attention : </strong> il faut avoir mis à jour la variable d'environnement <code>APP_URL</code> et
            <code>ASSET_URL</code> sur la
            machine de déploiement.</p>
        <p>Dans notre cas <code>APP_URL=http://marathon.ipa.iutlens.local/~but26_groupeT</code> et
            <code>ASSET_URL=http://marathon.ipa.iutlens.local/~but26_groupeT</code>.</p>
        <pre><code>&lt;img class="img-land" src="{{Storage::url('images/surfer.jpg')}}" alt="Surfer"&gt;</code></pre>
        <img class="img-land" src="{{Storage::url('surfer.jpg')}}" alt="Surfer">

        <h2>Les polices de caractères</h2>
        <h3>Police locale</h3>
        <p>Le fichier de police est stocké dans <code>resources/fonts/Shadows_Into_Light_Two/</code> et est déclaré
            directement dans <code>resources/css/test-vite.css</code> :</p>
        <pre><code class="language-css">@font-face {
    font-family: 'Shadow';
    font-style: normal;
    src: url("../fonts/Shadows_Into_Light_Two/ShadowsIntoLightTwo-Regular.ttf") format('truetype');
}</code></pre>
        <p>Vite réécrit automatiquement l'URL de la police lors de la compilation, à condition que le fichier soit bien
            atteint par le <code>import.meta.glob</code> présent dans <code>resources/js/app.js</code>.</p>
        <p class="shadow">Utilisation d'une police de caractères différente</p>

        <h3>Police distante (Bunny Fonts) gérée par Vite</h3>
        <p>Il est aussi possible de laisser Vite télécharger, optimiser et servir une police Google/Bunny Fonts.
            Il suffit de la déclarer dans <code>vite.config.js</code> :</p>
        <pre><code class="language-javascript">import { bunny } from 'laravel-vite-plugin/fonts';

laravel({
    // ...
    fonts: [
        bunny('Redacted Script', {
            weights: [400],
        }),
    ],
});</code></pre>
        <p>puis d'injecter les balises de préchargement et le <code>&lt;style&gt;</code> généré par Vite grâce à la
            directive <code>@@fonts()</code> dans la vue, et d'utiliser le nom de la police dans son CSS :</p>
        <pre><code class="language-css">.redact {
    font-size: 48px;
    font-family: 'Redacted Script', serif;
}</code></pre>
        <p class="redact">Utilisation d'une police distante gérée par Vite</p>


        <h2>Utilisation de javascript</h2>
        <p>
            Entrez la valeur en euros :
            <input id="euros" type="text" value="0"/><br/>
            <input id="convertir" type="button" value="Convertir"/><br/>
            La valeur correspondante en francs est <span id="francs">0</span> francs.
        </p>

        <h2>Les sources</h2>
        <p>Voir les fichiers :</p>
        <ul>
            <li>
                <p><code>resources/js/test-vite.js</code></p>
            </li>
            <li>
                <p><code>resources/css/test-vite.css</code></p>
            </li>
            <li>
                <p>le fichier de configuration de Vite <code>Vite.config.js</code></p>
            </li>
            <li>
                <p>Utiliser à partir du composant <code>TestLayout</code> avec la vue <code>components/test-layout.blade.php</code>.
                </p>
            </li>
        </ul>
    </div>

    @vite(['resources/js/test-vite.js'])

@endsection

