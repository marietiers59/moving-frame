@extends("layout.app", ['title' => 'Gestion des tags'])

@section("contenu")
    <section class="tags-admin">
        <h1 class="tags-admin__titre">Gestion des tags</h1>

        @if (session('success'))
            <p class="message message--succes" role="status">{{ session('success') }}</p>
        @endif

        <p><a class="bouton bouton--ajouter" href="{{ route('tags.create') }}">Ajouter un tag</a></p>

        @if ($tags->isEmpty())
            <p class="tags-admin__vide">Aucun tag pour le moment.</p>
        @else
            <table class="tags-admin__tableau">
                <thead>
                <tr>
                    <th scope="col">Intitulé</th>
                    <th scope="col">Œuvres</th>
                    <th scope="col">Actions</th>
                </tr>
                </thead>
                <tbody>
                @foreach ($tags as $tag)
                    <tr class="tags-admin__ligne">
                        <td class="tags-admin__intitule">{{ $tag->intitule }}</td>
                        <td class="tags-admin__nb-oeuvres">{{ $tag->oeuvres_count }}</td>
                        <td class="tags-admin__actions">
                            <a class="bouton bouton--modifier" href="{{ route('tags.edit', $tag) }}"
                               aria-label="Modifier le tag {{ $tag->intitule }}">Modifier</a>
                            <form class="tags-admin__form-suppression" method="POST" action="{{ route('tags.destroy', $tag) }}"
                                  onsubmit="return confirm('Supprimer ce tag ?');">
                                @csrf
                                @method('DELETE')
                                <button class="bouton bouton--supprimer" type="submit"
                                        aria-label="Supprimer le tag {{ $tag->intitule }}">Supprimer</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </section>
@endsection
