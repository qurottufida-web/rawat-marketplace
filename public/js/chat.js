const chat = document.getElementById('chat');
const form = document.getElementById('send');
let last = 0, busy = false;

function add(list) {
    list.forEach(m => {
        if (m.id <= last) return;
        last = m.id;
        const bubble = Object.assign(document.createElement('div'), { className: 'bubble' + (m.mine ? ' mine' : '') });
        bubble.append(Object.assign(document.createElement('p'), { textContent: m.body }),
            Object.assign(document.createElement('small'), { textContent: m.time }));
        chat.querySelector('.empty')?.remove();
        chat.append(bubble);
        chat.scrollTop = chat.scrollHeight;
    });
}

async function poll() {
    if (busy || document.hidden) return;
    busy = true;
    try {
        const json = await (await fetch(chat.dataset.url + '?after=' + last, { headers: { Accept: 'application/json' } })).json();
        if (json.success) add(json.data);
    } catch (e) { /* dicoba lagi pada putaran berikutnya */ }
    busy = false;
}

chat.innerHTML = '<p class="empty">Belum ada pesan. Mulai dengan menyapa.</p>';
add(JSON.parse(chat.dataset.messages));
setInterval(poll, 6000);

form.addEventListener('submit', async e => {
    e.preventDefault();
    const res = await fetch(form.action, { method: 'POST', body: new FormData(form), headers: { Accept: 'application/json' } });
    if (!res.ok) return alert('Pesan gagal dikirim.');
    form.reset();
    poll();
});
