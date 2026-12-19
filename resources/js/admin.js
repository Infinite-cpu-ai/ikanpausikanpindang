import { supabase } from './supabase';

const page = document.querySelector('[data-admin-live]');

if (page) {
    const slotsBox = page.querySelector('[data-admin-slots]');
    const rowsBox = page.querySelector('[data-admin-rows]');
    const total = page.querySelector('[data-admin-total]');
    const statusText = page.querySelector('[data-admin-status]');
    const statusDot = page.querySelector('[data-admin-dot]');
    let pollTimer = null;
    let debounce = null;

    const setStatus = (live) => {
        statusText.textContent = live ? 'Realtime tersambung: data ini diperbarui otomatis' : 'Realtime terputus, memperbarui tiap 5 detik';
        statusDot.classList.toggle('bg-sun', live);
        statusDot.classList.toggle('animate-pulse', live);
        statusDot.classList.toggle('bg-white/40', !live);
    };

    const el = (tag, className, text) => {
        const node = document.createElement(tag);
        node.className = className;
        node.textContent = text;

        return node;
    };

    const slotCard = (slot) => {
        const card = el('div', 'rounded-2xl border border-white/15 bg-white/5 p-4', '');
        const count = el('span', 'font-mono font-bold tabular-nums text-white', String(slot.count));
        const line = el('p', 'mt-2 text-sm text-white/70', '');

        line.append(count, ` / ${slot.quota} terisi · sisa ${slot.remaining}`);
        card.append(el('p', 'text-sm font-bold text-mist', `${slot.day} · ${slot.time}`), el('p', 'mt-1 font-semibold', slot.title), line);

        return card;
    };

    const registrationRow = (registration) => {
        const row = document.createElement('tr');
        const cells = [
            [registration.code, 'p-3 font-mono'],
            [registration.name, 'p-3'],
            [registration.email, 'p-3'],
            [registration.phone, 'p-3'],
            [String(registration.schedules), 'p-3'],
            [registration.checked_in ?? '-', 'p-3'],
        ];

        row.append(...cells.map(([text, className]) => el('td', className, text)));

        return row;
    };

    const render = (summary) => {
        slotsBox.replaceChildren(...summary.slots.map(slotCard));
        total.textContent = String(summary.registrations.length);

        if (summary.registrations.length === 0) {
            const row = document.createElement('tr');
            const cell = el('td', 'p-6 text-center text-white/60', 'Belum ada pendaftar.');
            cell.colSpan = 6;
            row.append(cell);
            rowsBox.replaceChildren(row);
        } else {
            rowsBox.replaceChildren(...summary.registrations.map(registrationRow));
        }
    };

    const load = () =>
        fetch(page.dataset.summaryUrl, { headers: { Accept: 'application/json' }, credentials: 'same-origin' })
            .then((response) => (response.ok ? response.json() : Promise.reject(response)))
            .then(render)
            .catch(() => {});

    const loadSoon = () => {
        clearTimeout(debounce);
        debounce = setTimeout(load, 150);
    };

    if (!supabase) {
        setStatus(false);
        pollTimer = setInterval(load, 5000);
    } else {
        supabase
            .channel('admin_live')
            .on('postgres_changes', { event: '*', schema: 'public', table: 'schedule_activities' }, (payload) => {
                console.log('Realtime admin activity:', payload.eventType, payload);
                loadSoon();
            })
            .on('postgres_changes', { event: '*', schema: 'public', table: 'schedule_slots' }, (payload) => {
                console.log('Realtime admin slot:', payload.eventType, payload);
                loadSoon();
            })
            .subscribe((status) => {
                console.log('Realtime status:', status);

                if (status === 'SUBSCRIBED') {
                    setStatus(true);
                    clearInterval(pollTimer);
                    pollTimer = null;
                    load();
                } else if (['CHANNEL_ERROR', 'TIMED_OUT', 'CLOSED'].includes(status)) {
                    setStatus(false);
                    pollTimer ??= setInterval(load, 5000);
                }
            });
    }
}
