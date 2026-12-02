import { Worksheet, newPart, newOperation, parseAmount, amountText, currency, percent, readImage } from './worksheet.js';

import { importLegacy } from './legacy.js';

const el = id => document.getElementById(id);
const clone = name => el(name + '-tpl').content.firstElementChild.cloneNode(true);
const setFields = (root, attribute, values) => {
    root.querySelectorAll('[' + attribute + ']').forEach(input => {
        input.value = values[input.getAttribute(attribute)] ?? '';
    });
};
const cell = (text, tag = 'td') => {
    const node = document.createElement(tag);
    node.textContent = text;
    return node;
};

class StudyEditor {
    constructor(root, initial) {
        this.root = root;
        this.version = Number(root.dataset.version);
        this.draftKey = 'study-cost:' + root.dataset.study;
        this.sequence = 0;
        this.dirty = false;
        this.saving = false;
        this.figures = [];
        let doc = initial;
        try {
            const draft = JSON.parse(localStorage.getItem(this.draftKey));
            if (draft?.version === this.version && draft.document?.parts?.length) {
                doc = draft.document;
                this.dirty = true;
                this.status('Draf lokal dipulihkan. Klik Simpan studi untuk menyimpannya.');
            }
        } catch { /* Storage may be unavailable in private browsing. */ }
        this.sheet = new Worksheet(doc);
        this.bind();
        this.render();
        this.preview();
    }

    status(message) { el('status').textContent = message; }
    error(message = '') { el('error').textContent = message; el('error').hidden = !message; }

    bind() {
        this.root.addEventListener('input', e => this.input(e.target));
        this.root.addEventListener('change', e => this.change(e.target));
        this.root.addEventListener('click', e => this.click(e));
        this.root.addEventListener('paste', e => this.paste(e));
        this.root.addEventListener('focusout', e => {
            if (e.target.matches('.amount')) e.target.value = amountText(parseAmount(e.target.value));
        });
        window.addEventListener('beforeunload', e => {
            if (this.dirty) { e.preventDefault(); e.returnValue = ''; }
        });
    }

    changed() {
        this.sequence++;
        this.dirty = true;
        this.figures = [];
        this.renderRecap();
        el('summary').setAttribute('aria-busy', 'true');
        this.status('Menunggu perhitungan · Perubahan belum disimpan');
        this.writeDraft();
        clearTimeout(this.timer);
        this.timer = setTimeout(() => this.preview(), 420);
    }

    writeDraft() {
        try {
            localStorage.setItem(this.draftKey, JSON.stringify({version: this.version, document: this.sheet.data}));
        } catch {
            this.status('Draf browser tidak tersedia. Klik Simpan studi untuk menyimpan ke database.');
        }
    }

    async request(url, method) {
        const response = await fetch(url, {
            method, credentials: 'same-origin',
            headers: {'Content-Type': 'application/json', Accept: 'application/json', 'X-CSRF-TOKEN': document.querySelector('meta[name=csrf-token]').content},
            body: JSON.stringify({version: this.version, document: this.sheet.data}),
        });
        const result = await response.json().catch(() => ({}));
        if (!response.ok) {
            const details = Object.entries(result.errors ?? {}).slice(0, 4).map(([field, messages]) =>
                field.replace(/^document\./, '') + ' — ' + messages[0]).join('\n');
            throw new Error(details || (response.status === 419 ? 'Sesi berakhir. Muat ulang untuk memulihkan draf.' :
                result.message || 'Permintaan gagal (HTTP ' + response.status + ').'));
        }
        return result;
    }

    async preview() {
        const seq = this.sequence;
        try {
            const result = await this.request(this.root.dataset.preview, 'POST');
            if (seq !== this.sequence) return;
            el('summary').innerHTML = result.summary; // Escaped Blade fragment from this app.
            el('summary').removeAttribute('aria-busy');
            this.figures = result.part;
            this.renderRecap();
            if (!this.conflict) this.error();
            if (this.dirty) this.status('Perubahan belum disimpan');
        } catch (e) {
            if (seq === this.sequence) { this.error(e.message); this.status('Rekap belum diperbarui. Periksa input.'); }
        }
    }

    async save(openReport = false) {
        if (this.saving) return;
        this.saving = true;
        el('save').disabled = el('report').disabled = true;
        const seq = this.sequence;
        try {
            if (this.dirty) {
                const result = await this.request(this.root.dataset.update, 'PUT');
                this.version = result.version;
                this.dirty = this.sequence !== seq;
                if (this.dirty) this.writeDraft();
                else { try { localStorage.removeItem(this.draftKey); } catch {} }
            }
            this.conflict = false;
            this.error();
            this.status(this.dirty ? 'Perubahan terbaru masih perlu disimpan.' : 'Tersimpan · Revisi ' + this.version);
            if (openReport && !this.dirty) location.assign(this.root.dataset.report);
        } catch (e) {
            this.conflict = true;
            this.error(e.message);
            this.status('Penyimpanan belum berhasil.');
        } finally {
            this.saving = false;
            el('save').disabled = el('report').disabled = false;
        }
    }

    render() {
        setFields(this.root, 'data-doc', this.sheet.data);
        el('study-title').textContent = this.sheet.data.title;
        el('notes').value = this.sheet.data.notes.join('\n');
        this.renderSuppliers();
        this.renderPart();
        this.renderSignatures();
    }

    renderSuppliers() {
        el('suppliers').replaceChildren(...this.sheet.data.suppliers.map((supplier, index) => {
            const card = clone('supplier');
            card.dataset.index = index;
            card.querySelector('h3').textContent = supplier.name || 'Supplier';
            setFields(card, 'data-supplier', supplier);
            card.querySelector('button').disabled = this.sheet.data.suppliers.length === 1;
            return card;
        }));
    }

    renderPartList() {
        el('part-list').replaceChildren(...this.sheet.data.parts.map((part, index) => {
            const button = clone('part-link');
            button.dataset.partIndex = index;
            button.setAttribute('aria-current', String(index === this.sheet.active));
            button.querySelector('span').textContent = 'Kelompok ' + (index + 1);
            button.querySelector('strong').textContent = part.numbers?.split('\n')[0] || 'Part baru';
            return button;
        }));
    }

    renderPart() {
        const {part, data, active} = this.sheet;
        this.renderPartList();
        el('part-heading').textContent = 'Detail part · ' + (active + 1);
        el('remove-part').disabled = data.parts.length === 1;
        const available = data.suppliers.filter(s => this.sheet.offer(part, s.id).status === 'quoted');
        el('award').replaceChildren(new Option('Belum dipilih', ''), ...available.map(s => new Option(s.name, s.id)));
        setFields(this.root, 'data-part', part);
        this.image(el('part-image'), part.image);
        el('clear-photo').hidden = !part.image;
        const header = el('op-head');
        while (header.children.length > 4) header.lastElementChild.remove();
        data.suppliers.forEach(s => header.append(cell(s.name, 'th')));
        header.append(cell('Aksi', 'th'));
        el('operations').replaceChildren(...part.operations.map((op, row) => {
            const tr = clone('operation');
            tr.dataset.row = row;
            setFields(tr, 'data-op', op);
            tr.querySelector('[data-op=target]').value = amountText(op.target);
            data.suppliers.forEach(s => {
                const td = clone('price');
                const input = td.firstElementChild;
                input.dataset.price = s.id;
                input.disabled = this.sheet.offer(part, s.id).status !== 'quoted';
                input.setAttribute('aria-label', 'Quotation ' + s.name + ', operasi ' + (row + 1));
                input.value = amountText(op.prices[s.id]);
                tr.append(td);
            });
            const actions = clone('remove-op');
            actions.firstElementChild.disabled = part.operations.length === 1;
            tr.append(actions);
            return tr;
        }));
        el('offers').replaceChildren(...data.suppliers.map(s => {
            const tr = clone('offer');
            tr.dataset.id = s.id;
            tr.querySelector('th').textContent = s.name;
            setFields(tr, 'data-offer', this.sheet.offer(part, s.id));
            return tr;
        }));
        this.renderRecap();
    }

    renderRecap() {
        const figure = this.figures[this.sheet.active];
        el('operations').querySelectorAll('[data-price]').forEach(input => {
            const row = Number(input.closest('tr').dataset.row);
            const line = figure?.lines?.[row]?.[input.dataset.price];
            input.nextElementSibling.textContent = !input.disabled && line ? 'Gap ' + currency(line.gap) + ' · ' + percent(line.percent) : '';
        });
        el('part-target').textContent = figure ? 'Target ' + currency(figure.target) : 'Menunggu perhitungan…';
        el('part-recap').replaceChildren(...this.sheet.data.suppliers.map(s => {
            const offer = figure?.offers[s.id];
            const tr = document.createElement('tr');
            const state = this.sheet.offer(this.sheet.part, s.id).status;
            let name = s.name;
            if (state === 'included') name += ' · gabungan';
            if (state === 'inactive') name += ' · tidak ikut';
            if (state === 'quoted' && offer && !offer.complete) name += ' · belum lengkap';
            tr.append(cell(name), cell(currency(offer?.price)), cell(currency(offer?.gap)), cell(percent(offer?.percent)));
            return tr;
        }));
    }

    image(node, value) {
        value = typeof value === 'string' && (/^parts\/part-[1-7]\.jpg$/.test(value) || /^data:image\/(?:png|jpeg);base64,/.test(value)) ? value : '';
        node.hidden = !value;
        if (!value) { node.removeAttribute('src'); return; }
        node.src = value.startsWith('parts/') ? this.root.dataset.images + value : value;
    }

    renderSignatures() {
        el('signatures').replaceChildren(...this.sheet.data.signatures.map((sig, index) => {
            const card = clone('signature');
            card.dataset.index = index;
            card.querySelector('h3').textContent = sig.role;
            setFields(card, 'data-signature', sig);
            this.image(card.querySelector('img'), sig.image);
            card.querySelector('[data-clear-sign]').hidden = !sig.image;
            return card;
        }));
    }

    input(t) {
        const d = t.dataset, {data, part} = this.sheet;
        if ('doc' in d) {
            data[d.doc] = t.value;
            if (d.doc === 'title') el('study-title').textContent = t.value;
        } else if ('part' in d) {
            part[d.part] = d.part === 'award_count' ? Number(t.value) : (t.value || null);
            if (d.part === 'numbers') this.renderPartList();
        } else if ('op' in d || 'price' in d) {
            const op = part.operations[Number(t.closest('tr').dataset.row)];
            if ('price' in d) op.prices[d.price] = parseAmount(t.value);
            else op[d.op] = d.op === 'target' ? parseAmount(t.value) : t.value;
        } else if ('supplier' in d) {
            const index = Number(t.closest('[data-index]').dataset.index);
            data.suppliers[index][d.supplier] = d.supplier === 'decimals' ? Number(t.value) : t.value || null;
            if (d.supplier === 'name') {
                t.closest('[data-index]').querySelector('h3').textContent = t.value;
                this.renderPart();
            }
        } else if ('offer' in d) {
            const id = t.closest('tr').dataset.id;
            this.sheet.offer(part, id)[d.offer] = t.value;
            if (d.offer === 'status') {
                if (part.award === id && t.value !== 'quoted') part.award = null;
                this.renderPart();
            }
        } else if ('signature' in d) {
            data.signatures[t.closest('[data-index]').dataset.index][d.signature] = t.value;
        } else if (t.id === 'notes') {
            data.notes = t.value.split('\n').filter(line => line.trim());
        } else return;
        this.changed();
    }

    async change(t) {
        if (t.type !== 'file' || !t.files[0]) return;
        if (t.id === 'legacy-file') {
            try {
                const imported = importLegacy(JSON.parse(await t.files[0].text()), this.sheet.data);
                if (!confirm('Ganti isian studi ini dengan draf HTML lama? Perubahan disimpan setelah tombol Simpan studi diklik.')) return;
                this.sheet = new Worksheet(imported);
                this.render();
                this.changed();
            } catch (e) { this.error(e.message); }
            finally { t.value = ''; }
            return;
        }
        const target = t.id === 'part-file' ? this.sheet.part : this.sheet.data.signatures[t.closest('[data-index]').dataset.index];
        try {
            target.image = await readImage(t.files[0]);
            this.renderPart();
            this.renderSignatures();
            this.changed();
        } catch (e) { this.error(e.message); }
        t.value = '';
    }

    paste(event) {
        const t = event.target;
        if (!t.matches('[data-op=description],[data-op=target],[data-price]')) return;
        const text = event.clipboardData.getData('text');
        if (!/[\t\n]/.test(text.trimEnd())) return;
        event.preventDefault();
        const suppliers = this.sheet.data.suppliers;
        const start = t.dataset.op === 'description' ? 0 : t.dataset.op === 'target' ? 1 :
            2 + suppliers.findIndex(s => s.id === t.dataset.price);
        try {
            this.sheet.paste(text, Number(t.closest('tr').dataset.row), start);
            this.renderPart();
            this.changed();
        } catch (e) { this.error(e.message); }
    }

    click(event) {
        const b = event.target.closest('button');
        if (!b) return;
        const {data, part} = this.sheet;
        if (b.dataset.tab) {
            this.root.querySelectorAll('[data-panel]').forEach(p => p.hidden = p.dataset.panel !== b.dataset.tab);
            this.root.querySelectorAll('[data-tab]').forEach(t => t.setAttribute('aria-pressed', String(t === b)));
            return;
        }
        if ('partIndex' in b.dataset) {
            this.sheet.active = Number(b.dataset.partIndex);
            this.renderPart();
            return;
        }
        if (b.id === 'save' || b.id === 'report') { this.save(b.id === 'report'); return; }
        if (b.id === 'add-part') {
            if (data.parts.length >= 40) return this.error('Maksimal 40 kelompok part.');
            if (!el('new-rows').reportValidity()) return;
            data.parts.push(newPart(Math.max(1, Number(el('new-rows').value))));
            this.sheet.active = data.parts.length - 1;
        } else if (b.id === 'remove-part') {
            if (data.parts.length === 1 || !confirm('Hapus kelompok part dan semua operasinya?')) return;
            data.parts.splice(this.sheet.active, 1);
            this.sheet.active = Math.min(this.sheet.active, data.parts.length - 1);
        } else if (b.id === 'add-operation') {
            if (part.operations.length >= 100) return this.error('Maksimal 100 operasi per part.');
            part.operations.push(newOperation());
        } else if ('removeOp' in b.dataset) {
            if (part.operations.length === 1 || !confirm('Hapus operasi beserta harga supplier?')) return;
            part.operations.splice(Number(b.closest('tr').dataset.row), 1);
        } else if (b.id === 'add-supplier') {
            if (data.suppliers.length >= 16) return this.error('Maksimal 16 supplier.');
            this.sheet.addSupplier();
        } else if ('removeSupplier' in b.dataset) {
            if (data.suppliers.length === 1 || !confirm('Hapus supplier dan seluruh harga supplier ini?')) return;
            this.sheet.removeSupplier(data.suppliers[b.closest('[data-index]').dataset.index].id);
        } else if (b.id === 'mark-empty') {
            data.parts.forEach(p => data.suppliers.forEach(s => {
                const offer = this.sheet.offer(p, s.id);
                if (offer.status === 'quoted' && !p.operations.some(o => o.prices[s.id] != null)) {
                    offer.status = 'inactive';
                    if (p.award === s.id) p.award = null;
                }
            }));
        } else if (b.id === 'clear-photo') {
            part.image = '';
        } else if ('clearSign' in b.dataset) {
            data.signatures[b.closest('[data-index]').dataset.index].image = '';
        } else return;
        this.render();
        this.changed();
    }
}

new StudyEditor(el('editor'), JSON.parse(el('initial-document').textContent));
