@extends("layout.app")

@section("contenu")
    <h1>Ma page</h1>

    @if ($user->avatar)
        <img src="{{ Storage::url($user->avatar) }}" alt="Mon avatar" width="100">
    @endif

    <h2>Modifier mon profil</h2>
    <form method="POST" action="{{ route('profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <label>Nom <input name="name" value="{{ $user->name }}"></label>
        <label>Avatar <input type="file" name="avatar" accept="image/*"></label>
        <button>Enregistrer</button>
    </form>

    <h2>Œuvres que j'aime</h2>
    @forelse ($aimees as $oeuvre)
        <p><a href="{{ route('oeuvres.show', $oeuvre) }}">{{ $oeuvre->nom }}</a></p>
    @empty
        <p>Aucune.</p>
    @endforelse

    <h2>Œuvres que je n'aime pas</h2>
    @forelse ($pasAimees as $oeuvre)
        <p><a href="{{ route('oeuvres.show', $oeuvre) }}">{{ $oeuvre->nom }}</a></p>
    @empty
        <p>Aucune.</p>
    @endforelse

    <h2>Mes commentaires</h2>
    @forelse ($commentaires as $commentaire)
        <p>
            <a href="{{ route('oeuvres.show', $commentaire->oeuvre_id) }}">{{ $commentaire->titre }}</a>
            : {{ $commentaire->contenu }}
        </p>
    @empty
        <p>Aucun.</p>
    @endforelse

    @if ($commissaire)
        <h2>Mes salles</h2>
        @forelse ($salles as $salle)
            <p>{{ $salle->nom }} <a href="{{ route('salles.edit', $salle) }}">Gérer</a></p>
        @empty
            <p>Aucune.</p>
        @endforelse
    @endif
@endsection