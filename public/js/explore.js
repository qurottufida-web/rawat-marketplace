// C5: halaman ini adalah klien dari GET /api/businesses (lihat docs/API.md).
const box = document.getElementById('map');
const home = [-7.5666, 110.8167];
const map = window.L ? L.map(box, { minZoom: 12, maxBounds: [[-7.64, 110.72], [-7.49, 110.92]] }).setView(home, 13) : null;
let layer, me = null;
let current = JSON.parse(box.dataset.items);
const el = (tag, text, cls) => Object.assign(document.createElement(tag), { textContent: text ?? '', className: cls ?? '' });
const rupiah = n => 'Rp' + n.toLocaleString('id-ID');
const pin = (cls, label) => L.divIcon({ className: '', html: `<i class="${cls}"><b>${label}</b></i>`, iconSize: [34, 34], iconAnchor: [17, 34], popupAnchor: [0, -32] });

if (map) {
    const street = L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap', maxZoom: 21, maxNativeZoom: 19 }).addTo(map);
    const satellite = L.tileLayer('https://server.arcgisonline.com/ArcGIS/rest/services/World_Imagery/MapServer/tile/{z}/{y}/{x}', { attribution: 'Tiles © Esri', maxZoom: 21, maxNativeZoom: 18 });
    L.control.layers({ 'Peta': street, 'Satelit': satellite }, null, { position: 'bottomleft' }).addTo(map);
    // Patokan nyata kota sebagai penunjuk arah
    [['Keraton Surakarta', -7.5777, 110.8278], ['Stasiun Solo Balapan', -7.5567, 110.8214], ['Pasar Gede', -7.5692, 110.8314],
        ['Stadion Manahan', -7.5556, 110.8064], ['Kampus UNS', -7.5596, 110.8567], ['Stasiun Purwosari', -7.5616, 110.7966]]
        .forEach(([n, a, b]) => L.circleMarker([a, b], { radius: 5, color: '#b08a4a', fillOpacity: .9 }).bindTooltip(n).addTo(map));
    layer = L.layerGroup().addTo(map);
}

const distance = i => me ? map.distance(me, [i.latitude, i.longitude]) / 1000 : null;

function markers(items) {
    if (!map) return;
    layer.clearLayers();
    items.forEach(i => {
        const pop = el('div', '', 'pop');
        const link = el('a', 'Lihat detail →');
        link.href = i.url;
        if (i.photo) pop.append(Object.assign(el('img'), { src: i.photo, alt: '' }));
        const g = el('a', 'Buka di Google Maps ↗');
        Object.assign(g, { href: `https://www.google.com/maps/search/?api=1&query=${i.latitude},${i.longitude}`, target: '_blank', rel: 'noopener' });
        pop.append(el('b', i.name), el('div', i.category + ' · ' + i.address), link, el('br'), g);
        L.marker([i.latitude, i.longitude], { icon: pin('pin', i.category[0]), title: i.name }).bindPopup(pop).addTo(layer);
    });
    if (items.length && !me) map.fitBounds(items.map(i => [i.latitude, i.longitude]), { padding: [40, 40], maxZoom: 15 });
}

// textContent dipakai agar nama usaha tidak bisa menyuntikkan HTML.
function card(i) {
    const a = el('a', '', 'card biz reveal in');
    a.href = i.url;
    const fig = el('figure');
    fig.dataset.initial = i.category[0];
    if (i.photo) fig.append(Object.assign(el('img'), { src: i.photo, alt: '', onerror() { this.remove(); } }));
    fig.append(el('em', i.category));
    const body = el('div'), meta = el('p', '', 'meta'), d = distance(i);
    meta.append(el('span', i.rating ? '★ ' + i.rating + ' (' + i.reviews_count + ')' : 'Baru'), el('span', i.price_from ? 'mulai ' + rupiah(i.price_from) : ''));
    body.append(el('h3', i.name), el('small', (i.district ? i.district + ', ' : '') + i.city + (d ? ' · ' + d.toFixed(1) + ' km' : '')), meta);
    if (!i.is_demo) body.append(el('span', 'Terverifikasi', 'badge'));
    a.append(fig, body);
    return a;
}

function render(items) {
    if (me) items = [...items].sort((a, b) => distance(a) - distance(b));
    current = items;
    document.getElementById('results').replaceChildren(...(items.length ? items.map(card) : [el('p', 'Belum ada penyedia yang cocok.')]));
    document.getElementById('count').textContent = items.length + ' penyedia';
    markers(items);
}

const form = document.getElementById('filter');
async function search() {
    const params = new URLSearchParams([...new FormData(form)].filter(([, v]) => v));
    try {
        const res = await fetch(box.dataset.api + '?' + params, { headers: { Accept: 'application/json' } });
        const json = await res.json();
        if (!json.success) throw new Error(json.message);
        history.replaceState(null, '', '?' + params);
        render(json.data);
    } catch (err) {
        form.submit(); // cadangan: halaman server
    }
}
form.addEventListener('submit', e => { e.preventDefault(); search(); });
form.querySelectorAll('select').forEach(s => s.addEventListener('change', search));

document.querySelectorAll('.tabs button').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('.tabs button').forEach(x => x.classList.toggle('on', x === b));
    document.getElementById('split').classList.toggle('show-map', b.dataset.tab === 'map');
    map?.invalidateSize();
    markers(current);
}));
document.getElementById('reset').onclick = () => { map?.closePopup(); map?.setView(home, 13); };
document.getElementById('locate').onclick = () => navigator.geolocation?.getCurrentPosition(p => {
    me = L.latLng(p.coords.latitude, p.coords.longitude);
    L.circleMarker(me, { radius: 9, color: '#fff', fillColor: '#1d6fd8', fillOpacity: 1 }).bindTooltip('Lokasimu').addTo(map);
    render(current);
    map.setView(me, 14);
}, () => alert('Lokasi tidak bisa dibaca. Izinkan akses lokasi di browser.'));
markers(current);
