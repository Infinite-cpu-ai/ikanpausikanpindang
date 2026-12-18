<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Laut Bercerita 2027 - festival laut, budaya pesisir, dan konservasi bersama Ikanpausikanpindang.">
        <title>Laut Bercerita 2027 - {{ config('app.name', 'Ikanpausikanpindang') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/attendees.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-deep text-white antialiased">
        <x-site-nav :overlay="true" />
        <x-dive-gauge />

        <main>
            <section id="beranda" class="relative isolate min-h-[720px] overflow-hidden bg-gradient-to-b from-tide via-tide to-deep">
                <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 20% 20%, var(--color-mist) 0 1px, transparent 1px), radial-gradient(circle at 80% 60%, var(--color-mist) 0 1px, transparent 1px); background-size: 80px 80px, 120px 120px;"></div>
                <x-caustics />
                <div class="bubble absolute bottom-16 left-[12%] h-3 w-3 rounded-full border border-white/60"></div>
                <div class="bubble bubble-delay-1 absolute bottom-20 left-[28%] h-5 w-5 rounded-full border border-white/50"></div>
                <div class="bubble bubble-delay-2 absolute bottom-10 left-[66%] h-4 w-4 rounded-full border border-white/50"></div>
                <div class="bubble bubble-delay-3 absolute bottom-24 right-[12%] h-2 w-2 rounded-full border border-white/70"></div>

                <div class="relative mx-auto grid max-w-7xl gap-12 px-6 pb-36 pt-40 lg:grid-cols-[1.1fr_.9fr] lg:items-center lg:px-8">
                    <div class="max-w-3xl">
                        <p class="mb-6 text-base font-semibold text-mist">Festival laut & konservasi · {{ $event['date_range'] }}</p>
                        <h1 class="font-serif text-5xl font-bold leading-[.98] tracking-tight sm:text-7xl">
                            Laut <span class="text-mist">bercerita.</span><br>
                            Kamu jadi bagiannya.
                        </h1>
                        <p class="mt-7 max-w-xl text-lg leading-8 text-white/75">
                            Tujuh hari untuk menyelam lebih dekat ke budaya pesisir, mencicipi rasa laut, dan bergerak bersama menjaga laut Indonesia.
                        </p>
                        <div class="mt-9 flex flex-wrap gap-4">
                            <a href="{{ route('registrations.create') }}" class="rounded-full bg-sun px-6 py-3.5 font-bold text-deep transition hover:-translate-y-1 hover:bg-sun-soft">Daftar acara <span aria-hidden="true">→</span></a>
                            <a href="#jadwal" class="rounded-full border border-white/25 px-6 py-3.5 font-bold text-white transition hover:border-mist hover:text-mist">Lihat jadwal</a>
                        </div>
                    </div>

                    <div class="ocean-drift relative mx-auto w-full max-w-sm">
                        <div class="absolute -inset-8 rounded-full bg-mist/20 blur-3xl"></div>
                        <div class="relative rounded-[2rem] border border-white/20 bg-white/10 p-4 shadow-2xl backdrop-blur-sm">
                            <div class="flex min-h-[700px] flex-col justify-between overflow-hidden rounded-[1.4rem] bg-gradient-to-b from-reef via-tide to-deep p-7 sm:min-h-[760px]">
                                <div class="flex justify-between text-xs font-bold uppercase tracking-widest text-mist"><span>LB / 27</span><span aria-hidden="true">●</span></div>
                                <div class="py-8"><img src="{{ asset('images/ikanpausikanpindang-mascot.jpeg') }}" alt="Maskot Ikanpausikanpindang" class="mx-auto mb-7 h-48 w-48 rounded-full border-4 border-mist/80 object-cover shadow-xl sm:h-56 sm:w-56"><p class="font-serif text-3xl font-bold leading-tight sm:text-4xl">Temui laut dari sisi yang berbeda.</p></div>
                                <div class="border-t border-white/20 pt-4 text-sm text-white/65">{{ $event['location'] }}<br>{{ $event['date_range'] }} · 08.00–21.00 WIB</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 flex w-[200%] text-deep wave-slide" aria-hidden="true">
                    <svg class="h-28 w-1/2 shrink-0" viewBox="0 0 1440 120" preserveAspectRatio="none"><path fill="currentColor" d="M0 64c120-50 240-50 360 0s240 50 360 0 240-50 360 0 240 50 360 0v56H0z"/></svg>
                    <svg class="h-28 w-1/2 shrink-0" viewBox="0 0 1440 120" preserveAspectRatio="none"><path fill="currentColor" d="M0 64c120-50 240-50 360 0s240 50 360 0 240-50 360 0 240 50 360 0v56H0z"/></svg>
                </div>
            </section>

            <section id="acara" class="relative isolate overflow-hidden bg-gradient-to-b from-deep to-abyss py-20 text-white lg:py-28">
                <x-trash-drift :level="1" />
                <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
                    <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr] lg:items-end lg:gap-12">
                        <h2 class="font-serif text-4xl font-bold leading-tight text-balance sm:text-5xl">Tujuh hari. Banyak cerita.</h2>
                        <p class="max-w-2xl text-lg leading-8 text-white/75">Laut Bercerita adalah ruang temu untuk siapa pun yang ingin mengenal laut lebih dekat. Ikuti lokakarya, pertunjukan, jelajah kuliner, dan aksi nyata bersama komunitas pesisir.</p>
                    </div>

                    <div class="mt-14 grid overflow-hidden rounded-[2rem] shadow-xl shadow-trench/50 md:grid-cols-3">
                        <article class="group relative flex min-h-[27rem] flex-col justify-between bg-gradient-to-b from-foam to-mist p-8 text-deep lg:p-10">
                            <p class="font-mono text-sm font-medium tabular-nums text-tide">0 m <span class="font-sans text-tide/80">· permukaan</span></p>
                            <svg class="my-8 h-36 w-36 text-tide motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover:-translate-y-1" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M30 70a30 30 0 0 1 60 0"/>
                                <path d="M60 22v8M27 34l6 6M93 34l-6 6M13 58h8M99 58h8"/>
                                <path d="M8 82c9-7 18-7 27 0s18 7 27 0 18-7 27 0 18 7 21 3"/>
                                <path d="M20 97c8-6 16-6 24 0s16 6 24 0 16-6 24 0"/>
                                <path d="M36 111c6-4 12-4 18 0s12 4 18 0"/>
                            </svg>
                            <div>
                                <h3 class="font-serif text-2xl font-bold">Senja di pesisir</h3>
                                <p class="mt-3 leading-7 text-deep/75">Nikmati musik, cerita nelayan, dan langit senja dengan komunitas baru.</p>
                            </div>
                        </article>

                        <article class="group relative flex min-h-[27rem] flex-col justify-between bg-gradient-to-b from-reef to-tide p-8 text-white lg:p-10">
                            <p class="font-mono text-sm font-medium tabular-nums text-white/90">10 m <span class="font-sans text-white/80">· perairan dangkal</span></p>
                            <svg class="my-8 h-36 w-36 text-mist motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover:-translate-y-1" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <ellipse cx="60" cy="68" rx="21" ry="26"/>
                                <path d="M60 42v52M40 58h40M42 78h36"/>
                                <circle cx="60" cy="30" r="8"/>
                                <path d="M40 54c-13-3-22 1-26 9 9 5 19 3 27-3M80 54c13-3 22 1 26 9-9 5-19 3-27-3"/>
                                <path d="M43 88c-7 3-11 9-11 15 8 0 14-4 18-10M77 88c7 3 11 9 11 15-8 0-14-4-18-10"/>
                                <path d="M60 94v10"/>
                            </svg>
                            <div>
                                <h3 class="font-serif text-2xl font-bold">Aksi biru</h3>
                                <p class="mt-3 leading-7 text-white/90">Bawa pulang kebiasaan kecil yang berdampak besar untuk laut kita.</p>
                            </div>
                        </article>

                        <article class="group relative flex min-h-[27rem] flex-col justify-between overflow-hidden bg-gradient-to-b from-abyss to-trench p-8 text-white lg:p-10">
                            <span class="bubble absolute bottom-10 right-[22%] h-2.5 w-2.5 rounded-full border border-white/60" aria-hidden="true"></span>
                            <span class="bubble bubble-delay-2 absolute bottom-6 right-[40%] h-1.5 w-1.5 rounded-full border border-white/60" aria-hidden="true"></span>
                            <p class="font-mono text-sm font-medium tabular-nums text-mist">30 m <span class="font-sans text-mist/85">· terumbu karang</span></p>
                            <svg class="relative my-8 h-36 w-36 text-mist motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover:-translate-y-1" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M10 108h100"/>
                                <path d="M50 108V74M50 90c-9-3-14-10-14-20M50 82c7-3 11-9 11-18M50 74V50"/>
                                <circle cx="36" cy="66" r="2.5"/><circle cx="61" cy="60" r="2.5"/><circle cx="50" cy="46" r="2.5"/>
                                <path d="M22 108c0-9 0-14-7-20M22 100c5-2 8-7 8-14"/>
                                <path d="M72 36c6-8 17-8 24 0-7 8-18 8-24 0zM72 36l-9-7v14z"/>
                                <circle cx="88" cy="35" r="1.5" fill="currentColor"/>
                                <circle cx="94" cy="66" r="2"/><circle cx="100" cy="56" r="3"/>
                            </svg>
                            <div class="relative">
                                <h3 class="font-serif text-2xl font-bold">Jelajah bawah laut</h3>
                                <p class="mt-3 leading-7 text-white/80">Kenali ekosistem terumbu karang bersama penyelam dan pegiat konservasi.</p>
                            </div>
                        </article>
                    </div>
                </div>
            </section>

            <section id="jadwal" class="relative isolate overflow-hidden bg-gradient-to-b from-abyss to-trench py-20 lg:py-28">
                <x-trash-drift :level="2" />
                <div class="relative mx-auto max-w-7xl px-6 lg:px-8">
                    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"><div><h2 class="font-serif text-4xl font-bold sm:text-5xl">Ikuti alirannya.</h2></div><div class="max-w-sm"><p class="text-white/60">Pilih kegiatan favoritmu, lalu amankan tempat sebelum penuh.</p><p class="mt-3 inline-flex items-center gap-2 text-sm text-white/80" role="status" data-live-status><span class="h-2 w-2 rounded-full bg-white/40" data-live-dot aria-hidden="true"></span><span data-live-status-text>Menghubungkan ke realtime…</span></p><a href="{{ route('realtime') }}" class="mt-2 block text-sm font-semibold text-mist underline underline-offset-4 transition hover:text-white">Lihat aktivitas langsung →</a></div></div>
                    <div class="mt-12 grid gap-5 lg:grid-cols-2">
                        @foreach ($event['schedules'] as $index => $schedule)
                            <article class="rounded-3xl border border-white/10 bg-white/5 p-7">
                                <div class="flex items-center justify-between border-b border-white/10 pb-5">
                                    <div><p class="text-sm text-mist">{{ $schedule['day'] }}</p><p class="mt-1 text-2xl font-bold">{{ $schedule['time'] }} WIB</p></div>
                                    <span class="rounded-full bg-mist px-3 py-1 text-xs font-bold text-deep">HARI {{ str_pad((string) $schedule['day_number'], 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="pt-5"><h3 class="font-bold">{{ $schedule['title'] }}</h3><p class="mt-1 text-sm text-white/55">{{ $event['location'] }}</p></div>
                                @php($slot = $slots[$index] ?? null)
                                <div class="mt-5 border-t border-white/10 pt-5" data-live-card="{{ $index }}">
                                    <div class="flex items-baseline justify-between gap-3 text-sm">
                                        <p class="text-white/80"><span class="font-mono text-lg font-bold tabular-nums text-white" data-live-count>{{ $slot?->registered_count ?? 0 }}</span><span class="font-mono tabular-nums text-white/70"> / <span data-live-quota>{{ $slot?->quota ?? config('event.default_quota') }}</span></span> terdaftar</p>
                                        <p class="font-semibold text-mist" data-live-remaining>Sisa {{ $slot?->remaining() ?? config('event.default_quota') }}</p>
                                    </div>
                                    <div class="mt-3 h-2 overflow-hidden rounded-full bg-white/10" role="progressbar" aria-label="Kuota terisi" aria-valuemin="0" aria-valuemax="{{ $slot?->quota ?? config('event.default_quota') }}" aria-valuenow="{{ $slot?->registered_count ?? 0 }}" data-live-meter>
                                        <div class="h-full rounded-full bg-sun transition-[width] duration-700 ease-out" style="width: {{ $slot && $slot->quota > 0 ? round($slot->registered_count / $slot->quota * 100) : 0 }}%" data-live-bar></div>
                                    </div>
                                    <p class="mt-4 text-sm text-white/70" data-live-empty>Belum ada yang mendaftar. Jadilah yang pertama.</p>
                                    <ul class="mt-4 flex flex-wrap gap-2" data-live-attendees aria-label="Peserta terdaftar"></ul>
                                </div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="relative isolate overflow-hidden bg-trench px-6 py-24 text-center text-white lg:py-32">
                <x-trash-drift :level="3" />
                <h2 class="relative mx-auto max-w-2xl font-serif text-4xl font-bold leading-tight sm:text-5xl">Siap ikut arus?</h2>
                <p class="relative mx-auto mt-5 max-w-xl leading-7 text-white/70">Daftar sekarang dan dapatkan konfirmasi acara langsung di email kamu.</p>
                <a href="{{ route('registrations.create') }}" class="relative mt-8 inline-flex rounded-full bg-sun px-7 py-3.5 font-bold text-trench transition hover:-translate-y-1 hover:bg-sun-soft">Isi formulir registrasi →</a>
            </section>
        </main>

        <footer class="border-t border-white/10 bg-trench px-6 py-8 text-center text-sm text-white/60"><p>© {{ date('Y') }} Ikanpausikanpindang · Laut Bercerita 2027 · <a href="{{ route('privacy') }}" class="underline decoration-white/30 underline-offset-4 transition hover:text-mist">Kebijakan privasi</a></p></footer>
    </body>
</html>
