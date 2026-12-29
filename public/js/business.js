// Ganti peta jalan / satelit Google
const gmap = document.getElementById('gmap');
document.getElementById('sat')?.addEventListener('click', e => {
    const sat = e.target.dataset.on !== '1';
    e.target.dataset.on = sat ? '1' : '';
    e.target.textContent = sat ? 'Tampilan peta' : 'Tampilan satelit';
    gmap.src = gmap.dataset.base + (sat ? '&t=k' : '');
});

const form = document.getElementById('book');
if (form) {
    const type = form.dataset.type;
    const f = form.elements;
    const box = document.getElementById('slots');
    const ask = async params => {
        const json = await (await fetch(form.dataset.api + '?' + new URLSearchParams(params), { headers: { Accept: 'application/json' } })).json();
        if (!json.success) throw new Error(json.message);
        return json.data;
    };

    // Perkiraan harga hanya tampilan; angka resmi dihitung server.
    const total = () => {
        let n = +f.service_id.selectedOptions[0].dataset.price;
        if (type === 'session') n *= +f.hours.value;
        if (type === 'rental') {
            const days = (new Date(f.end_date.value) - new Date(f.start_date.value)) / 864e5 + 1;
            n = days > 0 ? n * days * +f.quantity.value : NaN;
        }
        document.getElementById('total').textContent = n ? 'Rp' + n.toLocaleString('id-ID') : '–';
    };

    const load = async () => {
        total();
        if (type === 'rental') {
            const note = document.getElementById('stock');
            if (!f.start_date.value) return;
            f.end_date.min = f.start_date.value;
            if (f.end_date.value < f.start_date.value) f.end_date.value = f.start_date.value;
            total();
            try {
                const data = await ask({ service_id: f.service_id.value, start_date: f.start_date.value, end_date: f.end_date.value });
                note.textContent = 'Tersedia ' + data.available_units + ' unit pada tanggal itu.';
            } catch (e) {
                note.textContent = e.message;
            }
            return;
        }
        f.time.value = '';
        if (!f.date.value) return;
        box.textContent = 'Memuat jam…';
        try {
            const data = await ask({ service_id: f.service_id.value, date: f.date.value, hours: type === 'session' ? f.hours.value : 1 });
            box.textContent = data.length ? '' : 'Tidak ada jam tersedia pada hari ini.';
            data.forEach(slot => {
                const b = Object.assign(document.createElement('button'), { type: 'button', textContent: slot.time, disabled: !slot.available });
                b.onclick = () => {
                    box.querySelectorAll('button').forEach(x => x.classList.toggle('on', x === b));
                    f.time.value = slot.time;
                };
                box.append(b);
            });
        } catch (e) {
            box.textContent = 'Gagal memuat jam. Coba lagi.';
        }
    };
    form.addEventListener('change', e => {
        if (['service_id', 'date', 'hours', 'start_date', 'end_date'].includes(e.target.name)) load();
        else total();
    });
    form.addEventListener('submit', e => {
        if (type !== 'rental' && !f.time.value) {
            e.preventDefault();
            alert('Pilih jam terlebih dahulu.');
        }
    });
    load();
}
