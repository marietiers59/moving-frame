@extends("layout.app", ['title' => 'Mon espace'])

@section("contenu")
<div class="auth">
    <div class="auth__carte">
        <h1 class="auth__titre">Bienvenue {{ Auth::user()->name }}</h1>
        <p class="auth__lien">Connexion réussie, retour à l'accueil…</p>
    </div>
</div>

<script>
    setTimeout(() => location.replace(@json(route('accueil'))), 2000);
</script>
@endsection
