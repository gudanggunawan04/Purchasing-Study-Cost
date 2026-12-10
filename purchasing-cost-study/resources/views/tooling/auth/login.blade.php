@extends('tooling.layout')
@section('title','Masuk')
@section('content')
<div class="auth-grid">
    <section class="auth-intro">
        <div><p class="kicker">PURCHASING &amp; SUPPLIER</p><h1>Portal quotation<br>tooling<span>.</span></h1>
        <p>Kelola permintaan, isi biaya per operasi, dan kirim penawaran langsung ke Purchasing.</p></div>
        <div class="die-drawing" aria-hidden="true"><div class="die-top"></div><div class="die-bottom"></div><div class="dimension"></div></div>
    </section>
    <section class="auth-form panel"><h2>Masuk ke portal</h2>
        <form method="post" action="{{ route('login') }}" class="stack">@csrf
            <label>Email<input type="email" name="email" autocomplete="username" required autofocus value="{{ old('email') }}"></label>
            <label>Kata sandi<input type="password" name="password" autocomplete="current-password" required></label>
            <button class="primary">Masuk <span aria-hidden="true">→</span></button>
        </form>
        <p class="hint">Supplier baru dapat mengaktifkan akun melalui tautan dari tim Purchasing.</p>
    </section>
</div>
@endsection
