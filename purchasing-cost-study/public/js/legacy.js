import {parseAmount} from './worksheet.js';

function legacyDate(value) {
    if (!value) return null;
    if (/^\d{4}-\d{2}-\d{2}$/.test(value)) return value;
    const months = ['januari', 'februari', 'maret', 'april', 'mei', 'juni', 'juli', 'agustus', 'september', 'oktober', 'november', 'desember'];
    const match = String(value).trim().toLowerCase().match(/^(\d{1,2})\s+([a-z]+)\s+(\d{4})$/);
    if (!match || !months.includes(match[2])) return null;
    return [match[3], String(months.indexOf(match[2]) + 1).padStart(2, '0'), match[1].padStart(2, '0')].join('-');
}

/** Import the original HTML's sl_quot_v1 format without running code from the file. */
export function importLegacy(source, current) {
    if (!Array.isArray(source?.q) || !source.q.length || !Array.isArray(source.grp) || !source.grp.length) {
        throw new Error('Format JSON tidak cocok dengan draf HTML lama (sl_quot_v1).');
    }
    const suppliers = source.q.map((s, i) => {
        const date = legacyDate(s.date);
        const note = [s.note, !date ? s.date : null].filter(Boolean).join(' · ');
        return {id: 'legacy-' + (i + 1), name: s.n || 'Supplier ' + (i + 1), heading: s.title || 'Final Quotation',
            date, note, decimals: 2};
    });
    const parts = source.grp.map(g => {
        if (!Array.isArray(g.lines) || !g.lines.length) throw new Error('Kelompok part harus memiliki minimal satu operasi.');
        const offers = {};
        source.q.forEach((s, i) => {
            offers[suppliers[i].id] = {status: g.off?.[s.id] ? 'inactive' : 'quoted', note: '', before: '', after: ''};
        });
        const selected = suppliers[source.q.findIndex(s => s.id === g.award)];
        const operations = g.lines.map(line => {
            const parsed = parseAmount(String(line.t ?? ''));
            const hasLabel = typeof parsed === 'string';
            const prices = {};
            source.q.forEach((s, i) => {
                const amount = parseAmount(String(line.q?.[s.id] ?? ''));
                if (amount != null) prices[suppliers[i].id] = amount;
            });
            return {description: String(line.ds ?? ''), target: hasLabel ? null : parsed, target_note: hasLabel ? parsed : '',
                kind: hasLabel ? 'common' : /additional process/i.test(line.ds) ? 'additional' : 'standard', prices};
        });
        return {name: g.nm || '', numbers: g.pn || '', image: g.img || '', offers, operations,
            award: selected && offers[selected.id].status === 'quoted' ? selected.id : null,
            award_count: Math.max(1, String(g.pn ?? '').split('\n').filter(s => s.trim()).length)};
    });
    return {...current, title: source.title || current.title, company: source.co || current.company, parts, suppliers,
        budget_label: source.budget || current.budget_label, paper: source.paper === 'A4' ? 'A4' : 'A3',
        notes: Array.isArray(source.notes) ? source.notes.map(String) : [],
        signatures: current.signatures.map((sig, i) => ({role: sig.role, name: source.sig?.[i]?.n || '',
            position: source.sig?.[i]?.j || '', image: source.sig?.[i]?.img || ''}))};
}
