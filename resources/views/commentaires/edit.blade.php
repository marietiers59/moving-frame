@extends("layout.app", ['title' => 'Modifier le commentaire'])

@section("contenu")
    <h1>Modifier le commentaire</h1>

    <form method="POST" action="{{ route('commentaires.update', $commentaire) }}">
        @csrf
        @method('PUT')
        {{-- Chaque champ a une étiquette (RGAA 11.1) ; old() garde la saisie si la validation échoue --}}
        <p><label>Titre <input name="titre" value="{{ old('titre', $commentaire->titre) }}" required></label></p>
        <p><label>Commentaire <textarea name="contenu" required>{{ old('contenu', $commentaire->contenu) }}</textarea></label></p>
        <p><label>Note sur 5 <input type="number" name="note" min="0" max="5" value="{{ old('note', $commentaire->note) }}" required></label></p>
        <button type="submit">Enregistrer</button>
    </form>
@endsection