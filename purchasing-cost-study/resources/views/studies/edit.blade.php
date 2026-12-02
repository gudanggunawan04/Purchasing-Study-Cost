@extends('layout')
@section('title', $study->title.' · Summary Study Cost')
@section('content')
<div id="editor" data-version="{{ $study->version }}" data-study="{{ $study->id }}"
     data-update="{{ route('studies.update', $study) }}" data-preview="{{ route('studies.preview', $study) }}"
     data-report="{{ route('studies.report', $study) }}" data-images="{{ asset('images') }}/">
    <a class="back" href="{{ route('studies.index') }}">← Daftar studi</a>
    <header class="heading-row"><div><p class="eyebrow">LEMBAR STUDI BIAYA</p><h1 id="study-title">{{ $study->title }}</h1></div>
        <div class="actions"><button id="report">Lihat lembar cetak</button><button class="primary" id="save">Simpan studi</button></div></header>
    <p class="save-status" id="status" role="status">Tersimpan · Revisi {{ $study->version }}</p>
    <div class="alert" id="error" role="alert" hidden></div>
    <div class="metrics" id="summary">@include('editor.summary')</div>
    <nav class="tabs" aria-label="Bagian formulir">
        <button data-tab="parts" aria-pressed="true">Part &amp; operasi</button>
        <button data-tab="suppliers" aria-pressed="false">Supplier</button>
        <button data-tab="document" aria-pressed="false">Identitas studi</button>
        <button data-tab="approval" aria-pressed="false">Catatan &amp; persetujuan</button>
    </nav>
    @include('editor.parts')
    @include('editor.suppliers')
    <section class="card" data-panel="document" hidden><h2>Identitas studi</h2>
        <div class="fields"><label class="wide">Judul studi<input data-doc="title" required maxlength="200"></label>
            <label>Perusahaan<input data-doc="company" required maxlength="200"></label>
            <label>Label anggaran<input data-doc="budget_label" required maxlength="100"></label>
            <label class="wide">Alamat footer<input data-doc="address" maxlength="1200"></label>
            <label>Ukuran cetak<select data-doc="paper"><option>A3</option><option>A4</option></select></label></div>
        <details><summary>Impor draf dari HTML lama</summary>
            <p class="hint">Pilih file JSON dari penyimpanan HTML lama. Periksa jumlah part number award setelah impor. Cara mengekspor draf tersedia di README.</p>
            <label class="upload">Pilih JSON lama<input id="legacy-file" type="file" accept=".json,application/json"></label>
        </details>
    </section>
    @include('editor.approval')
</div>
<script type="application/json" id="initial-document">@json($document)</script>
@endsection
@push('scripts')
<script type="module" src="{{ asset('js/editor.js') }}"></script>
@endpush
