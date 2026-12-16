{{-- Il n'y a que 5 tickets : au-delà de la 5e salle, on reprend au premier --}}
<nav class="salles" aria-label="Les salles">
    <ol class="salles__liste">
        @foreach ($navSalles as $s)
            <li class="salles__item">
                <a class="salle-ticket {{ isset($salle) && $salle->is($s) ? 'salle-ticket--active' : '' }}"
                   href="{{ route('salles.show', $s) }}" title="{{ $s->nom }}"
                   @if (isset($salle) && $salle->is($s)) aria-current="page" @endif>
                    <img src="{{ Vite::asset('resources/images/tickets/salle-' . ($loop->index % 5 + 1) . '.png') }}"
                         alt="Salle {{ $loop->iteration }} : {{ $s->nom }}">
                </a>
            </li>
        @endforeach
    </ol>
</nav>
