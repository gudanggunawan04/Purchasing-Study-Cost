const sheet = document.getElementById('sheet');
const viewport = document.getElementById('viewport');
const isA3 = sheet.dataset.paper === 'A3';
const naturalWidth = 590 + Number(sheet.dataset.suppliers) * 270;
sheet.style.setProperty('--sheet-width', naturalWidth + 'px');
let fullSize = false;

function fit() {
    const contentWidth = Math.max(naturalWidth, sheet.scrollWidth + 2);
    const contentHeight = sheet.offsetHeight;
    const pxPerMillimetre = 96 / 25.4;
    const printWidth = ((isA3 ? 420 : 297) - 12) * pxPerMillimetre;
    const printHeight = ((isA3 ? 297 : 210) - 12) * pxPerMillimetre;
    sheet.style.setProperty('--print-scale', Math.min(printWidth / contentWidth, printHeight / contentHeight) * .992);
    sheet.style.zoom = fullSize ? 1 : Math.min(1, viewport.clientWidth / contentWidth);
}

document.getElementById('zoom').addEventListener('click', event => {
    fullSize = !fullSize;
    event.target.textContent = fullSize ? 'Sesuaikan ke layar' : 'Lihat ukuran penuh';
    fit();
});
document.getElementById('print').addEventListener('click', () => { fit(); window.print(); });
window.addEventListener('load', fit);
window.addEventListener('resize', fit);
window.addEventListener('beforeprint', fit);
fit();
