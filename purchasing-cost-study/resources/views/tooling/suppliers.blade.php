@extends('tooling.layout')
@section('title','Supplier')
@section('content')
<header class="page-head"><div><p class="kicker">PURCHASING</p><h1>Direktori supplier</h1></div></header>
@if(session('activation'))<div class="notice success"><strong>Tautan aktivasi siap dibagikan</strong><p>Kirim tautan ini secara pribadi kepada supplier. Tautan berlaku 7 hari dan dapat digunakan satu kali.</p>
<div class="copy"><input aria-label="Tautan aktivasi supplier" readonly value="{{ session('activation') }}"><button type="button" data-copy>Salin tautan</button></div></div>@endif
<div class="split"><section class="panel"><h2>Daftar supplier</h2>
    @forelse($suppliers as $supplier)<div class="supplier-row"><div><strong>{{ $supplier->name }}</strong><small>{{ $supplier->email }}</small></div>
        @if($supplier->password)<span class="status done">Aktif</span>
        @else<form method="post" action="{{ route('suppliers.renew',$supplier) }}">@csrf<button>Buat ulang tautan</button></form>@endif
    </div>@empty<div class="empty"><p>Belum ada supplier terdaftar.</p></div>@endforelse
    @include('tooling.partials.pages',['pages'=>$suppliers])
</section><section class="panel"><h2>Tambah supplier</h2>
<form method="post" action="{{ route('suppliers.store') }}" class="stack">@csrf
    <label>Nama perusahaan<input name="name" required maxlength="150" value="{{ old('name') }}"></label>
    <label>Email akun supplier<input name="email" type="email" required maxlength="200" value="{{ old('email') }}"></label>
    <button class="primary">Buat tautan aktivasi</button>
</form></section></div>
@endsection
