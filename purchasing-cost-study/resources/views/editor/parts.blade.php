<section data-panel="parts" class="part-layout">
    <aside class="card part-list"><h2>Kelompok part</h2><div id="part-list"></div>
        <div class="stack"><label>Baris part baru<input id="new-rows" type="number" min="1" max="100" value="1"></label>
            <button id="add-part">+ Tambah part</button></div>
    </aside>
    <div class="card part-form">
        <div class="section-head"><h2 id="part-heading">Detail part</h2><button class="text-danger" id="remove-part">Hapus part</button></div>
        <div class="part-meta"><div class="fields">
            <label>Part number<textarea rows="3" data-part="numbers" maxlength="1200"></textarea></label>
            <label>Part name<textarea rows="3" data-part="name" maxlength="1200"></textarea></label>
            <label>Supplier pemenang<select data-part="award" id="award"></select></label>
            <label>Jumlah part number award<input data-part="award_count" type="number" min="1" max="999"></label></div>
            <div class="photo"><img id="part-image" alt="Gambar part" hidden>
                <label class="upload">Pilih foto part<input id="part-file" type="file" accept="image/png,image/jpeg,image/webp"></label>
                <button id="clear-photo" class="plain">Hapus foto</button></div></div>
        <div class="section-head divider"><div><h3>Operasi dan quotation</h3><p class="hint">Nilai dalam rupiah. Tempel blok Excel mulai dari Description, target, atau harga supplier.</p></div>
            <button id="add-operation">+ Operasi</button></div>
        <div class="table-scroll"><table class="entry-table"><thead><tr id="op-head"><th>Jenis</th><th>Description</th><th>Target Cost from Eng</th>
            <th>Catatan target</th></tr></thead><tbody id="operations"></tbody></table></div>
        <div class="section-head divider"><h3>Rekap part</h3><span class="subtle" id="part-target"></span></div>
        <div class="table-scroll"><table class="compact"><thead><tr><th>Supplier</th><th>Quotation</th><th>Gap profit</th><th>Profit</th></tr></thead><tbody id="part-recap"></tbody></table></div>
        <details><summary>Keikutsertaan dan referensi supplier</summary>
            <p class="hint">Pilih “Gabungan” bila harga part sudah masuk penawaran part lain. Isi referensinya. Anotasi atas dan bawah tampil pada lembar cetak.</p>
            <button id="mark-empty">Tandai supplier tanpa harga sebagai tidak ikut</button>
            <div class="table-scroll"><table class="entry-table"><thead><tr><th>Supplier</th><th>Keikutsertaan</th><th>Referensi</th><th>Anotasi atas</th><th>Anotasi bawah</th></tr></thead><tbody id="offers"></tbody></table></div>
        </details>
    </div>
</section>
<template id="part-link-tpl"><button class="part-link"><span></span><strong></strong></button></template>
<template id="operation-tpl"><tr>
    <td><select data-op="kind" aria-label="Jenis operasi"><option value="standard">Reguler</option><option value="common">Proses bersama</option><option value="additional">Tambahan</option></select></td>
    <td><input data-op="description" aria-label="Description" maxlength="200"></td>
    <td><input data-op="target" inputmode="numeric" class="amount" aria-label="Target engineering"></td>
    <td><input data-op="target_note" aria-label="Catatan target" maxlength="200" placeholder="Mis. Common AL18"></td>
</tr></template>
<template id="price-tpl"><td><input class="amount" inputmode="numeric"><small class="line-gap"></small></td></template>
<template id="remove-op-tpl"><td><button class="plain" data-remove-op aria-label="Hapus operasi">Hapus</button></td></template>
<template id="offer-tpl"><tr><th></th><td><select data-offer="status" aria-label="Keikutsertaan"><option value="quoted">Menawar</option><option value="inactive">Tidak ikut</option><option value="included">Gabungan</option></select></td>
    <td><input data-offer="note" aria-label="Referensi" maxlength="200" placeholder="Mis. Gang AL18"></td>
    <td><input data-offer="before" aria-label="Anotasi atas" maxlength="200"></td><td><input data-offer="after" aria-label="Anotasi bawah" maxlength="200"></td></tr></template>
