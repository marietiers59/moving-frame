<?php

use App\Models\Oeuvre;
use App\Models\Salle;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

// Ticket #45 : audit d'accessibilité (RGAA 4.1 / WCAG 2.1 AA).
// Ces tests vérifient automatiquement les critères que l'on peut lire dans le HTML.
// Ils ne remplacent pas un contrôle à la main (contrastes, zoom, navigation au clavier) :
// voir docs/accessibilite/audit-rgaa.md.

/**
 * Transforme la réponse HTML en arbre DOM pour pouvoir l'interroger avec XPath.
 */
function domDe(string $html): DOMXPath
{
    $dom = new DOMDocument();
    // libxml ne connaît pas les balises HTML5 (main, nav…) : on masque ses avertissements.
    libxml_use_internal_errors(true);
    $dom->loadHTML('<?xml encoding="UTF-8">'.$html);
    libxml_clear_errors();

    return new DOMXPath($dom);
}

beforeEach(function () {
    $this->withoutVite();

    $commissaire = User::factory()->create(['password' => 'password']);
    $this->salle = Salle::factory()->create(['user_id' => $commissaire->id]);
    $this->oeuvre = Oeuvre::factory()->for($this->salle)->create();
});

// Les pages publiques du musée, visibles sans compte.
dataset('pages publiques', [
    'accueil' => fn () => route('accueil'),
    'contact' => fn () => route('contact'),
    'connexion' => fn () => route('login'),
    'inscription' => fn () => route('register'),
    'recherche' => fn () => route('oeuvres.index'),
    'salle' => fn () => route('salles.show', $this->salle),
    'œuvre' => fn () => route('oeuvres.show', $this->oeuvre),
]);

test('la page est en français (RGAA 8.3)', function (string $url) {
    $xpath = domDe($this->get($url)->assertOk()->getContent());

    expect($xpath->evaluate('string(/html/@lang)'))->toBe('fr');
})->with('pages publiques');

test('la page a un titre (RGAA 8.5)', function (string $url) {
    $xpath = domDe($this->get($url)->assertOk()->getContent());

    expect(trim($xpath->evaluate('string(//title)')))->not->toBeEmpty();
})->with('pages publiques');

test('la page a un seul <main> et un lien d\'évitement vers lui (RGAA 12.6 et 12.7)', function (string $url) {
    $xpath = domDe($this->get($url)->assertOk()->getContent());

    expect($xpath->query('//main')->length)->toBe(1)
        ->and($xpath->evaluate('string(//main/@id)'))->toBe('contenu')
        // le premier lien de la page doit être le lien d'évitement
        ->and($xpath->evaluate('string((//a)[1]/@href)'))->toBe('#contenu');
})->with('pages publiques');

test('la page a exactement un titre de niveau 1 (RGAA 9.1)', function (string $url) {
    $xpath = domDe($this->get($url)->assertOk()->getContent());

    expect($xpath->query('//h1')->length)->toBe(1);
})->with('pages publiques');

test('chaque image a un attribut alt (RGAA 1.1)', function (string $url) {
    $xpath = domDe($this->get($url)->assertOk()->getContent());

    // alt="" est autorisé : il signale une image décorative.
    expect($xpath->query('//img[not(@alt)]')->length)->toBe(0);
})->with('pages publiques');

test('chaque lien et chaque bouton a un nom (RGAA 6.2 et 11.9)', function (string $url) {
    $xpath = domDe($this->get($url)->assertOk()->getContent());

    foreach ($xpath->query('//a | //button') as $element) {
        // Le nom vient du texte, de aria-label ou de l'alt d'une image contenue.
        $nom = trim($element->textContent)
            .$element->getAttribute('aria-label')
            .$xpath->evaluate('string(.//img/@alt)', $element);

        expect(trim($nom))->not->toBeEmpty();
    }
})->with('pages publiques');

test('chaque champ de formulaire a une étiquette (RGAA 11.1)', function (string $url) {
    $xpath = domDe($this->get($url)->assertOk()->getContent());

    $champs = $xpath->query('//input[not(@type="hidden") and not(@type="submit")] | //select | //textarea');

    foreach ($champs as $champ) {
        $id = $champ->getAttribute('id');
        $aUneEtiquette = ($id !== '' && $xpath->query("//label[@for='$id']")->length > 0)
            || $xpath->query('ancestor::label', $champ)->length > 0
            || $champ->getAttribute('aria-label') !== '';

        expect($aUneEtiquette)->toBeTrue("Le champ « {$champ->getAttribute('name')} » n'a pas d'étiquette.");
    }
})->with('pages publiques');

test('la page 404 n\'imbrique pas deux <main>', function () {
    $xpath = domDe($this->get('/une-page-qui-n-existe-pas')->assertNotFound()->getContent());

    expect($xpath->query('//main')->length)->toBe(1)
        ->and($xpath->query('//h1')->length)->toBe(1);
});

test('connecté, les formulaires d\'avis et de commentaire sur une œuvre sont étiquetés (RGAA 11.1)', function () {
    $visiteur = User::factory()->create(['password' => 'password']);

    $xpath = domDe($this->actingAs($visiteur)->get(route('oeuvres.show', $this->oeuvre))->assertOk()->getContent());

    foreach (['titre', 'contenu', 'note'] as $nom) {
        expect($xpath->evaluate("string(//*[@name='$nom']/@aria-label)"))->not->toBeEmpty();
    }
    expect($xpath->query('//form//button[not(@type)]')->length)->toBe(0);
});
