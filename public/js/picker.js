const { latitude, longitude } = document.querySelector('form[enctype]').elements;
if (window.L) {
    const pos = [latitude.value, longitude.value];
    const map = L.map('picker').setView(pos, 14);
    L.tileLayer('https://tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
    const pin = L.circleMarker(pos, { radius: 11, color: '#c9a86a', fillColor: '#5a1a2b', fillOpacity: 1 }).addTo(map);
    const set = p => {
        pin.setLatLng(p);
        latitude.value = p.lat.toFixed(7);
        longitude.value = p.lng.toFixed(7);
    };
    map.on('click', e => set(e.latlng));
    // Geocoding OpenStreetMap (Nominatim), hanya saat tombol ditekan.
    document.getElementById('geocode').onclick = async () => {
        const q = latitude.form.elements.address.value.trim();
        if (!q) return alert('Isi alamat dulu.');
        const url = 'https://nominatim.openstreetmap.org/search?format=json&limit=1&q=' + encodeURIComponent(q + ', Surakarta');
        try {
            const [hit] = await (await fetch(url)).json();
            if (!hit) return alert('Alamat tidak ditemukan. Klik langsung di peta.');
            const p = L.latLng(+hit.lat, +hit.lon);
            set(p);
            map.setView(p, 17);
        } catch (e) {
            alert('Pencarian alamat gagal. Klik langsung di peta.');
        }
    };
}

// Koordinat dari Google Maps ("-7.55, 110.82") bisa ditempel langsung di kolom latitude
document.querySelector('input[name=latitude]')?.addEventListener('change', e => {
    const m = e.target.value.match(/^\s*(-?\d+\.\d+)\s*,\s*(-?\d+\.\d+)\s*$/);
    if (!m) return;
    e.target.value = m[1];
    e.target.form.elements.longitude.value = m[2];
});
