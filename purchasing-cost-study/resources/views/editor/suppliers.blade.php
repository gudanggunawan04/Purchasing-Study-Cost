<section class="card" data-panel="suppliers" hidden>
    <div class="section-head"><h2>Supplier dan jenis quotation</h2><button id="add-supplier">+ Supplier</button></div>
    <div id="suppliers" class="supplier-grid"></div>
</section>
<template id="supplier-tpl"><div class="supplier-card"><div class="section-head"><h3></h3><button class="text-danger" data-remove-supplier>Hapus</button></div>
    <div class="fields"><label>Nama supplier<input data-supplier="name" maxlength="80" required></label>
        <label>Jenis quotation<input data-supplier="heading" maxlength="200" placeholder="Final Quotation"></label>
        <label>Tanggal quotation<input data-supplier="date" type="date"></label><label>Desimal profit rekap<select data-supplier="decimals"><option>0</option><option>1</option><option>2</option></select></label>
        <label class="wide">Catatan quotation<input data-supplier="note" maxlength="200"></label></div></div></template>
