<section class="card" data-panel="approval" hidden>
    <h2>Catatan</h2><label>Catatan tambahan, satu per baris<textarea id="notes" rows="3"></textarea></label>
    <p class="hint">Jumlah part number pemenang dan cost saving ditambahkan otomatis saat mencetak.</p>
    <h2 class="divider">Persetujuan</h2><div id="signatures" class="supplier-grid"></div>
</section>
<template id="signature-tpl"><div class="supplier-card"><h3></h3><div class="fields">
    <label>Nama<input data-signature="name" maxlength="200"></label><label>Jabatan<input data-signature="position" maxlength="200"></label></div>
    <div class="signature-image"><img alt="Tanda tangan" hidden><label class="upload">Pilih gambar tanda tangan<input type="file" accept="image/png,image/jpeg,image/webp" data-sign-file></label>
    <button class="plain" data-clear-sign>Hapus gambar</button></div></div></template>
