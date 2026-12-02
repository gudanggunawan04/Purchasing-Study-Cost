const integer = new Intl.NumberFormat('id-ID');
export const currency = value => value == null ? '—' : (value < 0 ? '−Rp ' : 'Rp ') + integer.format(Math.abs(value));
export const percent = value => value == null ? '—' : new Intl.NumberFormat('id-ID', { maximumFractionDigits: 0 }).format(value) + '%';

export function parseAmount(input) {
    const raw = input.trim().replace(/^Rp\.?\s*/i, '');
    if (raw === '') return input.trim() ? input : null;
    if (/^\d+$/.test(raw) || /^\d{1,3}([.,])\d{3}(?:\1\d{3})*$/.test(raw)) {
        const number = Number(raw.replace(/[.,]/g, ''));
        if (Number.isSafeInteger(number) && number <= 999999999999) return number;
    }
    return input; // Keep the original entry visible for correction.
}

export const amountText = value => typeof value === 'number' ? integer.format(value) : (value ?? '');

export function newOperation() {
    return {description: '', kind: 'standard', target: null, target_note: '', prices: {}};
}

export function newPart(count = 1) {
    return {numbers: '', name: '', image: '', award: null, award_count: 1, offers: {},
        operations: Array.from({length: count}, newOperation)};
}

export class Worksheet {
    constructor(document) {
        this.data = document;
        this.active = 0;
        // An empty PHP associative array may arrive as [] in JSON.
        this.data.parts.forEach(part => {
            part.offers = {...part.offers};
            part.operations.forEach(op => { op.prices = {...op.prices}; });
        });
    }

    get part() { return this.data.parts[this.active]; }

    offer(part, id) {
        return part.offers[id] ??= {status: 'quoted', note: '', before: '', after: ''};
    }

    addSupplier() {
        const id = 's-' + crypto.getRandomValues(new Uint32Array(2)).join('-');
        this.data.suppliers.push({id, name: 'Supplier baru', heading: 'Final Quotation', date: null, note: '', decimals: 1});
    }

    removeSupplier(id) {
        this.data.suppliers = this.data.suppliers.filter(s => s.id !== id);
        this.data.parts.forEach(part => {
            if (part.award === id) part.award = null;
            delete part.offers[id];
            part.operations.forEach(op => delete op.prices[id]);
        });
    }

    paste(text, startRow, startColumn) {
        const rows = text.replace(/\r/g, '').replace(/\n+$/, '').split('\n').map(row => row.split('\t'));
        if (rows.length + startRow > 100) throw new Error('Maksimal 100 operasi per part.');
        const suppliers = this.data.suppliers;
        // Printed Excel matrices may include a gap and a percentage after each price.
        const prefix = Math.max(0, 2 - startColumn);
        const firstSupplier = Math.max(0, startColumn - 2);
        const expanded = rows.some(row => row.some((cell, index) =>
            index >= prefix && (index - prefix) % 3 === 2 && /%\s*$/.test(cell)));
        rows.forEach((cells, offset) => {
            const op = this.part.operations[startRow + offset] ??= newOperation();
            cells.forEach((cell, index) => {
                const col = startColumn + index;
                if (col === 0) { op.description = cell.trim(); return; }
                if (col === 1) { op.target = parseAmount(cell); return; }
                const offset = index - prefix;
                if (expanded && offset % 3 !== 0) return;
                const supplier = suppliers[firstSupplier + (expanded ? offset / 3 : offset)];
                if (supplier && this.offer(this.part, supplier.id).status === 'quoted') {
                    op.prices[supplier.id] = parseAmount(cell);
                }
            });
        });
    }
}

export async function readImage(file) {
    if (!['image/png', 'image/jpeg', 'image/webp'].includes(file.type)) throw new Error('Pilih gambar JPG, PNG, atau WebP.');
    const url = URL.createObjectURL(file);
    try {
        const img = new Image();
        img.src = url;
        await img.decode();
        const factor = Math.min(1, 480 / Math.max(img.width, img.height));
        const canvas = document.createElement('canvas');
        canvas.width = Math.max(1, Math.round(img.width * factor));
        canvas.height = Math.max(1, Math.round(img.height * factor));
        const context = canvas.getContext('2d');
        context.fillStyle = '#fff';
        context.fillRect(0, 0, canvas.width, canvas.height);
        context.drawImage(img, 0, 0, canvas.width, canvas.height);
        return canvas.toDataURL('image/jpeg', .83);
    } finally {
        URL.revokeObjectURL(url);
    }
}
