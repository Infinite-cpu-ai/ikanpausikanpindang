import { supabase } from './supabase';

const cards = [...document.querySelectorAll('[data-live-card]')];

if (cards.length > 0) {
    const state = {};
    const statusText = document.querySelector('[data-live-status-text]');
    const statusDot = document.querySelector('[data-live-dot]');
    let pollTimer = null;

    const setStatus = (live) => {
        if (statusText) {
            statusText.textContent = live ? 'Realtime tersambung: daftar ini diperbarui otomatis' : 'Realtime terputus, memperbarui tiap 5 detik';
        }

        statusDot?.classList.toggle('bg-sun', live);
        statusDot?.classList.toggle('bg-white/40', !live);
        statusDot?.classList.toggle('animate-pulse', live);
    };

    const ensure = (key) => (state[key] ??= { quota: 100, count: 0, attendees: new Map() });

    const chip = (attendee) => {
        const item = document.createElement('li');
        item.dataset.attendeeId = String(attendee.id);
        item.className = attendee.checked_in
            ? 'inline-flex items-center gap-1.5 rounded-full bg-sun px-3 py-1 text-xs font-bold text-deep'
            : 'inline-flex items-center rounded-full bg-white/10 px-3 py-1 text-xs font-semibold text-white';
        item.textContent = attendee.name;

        if (attendee.checked_in) {
            const mark = document.createElement('span');
            mark.className = 'sr-only';
            mark.textContent = ' (sudah hadir)';
            item.append(mark);
            item.insertAdjacentText('beforeend', ' ✓');
        }

        return item;
    };

    const render = (key) => {
        const card = document.querySelector(`[data-live-card="${key}"]`);
        const data = state[key];

        if (!card || !data) {
            return;
        }

        const remaining = Math.max(0, data.quota - data.count);
        const percent = data.quota > 0 ? Math.min(100, Math.round((data.count / data.quota) * 100)) : 0;
        const list = card.querySelector('[data-live-attendees]');

        card.querySelector('[data-live-count]').textContent = String(data.count);
        card.querySelector('[data-live-quota]').textContent = String(data.quota);
        card.querySelector('[data-live-remaining]').textContent = remaining === 0 ? 'Penuh' : `Sisa ${remaining}`;
        card.querySelector('[data-live-bar]').style.width = `${percent}%`;

        const meter = card.querySelector('[data-live-meter]');
        meter.setAttribute('aria-valuenow', String(data.count));
        meter.setAttribute('aria-valuemax', String(data.quota));

        card.querySelector('[data-live-empty]').classList.toggle('hidden', data.attendees.size > 0);
        list.replaceChildren(...[...data.attendees.values()].map(chip));
    };

    const load = () =>
        fetch('/api/attendees', { headers: { Accept: 'application/json' } })
            .then((response) => response.json())
            .then((snapshot) => {
                Object.entries(snapshot).forEach(([key, slot]) => {
                    state[key] = {
                        quota: slot.quota,
                        count: slot.count,
                        attendees: new Map(slot.attendees.map((attendee) => [attendee.id, attendee])),
                    };
                    render(key);
                });
            })
            .catch(() => {});

    const startPolling = () => {
        if (pollTimer === null) {
            pollTimer = setInterval(load, 5000);
        }
    };

    const stopPolling = () => {
        clearInterval(pollTimer);
        pollTimer = null;
    };

    const fromRow = (row) => ({ id: row.id, name: row.display_name, checked_in: row.checked_in_at !== null && row.checked_in_at !== undefined });

    const removeById = (id) => {
        Object.entries(state).forEach(([key, data]) => {
            if (data.attendees.delete(id)) {
                render(key);
            }
        });
    };

    load();

    if (!supabase) {
        setStatus(false);
        startPolling();
    } else {
        supabase
            .channel('live_attendees')
            .on('postgres_changes', { event: '*', schema: 'public', table: 'schedule_attendees' }, (payload) => {
                console.log('Realtime attendee:', payload.eventType, payload);

                if (payload.eventType === 'DELETE') {
                    removeById(payload.old?.id);

                    return;
                }

                const row = payload.new;

                if (row?.schedule_key) {
                    ensure(row.schedule_key).attendees.set(row.id, fromRow(row));
                    render(row.schedule_key);
                }
            })
            .on('postgres_changes', { event: '*', schema: 'public', table: 'schedule_slots' }, (payload) => {
                console.log('Realtime slot:', payload.eventType, payload);

                const row = payload.new;

                if (row?.schedule_key) {
                    const data = ensure(row.schedule_key);
                    data.quota = row.quota;
                    data.count = row.registered_count;
                    render(row.schedule_key);
                }
            })
            .subscribe((status) => {
                console.log('Realtime status:', status);

                if (status === 'SUBSCRIBED') {
                    setStatus(true);
                    stopPolling();
                    load();
                } else if (['CHANNEL_ERROR', 'TIMED_OUT', 'CLOSED'].includes(status)) {
                    setStatus(false);
                    startPolling();
                }
            });
    }
}
