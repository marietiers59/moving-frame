@extends("layout.app")

@section("contenu")
    <x-visite-salle :salle="$salle" :oeuvres="$oeuvres">
        @include("partials.salles-nav")

        {{-- Parcours : salles voisines, sous la liste des salles.
             Numéro en chiffres romains : la police Bella des boutons n'a pas de chiffres. --}}
        @php
            $romain = function (int $n) {
                $chiffres = ['M' => 1000, 'CM' => 900, 'D' => 500, 'CD' => 400, 'C' => 100, 'XC' => 90,
                    'L' => 50, 'XL' => 40, 'X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1];
                $texte = '';
                foreach ($chiffres as $lettres => $valeur) {
                    while ($n >= $valeur) {
                        $texte .= $lettres;
                        $n -= $valeur;
                    }
                }

                return $texte;
            };
        @endphp
        @foreach($salle->precedentes->take(1) as $precedente)
            <a class="btn-salles" href="{{ route('salles.show', $precedente) }}" aria-label="Salle précédente : {{ $precedente->nom }}">Salle précédente {{ $romain($precedente->id) }}</a>
        @endforeach
        @foreach($salle->suivantes->take(1) as $suivante)
            <a class="btn-salles" href="{{ route('salles.show', $suivante) }}" aria-label="Salle suivante : {{ $suivante->nom }}">Salle suivante {{ $romain($suivante->id) }}</a>
        @endforeach
    </x-visite-salle>
@endsection
