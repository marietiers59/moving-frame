<?php

use Illuminate\Support\Facades\Blade;
use Symfony\Component\Finder\Finder;
use Symfony\Component\Process\Process;

// Ticket #46 : tests « PHP lint ».
// php -l vérifie la SYNTAXE d'un fichier sans l'exécuter (point-virgule oublié, accolade en trop…).
// Ces tests passent sur tout le code du projet, y compris les fichiers qu'aucun autre test n'ouvre,
// et sur les vues Blade une fois traduites en PHP.
// Lancer seulement eux : php artisan test --filter=PhpLint   (ou composer lint)

// Racine du projet. Les datasets sont lus avant le démarrage de Laravel :
// base_path() n'existe pas encore à ce moment-là, on part donc de ce fichier.
const RACINE_PROJET = __DIR__.'/../..';

/**
 * Passe un fichier à « php -l » (avec le même PHP que celui qui lance les tests)
 * et renvoie le message d'erreur, ou null si la syntaxe est correcte.
 */
function erreurDeSyntaxe(string $fichier): ?string
{
    $process = new Process([PHP_BINARY, '-l', $fichier]);
    $process->run();

    return $process->isSuccessful() ? null : trim($process->getOutput().$process->getErrorOutput());
}

// Les dossiers écrits par l'équipe (pas vendor/, ni les caches de bootstrap/ et storage/).
dataset('fichiers php', function () {
    $finder = Finder::create()
        ->files()
        ->name('*.php')
        ->notName('*.blade.php')
        ->in(array_map(fn ($dossier) => RACINE_PROJET.'/'.$dossier, ['app', 'config', 'database', 'routes', 'tests']))
        ->append([RACINE_PROJET.'/bootstrap/app.php', RACINE_PROJET.'/bootstrap/providers.php'])
        ->sortByName();

    foreach ($finder as $fichier) {
        $relatif = str_replace(RACINE_PROJET.'/', '', $fichier->getPathname());
        yield $relatif => [$relatif];
    }
});

dataset('vues blade', function () {
    foreach (Finder::create()->files()->name('*.blade.php')->in(RACINE_PROJET.'/resources/views')->sortByName() as $vue) {
        $relatif = str_replace(RACINE_PROJET.'/', '', $vue->getPathname());
        yield $relatif => [$relatif];
    }
});

test('le fichier PHP a une syntaxe valide', function (string $fichier) {
    expect(erreurDeSyntaxe(base_path($fichier)))->toBeNull();
})->with('fichiers php');

test('la vue Blade se compile en PHP valide', function (string $vue) {
    // Blade traduit @if, {{ }}, @foreach… en PHP : on vérifie le PHP obtenu.
    // Une erreur typique attrapée ici : un @if sans @endif, ou une parenthèse oubliée dans {{ }}.
    $php = Blade::compileString(file_get_contents(base_path($vue)));

    $temporaire = tempnam(sys_get_temp_dir(), 'blade_').'.php';
    file_put_contents($temporaire, $php);

    try {
        expect(erreurDeSyntaxe($temporaire))->toBeNull();
    } finally {
        @unlink($temporaire);
    }
})->with('vues blade');

test('le projet contient bien des fichiers à vérifier', function () {
    // Garde-fou : si les dossiers changent de nom, les datasets ci-dessus seraient vides
    // et les tests passeraient sans rien vérifier.
    expect(iterator_count(Finder::create()->files()->name('*.php')->in(base_path('app'))))->toBeGreaterThan(5)
        ->and(iterator_count(Finder::create()->files()->name('*.blade.php')->in(resource_path('views'))))->toBeGreaterThan(5);
});
