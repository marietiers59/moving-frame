@extends("layout.app")

@section("contenu")
    <h1>Modifier le commentaire</h1>

    <form method="POST" action="{{ route('commentaires.update', $commentaire) }}">
        @csrf
        @method('PUT')
        <input name="titre" value="{{ $commentaire->titre }}">
        <textarea name="contenu">{{ $commentaire->contenu }}</textarea>
        <input type="number" name="note" min="0" max="5" value="{{ $commentaire->note }}">
        <button>Enregistrer</button>
    </form>
@endsection