@extends('layout')
@section('title', 'Daftar studi · Summary Study Cost')
@section('content')
<header class="page-heading"><p class="eyebrow">PURCHASING</p><h1>Daftar studi biaya</h1></header>
@if($errors->any()) <div class="alert" role="alert">{{ $errors->first() }}</div> @endif
<div class="start-grid">
    <section class="card new-study">
        <h2>Buat studi baru</h2>
        <form method="post" action="{{ route('studies.store') }}">
            @csrf
            <input type="hidden" name="template" value="blank">
            <label>Judul studi<input name="title" required maxlength="200" value="{{ old('title') }}" placeholder="Contoh: Renewal Dies Batch 3"></label>
            <button class="primary">Buat studi</button>
        </form>
    </section>
    <section class="card sample-card">
        <p class="eyebrow">CONTOH DARI PDF</p><h2>Renewal Dies MMKI 4L45W</h2>
        <p>Batch 2 · 7 kelompok part · 6 supplier</p>
        <form method="post" action="{{ route('studies.store') }}">@csrf
            <input type="hidden" name="template" value="example"><button>Buat salinan Batch 2</button>
        </form>
    </section>
</div>
<section class="card"><h2>Studi tersimpan</h2>
    @forelse($studies as $study)
        <a class="study-row" href="{{ route('studies.edit', $study) }}"><span><strong>{{ $study->title }}</strong>
            <small>Revisi {{ $study->version }} · {{ $study->updated_at->timezone('Asia/Jakarta')->format('d/m/Y H:i') }} WIB</small></span><span aria-hidden="true">→</span></a>
    @empty
        <p>Belum ada studi. Buat studi kosong atau gunakan contoh Batch 2.</p>
    @endforelse
    <nav class="paging">@if($studies->previousPageUrl()) <a href="{{ $studies->previousPageUrl() }}">← Sebelumnya</a> @endif
    @if($studies->nextPageUrl()) <a href="{{ $studies->nextPageUrl() }}">Berikutnya →</a> @endif</nav>
</section>
@endsection
