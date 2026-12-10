<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Summary Study Cost')</title>
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    @stack('head')
</head>
<body>
<header class="topbar">
    <div class="top-inner">
        <a class="brand" href="{{ route('studies.index') }}"><span class="monogram">SC</span> Summary Study Cost</a>
        <a class="department" href="{{ route('rfqs.index') }}">Kembali ke portal quotation →</a>
    </div>
</header>
<main class="container">@yield('content')</main>
@stack('scripts')
</body>
</html>
