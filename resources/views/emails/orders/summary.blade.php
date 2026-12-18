<p>
    @if ($isAdminCopy)
        È stato concluso un nuovo ordine sul sito.
    @else
        Grazie per il tuo ordine. Ecco il riepilogo:
    @endif
</p>

<p><strong>Riferimento:</strong> {{ $order->reference ?? $order->id }}</p>

<ul>
    @foreach ($order->lines as $line)
        <li>
            {{ $line->description }} × {{ $line->quantity }} — {{ $line->total->formatted() }}
        </li>
    @endforeach
</ul>

<p><strong>Totale:</strong> {{ $order->total->formatted() }}</p>