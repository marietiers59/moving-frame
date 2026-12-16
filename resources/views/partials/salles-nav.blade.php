<nav class="salles" aria-label="Les salles">
    <h2 class="salles__titre">Les salles</h2>
    <ol class="salles__liste">
        @foreach ($navSalles as $s)
            <li class="salles__item">
                <a class="salle-rond {{ isset($salle) && $salle->is($s) ? 'salle-rond--active' : '' }}"
                   href="{{ route('salles.show', $s) }}" title="{{ $s->nom }}"
                   aria-label="Salle {{ $loop->iteration }} : {{ $s->nom }}"
                   @if (isset($salle) && $salle->is($s)) aria-current="page" @endif>{{ $loop->iteration }}</a>
            </li>
        @endforeach
    </ol>
</nav>
