<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Model;

/**
 * App\Models\Oeuvre
 *
 * @property int $id
 * @property string $nom
 * @property string $media_url
 * @property string $thumbnail_url
 * @property string $description
 * @property string $date_creation
 * @property int $coord_x
 * @property int $coord_y
 * @property int $salle_id
 * @property int $auteur_id
 * @property-read \App\Models\Auteur $auteur
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Commentaire[] $commentaires
 * @property-read int|null $commentaires_count
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\User[] $likes
 * @property-read int|null $likes_count
 * @property-read \App\Models\Salle $salle
 * @property-read \Illuminate\Database\Eloquent\Collection|\App\Models\Tag[] $tags
 * @property-read int|null $tags_count
 * @method static \Database\Factories\OeuvreFactory factory(...$parameters)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre newModelQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre newQuery()
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre query()
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereAuteurId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereCoordX($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereCoordY($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereDateCreation($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereDescription($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereMediaUrl($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereNom($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereSalleId($value)
 * @method static \Illuminate\Database\Eloquent\Builder|Oeuvre whereThumbnailUrl($value)
 * @mixin \Eloquent
 */
class Oeuvre extends Model {
    use HasFactory;

    public $timestamps = false;

    protected $fillable = [
        'user_id', 'salle_id', 'nom', 'description', 'auteur',
        'media_url', 'thumbnail_url', 'date_creation',
        'coord_x', 'coord_y', 'valide',
    ];

    protected $casts = [
        'date_creation' => 'datetime',
        'valide'        => 'boolean',
    ];

    public function tags() {
        return $this->belongsToMany(Tag::class, 'oeuvre_tag');
    }
    public function likes() {
        return $this->belongsToMany(User::class, 'likes')->withPivot('avis');
    }

    public function auteur() {
        return $this->belongsTo(Auteur::class);
    }

    public function commentaires() {
        return $this->hasMany(Commentaire::class);
    }

    public function salle() {
        return $this->belongsTo(Salle::class);
    }

    /**
     * Statistiques (#30) : moyenne des notes des commentaires, arrondie à une décimale.
     * Renvoie null quand personne n'a encore commenté (pas de note à afficher).
     */
    public function noteMoyenne(): ?float {
        $moyenne = $this->commentaires()->avg('note');
        return $moyenne === null ? null : round((float) $moyenne, 1);
    }

    /** Extensions des médias joués par le lecteur audio personnalisé (#40). */
    public const EXTENSIONS_AUDIO = ['mp3', 'ogg', 'oga', 'wav', 'm4a', 'aac', 'flac'];

    /** Vrai si le média de l'œuvre est un son (d'après l'extension de media_url). */
    public function estAudio(): bool {
        $extension = strtolower(pathinfo(parse_url($this->media_url ?? '', PHP_URL_PATH) ?? '', PATHINFO_EXTENSION));
        return in_array($extension, self::EXTENSIONS_AUDIO, true);
    }

    /**
     * Œuvres similaires (#28) : celles qui ont au moins un tag en commun
     * avec cette œuvre ou qui sont exposées dans une salle du même thème.
     *
     * Classement : d'abord le plus de tags communs, puis le même thème, puis le nom.
     * L'œuvre elle-même et les œuvres non validées sont exclues.
     */
    public function similaires(int $limite = 4): Collection {
        $tagIds = $this->tags()->pluck('tags.id');
        $theme = $this->salle?->theme;

        return self::query()
            ->whereKeyNot($this->getKey())
            ->where('valide', true)
            ->where(function (Builder $requete) use ($tagIds, $theme) {
                $requete->whereHas('tags', fn (Builder $tag) => $tag->whereIn('tags.id', $tagIds))
                    ->orWhereHas('salle', fn (Builder $salle) => $salle->where('theme', $theme));
            })
            // tags_communs_count = nombre de tags partagés avec cette œuvre
            ->withCount(['tags as tags_communs_count' => fn (Builder $tag) => $tag->whereIn('tags.id', $tagIds)])
            ->with('salle')
            ->orderByDesc('tags_communs_count')
            // 1 si la salle de l'œuvre a le même thème, 0 sinon (sous-requête)
            ->orderByDesc(
                Salle::query()
                    ->selectRaw('CASE WHEN theme = ? THEN 1 ELSE 0 END', [$theme])
                    ->whereColumn('salles.id', 'oeuvres.salle_id')
            )
            ->orderBy('nom')
            ->limit($limite)
            ->get();
    }
}
