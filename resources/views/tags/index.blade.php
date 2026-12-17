@extends("layout.app", ['title' => 'Gestion des tags'])

@section("contenu")
    <section class="admin">
        <div class="admin__carte">
            <h1 class="admin__titre">Gestion des tags</h1>

            @if (session('success'))
                <p class="admin__message admin__message--succes" role="status">{{ session('success') }}</p>
            @endif

            <p><a class="bouton" href="{{ route('tags.create') }}">Ajouter un tag</a></p>

            @if ($tags->isEmpty())
                <p class="admin__vide">Aucun tag pour le moment.</p>
            @else
                <div class="admin__table-wrap">
                    <table class="admin__table">
                        <thead>
                        <tr>
                            <th scope="col">Intitulé</th>
                            <th scope="col">Œuvres</th>
                            <th scope="col">Actions</th>
                        </tr>
                        </thead>
                        <tbody>
                        @foreach ($tags as $tag)
                            <tr>
                                <td data-label="Intitulé">{{ $tag->intitule }}</td>
                                <td data-label="Œuvres">{{ $tag->oeuvres_count }}</td>
                                <td data-label="Actions"><div class="admin__actions-ligne">
                                    <a class="bouton bouton--petit" href="{{ route('tags.edit', $tag) }}">Modifier</a>
                                    <form method="POST" action="{{ route('tags.destroy', $tag) }}"
                                          onsubmit="return confirm('Supprimer ce tag ?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="bouton bouton--petit bouton--danger" type="submit">Supprimer</button>
                                    </form>
                                </div></td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @endif
        </div>
    </section>
@endsection
