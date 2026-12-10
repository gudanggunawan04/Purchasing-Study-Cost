<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="referrer" content="same-origin">
    <title>@yield('title') · Study Cost</title>
    <link rel="stylesheet" href="{{ asset('css/tooling.css') }}">
    <script src="{{ asset('js/tooling.js') }}" defer></script>
</head>
<body>
<header class="mast"><div class="wrap mast-inner">
    <a class="brand" href="{{ route('home') }}"><i class="brandmark" aria-hidden="true"></i>Study Cost</a>
    @auth
        <nav class="menu" aria-label="Menu utama">
            @if(auth()->user()->isBuyer())
                <a href="{{ route('rfqs.index') }}" @class(['selected'=>request()->routeIs('rfqs.*','offers.show')])>Quotation</a>
                <a href="{{ route('suppliers.index') }}" @class(['selected'=>request()->routeIs('suppliers.*')])>Supplier</a>
                <a href="{{ route('studies.index') }}">Studi biaya</a>
            @else
                <a href="{{ route('offers.index') }}" class="selected">Permintaan saya</a>
            @endif
        </nav>
        <div class="account"><span>{{ auth()->user()->name }}</span><form method="post" action="{{ route('logout') }}">@csrf<button class="exit">Keluar</button></form></div>
    @endauth
</div></header>
<main class="wrap main">
    @if(session('success')) <div class="notice success" role="status">{{ session('success') }}</div> @endif
    @if($errors->any()) <div class="notice error" role="alert"><strong>Periksa isian berikut</strong><ul>@foreach(array_unique($errors->all()) as $error)<li>{{ $error }}</li>@endforeach</ul></div> @endif
    @yield('content')
</main>
</body></html>
