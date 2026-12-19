<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <title>Panel panitia - {{ config('app.name', 'Ikanpausikanpindang') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/admin.js'])
    </head>
    <body class="min-h-screen bg-trench text-white antialiased">
        <header class="border-b border-white/10 bg-trench/75">
            <nav class="mx-auto flex max-w-6xl items-center justify-between gap-4 px-4 py-4 sm:px-6 sm:py-5" aria-label="Navigasi panitia">
                <a href="{{ route('home') }}" class="min-w-0 font-serif text-lg font-bold tracking-tight sm:text-xl">ikanpaus<span class="text-mist">ikanpindang</span> <span class="block text-sm font-semibold text-white/60 sm:ml-2 sm:inline">Panel panitia</span></a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="shrink-0 text-sm font-semibold text-white/75 transition hover:text-mist">Keluar</button>
                </form>
            </nav>
        </header>

        <main class="mx-auto max-w-6xl space-y-10 px-4 py-8 sm:px-6 sm:py-10" data-admin-live data-summary-url="{{ route('admin.summary') }}">
            <p class="inline-flex items-center gap-2 text-sm text-white/80" role="status"><span class="h-2 w-2 rounded-full bg-white/40" data-admin-dot aria-hidden="true"></span><span data-admin-status>Menghubungkan ke realtime…</span></p>
            @if (session('status'))
                <div class="rounded-2xl border border-mist/40 bg-mist/10 p-4 text-mist" role="status">{{ session('status') }}</div>
            @endif

            <section aria-labelledby="checkin-title" class="rounded-3xl border border-white/15 bg-deep/80 p-6">
                <h1 id="checkin-title" class="font-serif text-2xl font-bold">Check-in peserta</h1>
                <p class="mt-1 text-sm text-white/60">Masukkan kode tiket dari peserta saat registrasi ulang.</p>
                <form method="POST" action="{{ route('admin.check-in') }}" class="mt-4 flex flex-col gap-3 sm:flex-row">
                    @csrf
                    <input name="ticket_code" value="{{ old('ticket_code') }}" required maxlength="13" placeholder="LB27-ABCD1234" autocomplete="off" class="block min-w-0 flex-1 rounded-xl border border-white/15 bg-deep/60 px-4 py-3 font-mono uppercase text-white placeholder:text-white/35 outline-none focus:border-mist focus:ring-2 focus:ring-mist/20">
                    <button type="submit" class="shrink-0 whitespace-nowrap rounded-full bg-sun px-6 py-3 font-bold text-deep transition hover:bg-sun-soft">Check-in</button>
                </form>
                @error('ticket_code')<p class="mt-2 text-sm text-red-300">{{ $message }}</p>@enderror
            </section>

            <section aria-labelledby="slots-title">
                <h2 id="slots-title" class="font-serif text-2xl font-bold">Kuota per kegiatan</h2>
                <div class="mt-4 grid gap-3 sm:grid-cols-2 lg:grid-cols-3" data-admin-slots>
                    @foreach ($slots as $slot)
                        <div class="rounded-2xl border border-white/15 bg-white/5 p-4">
                            <p class="text-sm font-bold text-mist">{{ $event['schedules'][$slot->schedule_key]['day'] ?? '' }} · {{ $event['schedules'][$slot->schedule_key]['time'] ?? '' }}</p>
                            <p class="mt-1 font-semibold">{{ $event['schedules'][$slot->schedule_key]['title'] ?? $slot->schedule_key }}</p>
                            <p class="mt-2 text-sm text-white/70"><span class="font-mono font-bold tabular-nums text-white">{{ $slot->registered_count }}</span> / {{ $slot->quota }} terisi · sisa {{ $slot->remaining() }}</p>
                        </div>
                    @endforeach
                </div>
            </section>

            <section aria-labelledby="registrations-title">
                <h2 id="registrations-title" class="font-serif text-2xl font-bold">Pendaftar (<span data-admin-total>{{ $registrations->count() }}</span>)</h2>
                <div class="mt-4 overflow-x-auto rounded-2xl border border-white/15">
                    <table class="w-full text-left text-sm">
                        <thead class="bg-white/10 text-xs uppercase tracking-wider text-white/60">
                            <tr><th class="p-3">Kode</th><th class="p-3">Nama</th><th class="p-3">Email</th><th class="p-3">Telepon</th><th class="p-3">Kegiatan</th><th class="p-3">Check-in</th></tr>
                        </thead>
                        <tbody class="divide-y divide-white/10" data-admin-rows>
                            @forelse ($registrations as $registration)
                                <tr>
                                    <td class="p-3 font-mono">{{ $registration->ticket_code }}</td>
                                    <td class="p-3">{{ $registration->name }}</td>
                                    <td class="p-3">{{ $registration->email }}</td>
                                    <td class="p-3">{{ $registration->phone }}</td>
                                    <td class="p-3">{{ count($registration->schedule) }}</td>
                                    <td class="p-3">{{ $registration->checked_in_at?->format('d M H:i') ?? '-' }}</td>
                                </tr>
                            @empty
                                <tr><td colspan="6" class="p-6 text-center text-white/50">Belum ada pendaftar.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </section>
        </main>
    </body>
</html>
