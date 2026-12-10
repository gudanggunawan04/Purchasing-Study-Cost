@extends('tooling.layout')
@section('title','Aktivasi akun')
@section('content')
<section class="panel narrow"><p class="kicker">AKUN SUPPLIER</p><h1>Aktifkan akun</h1>
<p>{{ $account->name }} · {{ $account->email }}</p>
<form class="stack" method="post" action="{{ route('activation',$token) }}">@csrf
    <label>Kata sandi baru<input type="password" name="password" autocomplete="new-password" required minlength="12" maxlength="72"><small>Minimal 12 karakter.</small></label>
    <label>Ulangi kata sandi<input type="password" name="password_confirmation" autocomplete="new-password" required></label>
    <button class="primary">Aktifkan akun</button>
</form></section>
@endsection
