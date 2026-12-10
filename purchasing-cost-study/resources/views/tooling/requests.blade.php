@extends('tooling.layout')
@section('title','Permintaan quotation')
@section('content')
<header class="page-head"><div><p class="kicker">PURCHASING</p><h1>Permintaan quotation</h1></div><a class="button primary" href="{{ route('rfqs.create') }}">+ Buat RFQ</a></header>
<div class="metrics">@foreach($stats as $label=>$value)<div><span>{{ $label }}</span><strong>{{ $value }}</strong></div>@endforeach</div>
<section class="panel"><div class="section-head"><h2>Daftar RFQ</h2></div>
@if($requests->isEmpty())
    <div class="empty"><h3>Belum ada permintaan</h3><p>Daftarkan supplier, lalu buat RFQ pertama untuk mengirim spesifikasi tooling.</p><a class="inline-link" href="{{ route('suppliers.index') }}">Kelola supplier →</a></div>
@else
    <div class="scroll"><table><thead><tr><th>Referensi RFQ</th><th>Part</th><th>Target respons</th><th>Respons supplier</th><th>Dibuat</th></tr></thead><tbody>
    @foreach($requests as $rfq)<tr><td><a class="ref" href="{{ route('rfqs.show',$rfq) }}">{{ $rfq->reference }}</a></td><td>{{ count($rfq->parts) }}</td>
        <td>{{ $rfq->target_date?->format('d/m/Y') ?? '—' }}</td><td><strong>{{ $rfq->received_count }}</strong> / {{ $rfq->offers_count }} terkirim</td><td>{{ $rfq->created_at->format('d/m/Y') }}</td></tr>@endforeach
    </tbody></table></div>@include('tooling.partials.pages',['pages'=>$requests])
@endif
</section>
@endsection
