@extends('tooling.layout')
@section('title','Permintaan saya')
@section('content')
<header class="page-head"><div><p class="kicker">PORTAL SUPPLIER</p><h1>Permintaan saya</h1></div></header>
<section class="panel"><h2>Permintaan penawaran</h2>
@if($offers->isEmpty())<div class="empty"><h3>Belum ada RFQ</h3><p>Permintaan dari Purchasing akan muncul di sini.</p></div>
@else<div class="scroll"><table><thead><tr><th>Referensi RFQ</th><th>Part</th><th>Target respons</th><th>Status</th><th></th></tr></thead><tbody>
@foreach($offers as $offer)<tr><td class="ref">{{ $offer->rfq->reference }}</td><td>{{ count($offer->rfq->parts) }}</td>
<td>{{ $offer->rfq->target_date?->format('d/m/Y') ?? '—' }}</td><td>@include('tooling.partials.status')</td>
<td><a class="inline-link" href="{{ route('offers.show',$offer) }}">{{ $offer->submitted_at ? 'Lihat penawaran' : 'Isi penawaran' }} →</a></td></tr>@endforeach
</tbody></table></div>@include('tooling.partials.pages',['pages'=>$offers])@endif</section>
@endsection
