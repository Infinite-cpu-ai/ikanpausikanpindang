import { supabase } from './supabase';

const cards = document.querySelectorAll('[data-slot-card]');

if (cards.length > 0) {
    const tones = {
        full: 'bg-red-400/20 text-red-200',
        low: 'bg-[#f7c95c]/20 text-[#f7c95c]',
        ok: 'bg-[#63d8f2]/15 text-[#a6f0ff]',
    };
    const badgeBase = 'mt-2 inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold';
    const notice = document.createElement('p');
    notice.className = 'mt-3 hidden text-sm text-[#f7c95c]';
    notice.setAttribute('role', 'status');
    cards[0].parentElement?.after(notice);

    const apply = (key, remaining) => {
        const card = document.querySelector(`[data-slot-card="${key}"]`);
        const badge = document.querySelector(`[data-slot-remaining="${key}"]`);
        const input = card?.querySelector('[data-slot-input]');

        if (!card || !badge || !(input instanceof HTMLInputElement)) {
            return;
        }

        const tone = remaining === 0 ? 'full' : remaining <= 5 ? 'low' : 'ok';
        badge.className = `${badgeBase} ${tones[tone]}`;
        badge.textContent = remaining === 0 ? 'Penuh' : `Sisa ${remaining} slot`;

        if (remaining === 0 && input.checked) {
            input.checked = false;
            notice.textContent = 'Slot untuk salah satu kegiatan yang kamu pilih baru saja penuh, jadi pilihannya dilepas.';
            notice.classList.remove('hidden');
        }

        input.disabled = remaining === 0;
    };

    const applyAll = (slots) => {
        Object.entries(slots).forEach(([key, slot]) => apply(key, slot.remaining));
    };

    let eventSource = null;

    // Cadangan: /events (Server-Sent Events), dipakai kalau websocket Supabase gagal.
    const startEventSource = () => {
        if (eventSource) {
            return;
        }

        eventSource = new EventSource('/events');
        eventSource.onopen = () => console.log('Connected to SSE');
        eventSource.onerror = (e) => console.error('SSE Error:', e);
        eventSource.onmessage = (event) => {
            try {
                applyAll(JSON.parse(event.data));
            } catch (e) {
                console.log('Realtime (raw):', event.data);
            }
        };
    };

    const stopEventSource = () => {
        eventSource?.close();
        eventSource = null;
    };

    const syncOnce = () =>
        fetch('/api/slots', { headers: { Accept: 'application/json' } })
            .then((response) => response.json())
            .then(applyAll)
            .catch(() => {});

    if (!supabase) {
        startEventSource();
    } else {
        // Utama: Supabase Realtime postgres_changes pada tabel schedule_slots.
        supabase
            .channel('schedule_slots')
            .on('postgres_changes', { event: '*', schema: 'public', table: 'schedule_slots' }, (payload) => {
                console.log('Realtime change:', payload);
                const row = payload.new;

                if (row?.schedule_key) {
                    apply(row.schedule_key, Math.max(0, row.quota - row.registered_count));
                }
            })
            .subscribe((status) => {
                console.log('Realtime status:', status);

                if (status === 'SUBSCRIBED') {
                    stopEventSource();
                    syncOnce();
                } else if (['CHANNEL_ERROR', 'TIMED_OUT', 'CLOSED'].includes(status)) {
                    startEventSource();
                }
            });
    }
}
