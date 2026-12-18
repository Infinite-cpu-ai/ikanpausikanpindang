import { supabase } from './supabase';

const page = document.querySelector('[data-realtime-page]');

if (page) {
    const titles = JSON.parse(page.dataset.titles ?? '{}');
    const feed = page.querySelector('[data-rt-feed]');
    const empty = page.querySelector('[data-rt-empty]');
    const statusText = page.querySelector('[data-rt-status]');
    const statusDot = page.querySelector('[data-rt-dot]');
    const conn = page.querySelector('[data-rt-conn]');
    const counter = page.querySelector('[data-rt-count]');
    const raw = page.querySelector('[data-rt-raw]');
    const maxRows = 30;
    const seen = new Set();
    let received = 0;
    let pollTimer = null;

    const actions = {
        registered: { verb: 'mendaftar di', mark: '+', tone: 'bg-sun text-deep' },
        cancelled: { verb: 'membatalkan', mark: '−', tone: 'bg-white/15 text-white' },
        checked_in: { verb: 'check-in di', mark: '✓', tone: 'bg-mist text-deep' },
    };

    const wib = (date) =>
        new Intl.DateTimeFormat('id-ID', { timeZone: 'Asia/Jakarta', hour: '2-digit', minute: '2-digit', second: '2-digit', hourCycle: 'h23' })
            .format(date)
            .replaceAll('.', ':');

    const setConnection = (state) => {
        const live = state === 'SUBSCRIBED';
        conn.textContent = state;
        statusText.textContent = live ? 'Tersambung. Halaman ini diperbarui otomatis.' : state === 'POLLING' ? 'Realtime terputus, memperbarui tiap 5 detik.' : 'Menghubungkan…';
        statusDot.classList.toggle('bg-sun', live);
        statusDot.classList.toggle('animate-pulse', live);
        statusDot.classList.toggle('bg-white/40', !live);
    };

    const row = (activity, fresh) => {
        const action = actions[activity.action] ?? actions.registered;
        const item = document.createElement('li');
        item.className = `flex items-start gap-3 rounded-2xl bg-deep/70 px-4 py-3${fresh ? ' rt-enter' : ''}`;

        const mark = document.createElement('span');
        mark.className = `mt-0.5 inline-flex h-6 w-6 shrink-0 items-center justify-center rounded-full text-sm font-bold ${action.tone}`;
        mark.setAttribute('aria-hidden', 'true');
        mark.textContent = action.mark;

        const text = document.createElement('p');
        text.className = 'min-w-0 flex-1 leading-6';
        const name = document.createElement('strong');
        name.textContent = activity.name;
        text.append(name, ` ${action.verb} `, Object.assign(document.createElement('span'), { className: 'text-mist', textContent: titles[activity.schedule_key] ?? activity.schedule_key }));

        const time = document.createElement('time');
        time.className = 'shrink-0 font-mono text-sm tabular-nums text-white/70';
        time.textContent = activity.time;

        item.append(mark, text, time);

        return item;
    };

    const addActivity = (activity, fresh) => {
        if (seen.has(activity.id)) {
            return;
        }

        seen.add(activity.id);
        empty.classList.add('hidden');
        feed.prepend(row(activity, fresh));

        while (feed.children.length > maxRows) {
            feed.lastElementChild.remove();
        }
    };

    const renderMeter = (key, count, quota) => {
        const meter = page.querySelector(`[data-rt-meter="${key}"]`);

        if (!meter) {
            return;
        }

        meter.querySelector('[data-rt-meter-count]').textContent = String(count);
        meter.querySelector('[data-rt-meter-bar]').style.width = `${quota > 0 ? Math.min(100, Math.round((count / quota) * 100)) : 0}%`;
        meter.querySelector('[role="progressbar"]').setAttribute('aria-valuenow', String(count));
    };

    const loadFeed = () =>
        fetch('/api/activities', { headers: { Accept: 'application/json' } })
            .then((response) => response.json())
            .then((list) => [...list].reverse().forEach((activity) => addActivity(activity, false)))
            .catch(() => {});

    const loadMeters = () =>
        fetch('/api/slots', { headers: { Accept: 'application/json' } })
            .then((response) => response.json())
            .then((slots) => Object.entries(slots).forEach(([key, slot]) => renderMeter(key, slot.quota - slot.remaining, slot.quota)))
            .catch(() => {});

    const loadAll = () => Promise.all([loadFeed(), loadMeters()]);

    const note = (payload) => {
        received += 1;
        counter.textContent = String(received);
        raw.textContent = JSON.stringify(payload, null, 2);
    };

    loadAll();

    if (!supabase) {
        setConnection('POLLING');
        pollTimer = setInterval(loadAll, 5000);
    } else {
        supabase
            .channel('live_activity')
            .on('postgres_changes', { event: 'INSERT', schema: 'public', table: 'schedule_activities' }, (payload) => {
                note(payload);

                const row = payload.new;
                addActivity({ id: row.id, schedule_key: row.schedule_key, name: row.display_name, action: row.action, time: wib(new Date()) }, true);
            })
            .on('postgres_changes', { event: 'UPDATE', schema: 'public', table: 'schedule_slots' }, (payload) => {
                note(payload);

                const row = payload.new;
                renderMeter(row.schedule_key, row.registered_count, row.quota);
            })
            .subscribe((status) => {
                console.log('Realtime status:', status);

                if (status === 'SUBSCRIBED') {
                    clearInterval(pollTimer);
                    pollTimer = null;
                    setConnection('SUBSCRIBED');
                    loadAll();
                } else if (['CHANNEL_ERROR', 'TIMED_OUT', 'CLOSED'].includes(status)) {
                    setConnection('POLLING');
                    pollTimer ??= setInterval(loadAll, 5000);
                } else {
                    setConnection(status);
                }
            });
    }
}
