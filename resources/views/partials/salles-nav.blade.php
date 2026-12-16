<nav class="salles" aria-label="Les salles">
    <ol class="salles__liste">
        @foreach ($navSalles as $s)
            <li class="salles__item">
                <a class="salle-ticket {{ isset($salle) && $salle->is($s) ? 'salle-ticket--active' : '' }}"
                   href="{{ route('salles.show', $s) }}" title="{{ $s->nom }}"
                   @if (isset($salle) && $salle->is($s)) aria-current="page" @endif>
                    <img src="{{ Vite::asset('resources/images/tickets/salle-' . $loop->iteration . '.png') }}"
                         alt="Salle {{ $loop->iteration }} : {{ $s->nom }}">
                </a>
            </li>
        @endforeach
    </ol>
</nav>
