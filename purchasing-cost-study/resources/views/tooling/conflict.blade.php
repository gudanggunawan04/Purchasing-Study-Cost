@extends('tooling.layout')
@section('title','Versi penawaran berubah')
@section('content')<section class="panel narrow"><h1>Versi sudah berubah</h1><p>Penawaran ini telah disimpan atau dikirim dari sesi lain. Buka versi terbaru sebelum melanjutkan.</p><a class="button primary" href="{{ route('offers.show',$offer) }}">Buka penawaran</a></section>@endsection
