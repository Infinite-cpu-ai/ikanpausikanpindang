<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Pantau pendaftaran {{ $event['name'] }} secara langsung lewat Supabase Realtime.">
        <title>Realtime - {{ config('app.name', 'Ikanpausikanpindang') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/realtime.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-trench text-white antialiased">
        <x-site-nav />

        @php
            $titles = collect($event['schedules'])->map(fn (array $schedule): string => $schedule['title'].' · '.$schedule['day'])->all();
        @endphp

        <main class="mx-auto max-w-7xl px-6 py-14 lg:px-8" data-realtime-page data-titles='@json($titles)'>
            <div class="max-w-3xl">
                <h1 class="font-serif text-4xl font-bold leading-tight text-balance sm:text-5xl">Pendaftaran, langsung terlihat.</h1>
                <p class="mt-4 text-lg leading-8 text-white/75">Setiap pendaftaran, pembatalan, dan check-in tersimpan di database Supabase, lalu sampai ke halaman ini lewat WebSocket tanpa perlu refresh. Buka halaman ini di dua jendela, daftar di satu jendela, dan lihat jendela lainnya berubah.</p>
            </div>

            <div class="mt-12 grid gap-6 lg:grid-cols-[1.25fr_.75fr]">
                <section aria-labelledby="feed-title" class="rounded-3xl border border-white/10 bg-white/5 p-6 sm:p-8">
                    <div class="flex items-center justify-between gap-4">
                        <h2 id="feed-title" class="font-serif text-2xl font-bold">Aktivitas langsung</h2>
                        <p class="inline-flex items-center gap-2 text-sm text-white/80" role="status"><span class="h-2 w-2 rounded-full bg-white/40" data-rt-dot aria-hidden="true"></span><span data-rt-status>Menghubungkan…</span></p>
                    </div>
                    <p class="mt-6 text-white/70" data-rt-empty>Belum ada aktivitas. Daftar sekarang dan namamu akan muncul di sini.</p>
                    <ol class="mt-6 space-y-2" data-rt-feed aria-label="Aktivitas terbaru"></ol>
                </section>

                <div class="space-y-6">
                    <section aria-labelledby="proof-title" class="rounded-3xl border border-white/10 bg-deep p-6 sm:p-8">
                        <h2 id="proof-title" class="font-serif text-2xl font-bold">Bukti teknis</h2>
                        <dl class="mt-5 space-y-3 text-sm">
                            <div class="flex justify-between gap-4"><dt class="text-white/70">Koneksi</dt><dd class="font-mono font-semibold" data-rt-conn>CONNECTING</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-white/70">Channel</dt><dd class="font-mono">live_activity</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-white/70">Tabel dipantau</dt><dd class="text-right font-mono">schedule_activities,<br>schedule_slots</dd></div>
                            <div class="flex justify-between gap-4"><dt class="text-white/70">Event diterima</dt><dd class="font-mono text-lg font-bold tabular-nums text-sun" data-rt-count>0</dd></div>
                        </dl>
                        <details class="mt-5 rounded-2xl bg-trench/70 p-4 text-sm">
                            <summary class="cursor-pointer font-semibold text-mist">Event terakhir (JSON mentah)</summary>
                            <pre class="mt-3 max-h-64 overflow-auto whitespace-pre-wrap break-all font-mono text-xs leading-5 text-white/80" data-rt-raw>Belum ada event. Event pertama akan tampil di sini.</pre>
                        </details>
                    </section>

                    <section aria-labelledby="try-title" class="rounded-3xl bg-gradient-to-b from-reef to-tide p-6 text-deep sm:p-8">
                        <h2 id="try-title" class="font-serif text-2xl font-bold text-white">Coba sendiri</h2>
                        <p class="mt-3 leading-7 text-white/90">Masuk dengan Google atau email, pilih kegiatan, lalu kembali ke halaman ini. Namamu tampil di papan aktivitas dan kuota berkurang saat itu juga.</p>
                        <a href="{{ route('registrations.create') }}" class="mt-6 inline-flex rounded-full bg-sun px-6 py-3 font-bold text-deep transition hover:-translate-y-1 hover:bg-sun-soft">Daftar dan lihat hasilnya →</a>
                    </section>
                </div>
            </div>

            <section aria-labelledby="quota-title" class="mt-6 rounded-3xl border border-white/10 bg-white/5 p-6 sm:p-8">
                <h2 id="quota-title" class="font-serif text-2xl font-bold">Kuota tiap kegiatan</h2>
                <div class="mt-6 grid gap-x-10 gap-y-6 md:grid-cols-2">
                    @foreach ($event['schedules'] as $key => $schedule)
                        @php($slot = $slots[$key] ?? null)
                        <div data-rt-meter="{{ $key }}">
                            <div class="flex items-baseline justify-between gap-4 text-sm">
                                <p class="font-semibold">{{ $schedule['title'] }} <span class="font-normal text-white/65">· {{ $schedule['day'] }}</span></p>
                                <p class="shrink-0 font-mono tabular-nums"><span class="font-bold" data-rt-meter-count>{{ $slot?->registered_count ?? 0 }}</span><span class="text-white/70"> / {{ $slot?->quota ?? config('event.default_quota') }}</span></p>
                            </div>
                            <div class="mt-2 h-2 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-label="Kuota {{ $schedule['title'] }}" aria-valuemin="0" aria-valuemax="{{ $slot?->quota ?? config('event.default_quota') }}" aria-valuenow="{{ $slot?->registered_count ?? 0 }}">
                                <div class="h-full rounded-full bg-sun transition-[width] duration-700 ease-out" style="width: {{ $slot && $slot->quota > 0 ? round($slot->registered_count / $slot->quota * 100) : 0 }}%" data-rt-meter-bar></div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </section>
        </main>
    </body>
</html>
