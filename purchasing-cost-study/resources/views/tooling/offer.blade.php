@extends('tooling.layout')
@section('title',$rfq->reference.' · '.$offer->supplier->name)
@section('content')
<a class="back" href="{{ auth()->user()->isBuyer() ? route('rfqs.show',$rfq) : route('offers.index') }}">← {{ auth()->user()->isBuyer() ? 'Perbandingan penawaran' : 'Permintaan saya' }}</a>
<header class="page-head"><div><p class="kicker">QUOTATION TOOLING</p><h1>{{ $rfq->reference }}</h1>
    <p class="byline">{{ $offer->supplier->name }} @include('tooling.partials.status')
    @if($offer->submitted_at) · {{ $offer->submitted_at->format('d/m/Y H:i') }} WIB @endif</p></div>
    @if(!$editable)<button type="button" data-print>Cetak / Simpan PDF</button>@endif</header>
@include('tooling.partials.metadata')
<form method="post" action="{{ route('offers.update',$offer) }}" data-sheet data-rate="{{ $rfq->exchange_rate }}">
@if($editable)
    @csrf @method('PUT')<input type="hidden" name="revision" value="{{ old('revision',$offer->revision) }}">
    <p>Isi <strong>harga penawaran (CNY)</strong> untuk setiap operasi sesuai spesifikasi dan jumlah yang diminta Purchasing.</p>
@endif
@if($offer->logo)<img class="logo" src="{{ $offer->logo }}" alt="Logo {{ $offer->supplier->name }}">@endif
@php($index=0)
@foreach($rfq->parts as $pi=>$part)
<section class="panel worksheet">@include('tooling.partials.part-heading')
<div class="scroll"><table class="quote-table"><thead><tr>
    <th>Operasi &amp; tooling</th><th>Dies</th><th>Jig</th><th>CF</th><th>Tonnage (T)</th><th>Die Height (DH)</th><th>Kategori</th><th class="num">Harga (CNY)</th><th class="num">Biaya (IDR)</th>
</tr></thead><tbody>
@foreach($part['operations'] as $op)
<tr data-offer-line><td class="operation-label">@include('tooling.partials.operation-label')</td>
    @foreach(['dies'=>'Dies','jig'=>'Jig','cf'=>'CF','tonnage'=>'Tonnage (T)','height'=>'Die Height (DH)','category'=>'Kategori'] as $key=>$label)
        <td data-label="{{ $label }}">{{ $lines[$index][$key] ?? '—' }}</td>
    @endforeach
    <td class="num" data-label="Harga (CNY)">
        @if($editable)
            <input type="number" min="0" step=".01" data-key="price" name="lines[{{ $index }}][price]"
                aria-label="Harga (CNY) · {{ $part['number'] }} · {{ $op['detail'] }}"
                value="{{ old('lines.'.$index.'.price', $lines[$index]['price']) }}">
        @else
            {{ \App\Domain\Tooling\ToolingTotals::display($lines[$index]['price']) }}
        @endif
    </td>
    <td class="num converted" data-label="Biaya (IDR)" data-idr>{{ \App\Domain\Tooling\ToolingTotals::display($totals->converted[$index]) }}</td>
</tr>
@php($index++)
@endforeach
</tbody></table></div></section>
@endforeach
<section class="summary"><div><p class="kicker">REKAP PENAWARAN</p><h2>Total tooling</h2>
    <p class="quantities">@foreach(['dies'=>'Dies','jig'=>'Jig','cf'=>'CF'] as $key=>$label)<span><b data-total="{{ $key }}">{{ $totals->quantities[$key] }}</b> {{ $label }}</span>@endforeach</p></div>
    <div class="money"><small>Total CNY</small><strong>¥ <span data-total="cny">{{ \App\Domain\Tooling\ToolingTotals::display($totals->cny) }}</span></strong></div>
    <div class="money"><small>Total IDR</small><strong>Rp <span data-total="idr">{{ \App\Domain\Tooling\ToolingTotals::display($totals->idr) }}</span></strong></div></section>
@if($editable)<div class="submit-help">Simpan draf untuk melanjutkan nanti. Setelah dikirim, penawaran menjadi final dan dapat dilihat Purchasing.</div>
<div class="actions end"><button name="action" value="draft">Simpan draf</button>
<button class="primary" name="action" value="submit">Kirim penawaran final →</button></div>@endif
</form>
@endsection
