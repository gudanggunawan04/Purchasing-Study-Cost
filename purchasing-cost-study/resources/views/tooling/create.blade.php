@extends('tooling.layout')
@section('title','Buat RFQ')
@section('content')
<a class="back" href="{{ route('rfqs.index') }}">← Daftar RFQ</a>
<header class="page-head"><div><p class="kicker">QUOTATION TOOLING</p><h1>Buat permintaan</h1></div></header>
@if($suppliers->isEmpty())<div class="notice">Daftarkan minimal satu supplier untuk menerbitkan RFQ. <a href="{{ route('suppliers.index') }}">Tambah supplier →</a></div>@endif
<form method="post" action="{{ route('rfqs.store') }}" data-builder>@csrf
    <section class="panel"><h2>Detail permintaan</h2><div class="fields">
        <label>Referensi RFQ<input name="reference" maxlength="100" value="{{ old('reference',$template['reference']) }}" required placeholder="Nomor dokumen RFQ"></label>
        <label>Kurs IDR per 1 CNY<input name="exchange_rate" type="number" min=".01" max="9999999.99" step=".01" required value="{{ old('exchange_rate',$template['exchange_rate']) }}"></label>
        <label>Target respons<input name="target_date" type="date" value="{{ old('target_date') }}"></label>
    </div><fieldset><legend>Supplier penerima</legend><div class="checks">@foreach($suppliers as $supplier)<label class="check"><input type="checkbox" name="suppliers[]" value="{{ $supplier->id }}" @checked(in_array($supplier->id,old('suppliers',[])))> {{ $supplier->name }}</label>@endforeach</div></fieldset></section>
    <div data-parts>@foreach(old('parts',$template['parts']) as $pi=>$part)@include('tooling.partials.part-form')@endforeach</div>
    <div class="actions"><button type="button" data-add-part>+ Tambah part</button><button class="primary" @disabled($suppliers->isEmpty())>Terbitkan ke supplier →</button></div>
</form>
<template id="part-template">@include('tooling.partials.part-form',['pi'=>0,'part'=>['operations'=>[[]]]])</template>
<template id="operation-template">@include('tooling.partials.operation-form',['pi'=>0,'oi'=>0,'item'=>[]])</template>
@endsection
