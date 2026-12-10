'use strict';

class RequestBuilder {
    constructor(form) {
        this.parts = form.querySelector('[data-parts]');
        form.addEventListener('click', event => this.edit(event));
        this.renumber();
    }

    edit(event) {
        const button = event.target.closest('button[type="button"]');
        if (!button) return;
        const part = button.closest('[data-part]');
        const row = button.closest('[data-operation]');
        if (button.hasAttribute('data-add-part')) {
            this.parts.append(document.querySelector('#part-template').content.cloneNode(true));
        } else if (button.hasAttribute('data-add-op')) {
            part.querySelector('[data-operations]').append(document.querySelector('#operation-template').content.cloneNode(true));
        } else if (button.hasAttribute('data-remove-part')) {
            if (!window.confirm('Hapus part beserta semua operasinya?')) return;
            part.remove();
        } else if (button.hasAttribute('data-remove-op')) {
            if (!window.confirm('Hapus operasi ini?')) return;
            row.remove();
        }
        this.renumber();
    }

    renumber() {
        const parts = this.parts.querySelectorAll('[data-part]');
        parts.forEach((part, index) => {
            part.querySelector('[data-part-number]').textContent = index + 1;
            part.querySelector('[data-remove-part]').disabled = parts.length === 1;
            const prefix = 'parts[' + index + ']';
            part.querySelectorAll(':scope > .fields [data-key]').forEach(input => {
                input.name = prefix + '[' + input.dataset.key + ']';
            });
            const rows = part.querySelectorAll('[data-operation]');
            rows.forEach((row, line) => {
                row.querySelector('[data-sequence]').textContent = line + 1;
                row.querySelector('[data-remove-op]').disabled = rows.length === 1;
                row.querySelectorAll('[data-key]').forEach(input => {
                    input.name = prefix + '[operations][' + line + '][' + input.dataset.key + ']';
                });
            });
        });
    }
}

class OfferSheet {
    constructor(form) {
        this.form = form;
        this.rows = form.querySelectorAll('[data-offer-line]');
        this.rate = this.cents(form.dataset.rate);
        form.addEventListener('input', () => this.refresh());
        form.addEventListener('submit', event => {
            if (event.submitter?.value === 'submit' && !window.confirm('Kirim penawaran final ke Purchasing? Setelah dikirim, harga akan dikunci.')) {
                event.preventDefault();
            }
        });
        this.refresh();
    }

    cents(value) {
        if (!/^\d+(\.\d{0,2})?$/.test(value)) return null;
        const [whole, fraction = ''] = value.split('.');
        return BigInt(whole) * 100n + BigInt(fraction.padEnd(2, '0'));
    }

    display(cents) {
        const whole = (cents / 100n).toLocaleString('id-ID');
        return whole + ',' + (cents % 100n).toString().padStart(2, '0');
    }

    refresh() {
        let cny = 0n;
        const quantities = {dies: 0, jig: 0, cf: 0};
        this.rows.forEach(row => {
            const price = this.cents(row.querySelector('[data-key="price"]').value);
            row.querySelector('[data-idr]').textContent = price === null ? '—' : this.display((price * this.rate + 50n) / 100n);
            cny += price ?? 0n;
            Object.keys(quantities).forEach(key => {
                quantities[key] += Number(row.querySelector('[data-key="' + key + '"]').value) || 0;
            });
        });
        const totals = {...quantities, cny: this.display(cny), idr: this.display((cny * this.rate + 50n) / 100n)};
        Object.entries(totals).forEach(([key, value]) => {
            this.form.querySelector('[data-total="' + key + '"]').textContent = value;
        });
    }
}

document.querySelectorAll('[data-builder]').forEach(form => new RequestBuilder(form));
document.querySelectorAll('[data-sheet]').forEach(form => {
    if (form.querySelector('[data-key="price"]')) new OfferSheet(form);
});
document.querySelector('[data-print]')?.addEventListener('click', () => window.print());
document.querySelector('[data-copy]')?.addEventListener('click', async event => {
    const button = event.currentTarget;
    const input = button.previousElementSibling;
    input.select();
    try {
        await navigator.clipboard.writeText(input.value);
        button.textContent = 'Tersalin';
    } catch {
        button.textContent = 'Tekan Ctrl+C untuk menyalin';
    }
});
