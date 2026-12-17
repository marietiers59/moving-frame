@extends("layout.app", ['title' => 'Rechercher une œuvre'])

@section("contenu")
    <section class="recherche-oeuvres">
        <h1 class="recherche-oeuvres__titre">Rechercher une œuvre</h1>

        {{-- Formulaire en GET : les filtres s'affichent dans l'URL, on peut donc la partager ou la mettre en favori --}}
        <form class="recherche-oeuvres__formulaire" method="GET" action="{{ route('oeuvres.index') }}" role="search">
            <p class="recherche-oeuvres__champ">
                <label for="q">Mot-clé</label>
                <input type="search" id="q" name="q" value="{{ $filtres['q'] ?? '' }}" placeholder="Nom ou description">
            </p>

            <p class="recherche-oeuvres__champ">
                <label for="theme">Thème</label>
                <select id="theme" name="theme">
                    <option value="">Tous les thèmes</option>
                    @foreach ($themes as $theme)
                        <option value="{{ $theme }}" @selected(($filtres['theme'] ?? '') === $theme)>{{ $theme }}</option>
                    @endforeach
                </select>
            </p>

            <p class="recherche-oeuvres__champ">
                <label for="auteur">Auteur</label>
                <input type="text" id="auteur" name="auteur" value="{{ $filtres['auteur'] ?? '' }}">
            </p>

            <p class="recherche-oeuvres__champ">
                <label for="tag">Tag</label>
                <select id="tag" name="tag">
                    <option value="">Tous les tags</option>
                    @foreach ($tags as $tag)
                        <option value="{{ $tag->id }}" @selected(($filtres['tag'] ?? null) == $tag->id)>{{ $tag->intitule }}</option>
                    @endforeach
                </select>
            </p>

            <p class="recherche-oeuvres__actions">
                <button class="bouton bouton--rechercher" type="submit">Rechercher</button>
                <a class="bouton bouton--reinitialiser" href="{{ route('oeuvres.index') }}">Effacer les filtres</a>
            </p>
        </form>

        <p class="recherche-oeuvres__compteur" role="status">
            {{ $oeuvres->total() }} {{ $oeuvres->total() > 1 ? 'œuvres trouvées' : 'œuvre trouvée' }}
        </p>

        @if ($oeuvres->isEmpty())
            <p class="recherche-oeuvres__vide">Aucune œuvre ne correspond à ces critères.</p>
        @else
            <div class="carrousel" data-carrousel>
                <button type="button" class="carrousel__fleche carrousel__fleche--prec" data-carrousel-prec aria-label="Œuvres précédentes"><img src="{{ Vite::asset('resources/images/pas-empreintes.png') }}" alt=""></button>

                <ul class="recherche-oeuvres__liste" tabindex="0" aria-label="Résultats de la recherche, faites défiler horizontalement">
                @foreach ($oeuvres as $oeuvre)
                    <li class="carte-oeuvre">
                        <a class="carte-oeuvre__lien" href="{{ route('oeuvres.show', $oeuvre) }}">
                            <img class="carte-oeuvre__vignette" src="{{ Storage::url($oeuvre->thumbnail_url) }}" alt="">
                            <span class="carte-oeuvre__nom">{{ $oeuvre->nom }}</span>
                        </a>
                        <p class="carte-oeuvre__auteur">{{ $oeuvre->auteur }}</p>
                        <p class="carte-oeuvre__theme">{{ $oeuvre->salle?->theme }}</p>
                        @if ($oeuvre->tags->isNotEmpty())
                            <ul class="carte-oeuvre__tags">
                                @foreach ($oeuvre->tags as $tag)
                                    <li class="carte-oeuvre__tag">{{ $tag->intitule }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </li>
                @endforeach
                </ul>

                <button type="button" class="carrousel__fleche" data-carrousel-suiv aria-label="Œuvres suivantes"><img src="{{ Vite::asset('resources/images/pas-empreintes.png') }}" alt=""></button>
            </div>
            <ul class="carrousel__points" aria-label="Position dans le carrousel"></ul>

            {{-- Pagination : les liens gardent les filtres grâce à withQueryString() --}}
            @if ($oeuvres->hasPages())
                <nav class="pagination" aria-label="Pages de résultats">
                    @if ($oeuvres->onFirstPage())
                        <span class="pagination__lien pagination__lien--desactive">Précédent</span>
                    @else
                        <a class="pagination__lien" href="{{ $oeuvres->previousPageUrl() }}" rel="prev">Précédent</a>
                    @endif

                    <span class="pagination__position">Page {{ $oeuvres->currentPage() }} sur {{ $oeuvres->lastPage() }}</span>

                    @if ($oeuvres->hasMorePages())
                        <a class="pagination__lien" href="{{ $oeuvres->nextPageUrl() }}" rel="next">Suivant</a>
                    @else
                        <span class="pagination__lien pagination__lien--desactive">Suivant</span>
                    @endif
                </nav>
            @endif
        @endif
    </section>
@endsection
