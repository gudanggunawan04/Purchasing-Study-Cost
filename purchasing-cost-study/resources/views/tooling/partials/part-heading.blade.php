<header class="part-heading"><div><p class="kicker">PART {{ $pi + 1 }} · {{ $part['kind'] }}</p><h2>{{ $part['name'] }}</h2></div>
    <dl><div><dt>Part No.</dt><dd>{{ $part['number'] }}</dd></div>
    <div><dt>Material Spec</dt><dd>{{ $part['material'] ?? '—' }}</dd></div>
    <div><dt>Thickness</dt><dd>{{ $part['thickness'] ?? '—' }}</dd></div></dl>
</header>
