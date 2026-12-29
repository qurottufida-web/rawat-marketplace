// Animasi muncul saat digulir
const seen = new IntersectionObserver(entries => entries.forEach(e => {
    if (e.isIntersecting) { e.target.classList.add('in'); seen.unobserve(e.target); }
}), { threshold: 0.08 });
document.querySelectorAll('.reveal').forEach(x => seen.observe(x));

// Angka berjalan
if (!matchMedia('(prefers-reduced-motion: reduce)').matches) {
    document.querySelectorAll('[data-count]').forEach(el => {
        const end = +el.dataset.count, start = performance.now();
        const tick = now => {
            const p = Math.min((now - start) / 900, 1);
            el.textContent = Math.round(end * p);
            if (p < 1) requestAnimationFrame(tick);
        };
        requestAnimationFrame(tick);
    });
}

// Tombol mata pada kata sandi
const eye = '<svg viewBox="0 0 24 24" width="20" height="20" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M2 12s3.6-7 10-7 10 7 10 7-3.6 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';
document.querySelectorAll('input[type=password]').forEach(input => {
    const wrap = Object.assign(document.createElement('span'), { className: 'pw' });
    const button = Object.assign(document.createElement('button'), { type: 'button', innerHTML: eye, ariaLabel: 'Tampilkan kata sandi' });
    input.replaceWith(wrap);
    wrap.append(input, button);
    button.onclick = () => {
        input.type = input.type === 'password' ? 'text' : 'password';
        button.classList.toggle('on', input.type === 'text');
    };
});

// Geser formulir <-> tutorial di halaman masuk
const slider = document.getElementById('slider');
if (slider) {
    const go = n => {
        slider.style.transform = `translateX(-${n * 50}%)`;
        document.querySelectorAll('.dots button').forEach((d, i) => d.classList.toggle('on', i === n));
        document.querySelector('.swipe').hidden = n === 1;
        [...slider.children].forEach((s, i) => s.inert = i !== n);
    };
    document.querySelectorAll('[data-slide]').forEach(b => b.addEventListener('click', () => go(+b.dataset.slide)));
    let x = null;
    slider.addEventListener('touchstart', e => x = e.touches[0].clientX, { passive: true });
    slider.addEventListener('touchend', e => {
        const d = e.changedTouches[0].clientX - x;
        if (Math.abs(d) > 70) go(d < 0 ? 1 : 0);
    });
    go(0);
}

// Tab jenis layanan di beranda
document.querySelectorAll('.typetabs button').forEach(b => b.addEventListener('click', () => {
    document.querySelectorAll('.typetabs button').forEach(x => x.classList.toggle('on', x === b));
    document.querySelectorAll('.tile').forEach(t => {
        t.hidden = !!b.dataset.type && t.dataset.type !== b.dataset.type;
        if (!t.hidden) t.classList.add('in');
    });
}));

// Latar beranda berganti; foto yang gagal dimuat dilewati
const holder = document.getElementById('slides');
if (holder && !matchMedia('(prefers-reduced-motion: reduce)').matches) {
    const items = [];
    const first = holder.querySelector('.slide');
    let at = 0;
    JSON.parse(holder.dataset.slides).forEach(data => {
        const img = new Image();
        img.onload = () => {
            const el = Object.assign(document.createElement('div'), { className: 'slide' });
            el.style.backgroundImage = `url("${data.src}")`;
            holder.append(el);
            items.push(el);
        };
        img.src = data.src;
    });
    setInterval(() => {
        if (!items.length || document.hidden) return;
        first?.classList.remove('on');
        items[at % items.length].classList.remove('on');
        items[++at % items.length].classList.add('on');
    }, 6000);
}

// Suka pada ulasan: tiap klik menambah satu
document.querySelectorAll('[data-like]').forEach(button => button.addEventListener('click', async () => {
    button.classList.remove('pop');
    void button.offsetWidth;
    button.classList.add('pop', 'liked');
    try {
        const json = await (await fetch(button.dataset.like, { method: 'POST', headers: { Accept: 'application/json' } })).json();
        if (json.success) button.querySelector('span').textContent = json.data.likes;
    } catch (e) { /* jaringan putus: angka tidak berubah */ }
}));
document.querySelectorAll('[data-scroll]').forEach(b => b.addEventListener('click', () => {
    const rail = b.parentElement.querySelector('.rvrail');
    rail.scrollBy({ left: +b.dataset.scroll * rail.clientWidth * 0.8, behavior: 'smooth' });
}));

// Rak kategori bergeser sendiri, berhenti saat disentuh
const rail = document.getElementById('rail');
if (rail) {
    let hold = false;
    const step = dir => {
        const card = rail.querySelector('.tile:not([hidden])');
        if (!card) return;
        const end = rail.scrollWidth - rail.clientWidth - 4;
        if (dir > 0 && rail.scrollLeft >= end) rail.scrollTo({ left: 0, behavior: 'smooth' });
        else rail.scrollBy({ left: dir * (card.offsetWidth + 16), behavior: 'smooth' });
    };
    document.querySelector('.arrow.prev').onclick = () => step(-1);
    document.querySelector('.arrow.next').onclick = () => step(1);
    const box = rail.parentElement;
    ['pointerenter', 'touchstart', 'focusin'].forEach(e => box.addEventListener(e, () => hold = true, { passive: true }));
    ['pointerleave', 'touchend', 'focusout'].forEach(e => box.addEventListener(e, () => hold = false, { passive: true }));
    document.querySelectorAll('.typetabs button').forEach(b => b.addEventListener('click', () => rail.scrollTo({ left: 0 })));
    if (!matchMedia('(prefers-reduced-motion: reduce)').matches) setInterval(() => !hold && !document.hidden && step(1), 2800);
}
