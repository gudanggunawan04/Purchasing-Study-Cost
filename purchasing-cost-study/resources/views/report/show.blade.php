@use('App\Domain\StudyCost\Display')
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $document['title'] }}</title>
    <link rel="stylesheet" href="{{ asset('css/report.css') }}">
    <script src="{{ asset('js/report.js') }}" defer></script>
</head>
<body class="paper-{{ strtolower($document['paper']) }}">
<nav class="print-controls"><a href="{{ route('studies.edit', $study) }}">← Kembali ke input</a>
    <span>{{ $document['paper'] }} · Lanskap · Revisi {{ $study->version }}</span>
    <button id="zoom">Lihat ukuran penuh</button><button id="print">Cetak / Simpan PDF</button>
</nav>
<div id="viewport"><article id="sheet" data-paper="{{ $document['paper'] }}" data-suppliers="{{ count($document['suppliers']) }}">
    <header class="letterhead"><div><img src="{{ asset('images/company.jpg') }}" alt="Summit Adyawinsa"><small>{{ $document['company'] }}</small></div>
        <h1>{{ $document['title'] }}</h1></header>
    <table class="matrix"><colgroup><col class="col-no"><col class="col-number"><col class="col-name"><col class="col-op"><col class="col-target">
        @foreach($document['suppliers'] as $supplier)<col class="col-price"><col class="col-gap"><col class="col-rate">@endforeach
    </colgroup><thead><tr><th rowspan="2">No</th><th rowspan="2">Part Number</th><th rowspan="2">Part Name</th>
        <th rowspan="2">Description</th><th rowspan="2">Target Cost<br>from Eng</th>
        @foreach($document['suppliers'] as $supplier)
            <th class="band-{{ $loop->index % 6 }}">{{ $supplier['heading'] }}<br>{{ Display::date($supplier['date']) }}
                @if($supplier['note'])<small>{{ $supplier['note'] }}</small>@endif</th>
            <th colspan="2" class="band-{{ $loop->index % 6 }}">Gap Profit</th>
        @endforeach
    </tr><tr>@foreach($document['suppliers'] as $supplier)<th colspan="3" class="band-{{ $loop->index % 6 }}">{{ $supplier['name'] }}</th>@endforeach</tr></thead>
    @foreach($document['parts'] as $index => $part)
        @include('report.part', ['figures' => $summary['parts'][$index]])
    @endforeach
    <tbody class="totals"><tr><th colspan="3" rowspan="2" class="clear"></th><th>Grand Total</th><td>{{ Display::money($summary['target']) }}</td>
        @foreach($document['suppliers'] as $supplier)
            <td class="{{ isset($summary['quantities'][$supplier['id']]) ? 'awarded' : '' }}">{{ Display::money(($summary['suppliers'][$supplier['id']] ?? null)?->price) }}</td><td colspan="2"></td>
        @endforeach</tr><tr><th>Profit</th><td></td>@foreach($document['suppliers'] as $supplier)
            <td class="{{ isset($summary['quantities'][$supplier['id']]) ? 'awarded' : '' }}">{{ Display::percent(($summary['suppliers'][$supplier['id']] ?? null)?->percent(), $supplier['decimals']) }}</td><td colspan="2"></td>
        @endforeach</tr></tbody>
    </table>
    @php($winnerNames = collect($document['suppliers'])->filter(fn($s) => isset($summary['quantities'][$s['id']]))->pluck('name')->implode(' + '))
    <section class="bottom"><div>
        <table class="award-box">
            <tr><th>{{ $document['budget_label'] }}{{ $summary['awarded'] < count($document['parts']) ? ' (part ber-award lengkap)' : '' }}</th><td>{{ Display::money($summary['award']->target) }}</td></tr>
            <tr><th>{{ $winnerNames ?: 'Total award' }}</th><td>{{ Display::money($summary['award']->price) }}</td></tr>
            <tr><th>Cost Saving</th><td>{{ Display::percent($summary['award']->percent(), 1) }}</td></tr>
        </table>
        <h2>Note</h2><ol>
            @foreach($document['notes'] as $note) @if($note)<li>{{ $note }}</li>@endif @endforeach
            @foreach($document['suppliers'] as $supplier)
                @if(isset($summary['quantities'][$supplier['id']]))
                    <li>{{ $supplier['name'] }} mendapat item renewal sebanyak {{ $summary['quantities'][$supplier['id']] }} part number.</li>
                @endif
            @endforeach
            @if($summary['awarded'])<li>Cost saving sebesar <strong>{{ Display::percent($summary['award']->percent(), 1) }} ({{ Display::money($summary['award']->gap()) }})</strong>.</li>@endif
            @if($summary['awarded'] < count($document['parts']))<li>Award lengkap untuk {{ $summary['awarded'] }} dari {{ count($document['parts']) }} kelompok part.</li>@endif
        </ol>
    </div>
    <table class="signatures"><thead><tr>@foreach($document['signatures'] as $sig)<th>{{ $sig['role'] }}</th>@endforeach</tr></thead>
        <tbody><tr>@foreach($document['signatures'] as $sig)<td class="sign-space">@if($sig['image'])<img src="{{ Display::image($sig['image']) }}" alt="Tanda tangan {{ $sig['name'] }}">@endif</td>@endforeach</tr>
        <tr>@foreach($document['signatures'] as $sig)<td>{{ $sig['name'] }}</td>@endforeach</tr>
        <tr>@foreach($document['signatures'] as $sig)<td>{{ $sig['position'] }}</td>@endforeach</tr></tbody>
    </table></section>
    <footer><strong>{{ $document['company'] }}</strong>{{ $document['address'] }}</footer>
</article></div></body></html>
