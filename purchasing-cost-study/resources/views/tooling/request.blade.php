@extends('tooling.layout')
@section('title',$rfq->reference)
@section('content')
<a class="back" href="{{ route('rfqs.index') }}">← Daftar RFQ</a>
<header class="page-head"><div><p class="kicker">PERMINTAAN QUOTATION</p><h1>{{ $rfq->reference }}</h1></div></header>
@include('tooling.partials.metadata')
<section class="panel"><h2>Perbandingan penawaran</h2>
<div class="scroll"><table><thead><tr><th>Supplier</th><th>Status</th><th class="num">Total CNY</th><th class="num">Total IDR</th><th></th></tr></thead><tbody>
@foreach($rfq->offers as $offer)<tr><td><strong>{{ $offer->supplier->name }}</strong></td><td>@include('tooling.partials.status')</td>
    @if(isset($totals[$offer->id]))
        <td class="num">{{ \App\Domain\Tooling\ToolingTotals::display($totals[$offer->id]->cny) }}</td><td class="num">{{ \App\Domain\Tooling\ToolingTotals::display($totals[$offer->id]->idr) }}</td>
        <td><a class="inline-link" href="{{ route('offers.show',$offer) }}">Rincian →</a></td>
    @else
        <td class="num">—</td><td class="num">—</td>
        <td><details><summary>Logo supplier</summary>
            <form method="post" action="{{ route('offers.logo',$offer) }}" enctype="multipart/form-data" class="stack">
                @csrf @method('PUT')
                @if($offer->logo)<img class="logo" src="{{ $offer->logo }}" alt="Logo {{ $offer->supplier->name }}">@endif
                <label>Logo {{ $offer->supplier->name }}<input type="file" name="logo" accept="image/png,image/jpeg"><small>JPG atau PNG, maksimal 512 KB dan 2.000 × 2.000 piksel.</small></label>
                <button>Simpan logo</button>
                @if($offer->logo)<button name="remove_logo" value="1">Hapus logo</button>@endif
            </form>
        </details></td>
    @endif
</tr>@endforeach</tbody></table></div></section>
@foreach($rfq->parts as $pi=>$part)<section class="panel">
    @include('tooling.partials.part-heading')
    <div class="scroll"><table><thead><tr><th>Operasi &amp; tooling</th><th>Dies</th><th>Jig</th><th>CF</th><th>Tonnage (T)</th><th>Die Height (DH)</th><th>Kategori</th></tr></thead><tbody>
    @foreach($part['operations'] as $op)<tr><td class="operation-label">@include('tooling.partials.operation-label')</td>
        @foreach(['dies','jig','cf','tonnage','height','category'] as $key)<td>{{ $op[$key] ?? '—' }}</td>@endforeach</tr>@endforeach</tbody></table></div>
</section>@endforeach
@endsection
