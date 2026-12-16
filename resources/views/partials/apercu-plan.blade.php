{{--
    Ticket #16 : champ « Plan » avec aperçu de l'image avant validation.
    Utilisation (dans un <form enctype="multipart/form-data">) :
        @include('partials.apercu-plan', ['urlActuelle' => null])                          // création
        @include('partials.apercu-plan', ['urlActuelle' => Storage::url($salle->plan_url)]) // modification
    <template x-if> ajoute ou retire les éléments du DOM : aucun style écrit ici.
    Les classes apercu-plan__* sont à habiller par les MMI.
--}}
<div class="apercu-plan" x-data="apercuPlan(@js($urlActuelle ?? null))">
    <p>
        <label for="plan">Plan</label>
        <input type="file" id="plan" name="plan" accept="image/jpeg,image/png,image/webp"
               aria-describedby="plan-aide" x-ref="champ" @change="choisir($event)">
        <span id="plan-aide" class="apercu-plan__aide">Image JPEG, PNG ou WebP, 2 Mo au maximum.</span>
    </p>

    <template x-if="erreur">
        <p class="apercu-plan__erreur" role="alert" x-text="erreur"></p>
    </template>

    <template x-if="url">
        <figure class="apercu-plan__figure">
            <img class="apercu-plan__image" :src="url" alt="Aperçu du plan de la salle">
            <figcaption class="apercu-plan__legende">
                <template x-if="estNouveau">
                    <span>Nouveau plan : <span x-text="nomFichier"></span> (pas encore enregistré)</span>
                </template>
                <template x-if="!estNouveau">
                    <span>Plan actuel</span>
                </template>
            </figcaption>
        </figure>
    </template>

    <template x-if="estNouveau">
        <button type="button" class="apercu-plan__annuler" @click="annuler($refs.champ)">Retirer ce plan</button>
    </template>
</div>
