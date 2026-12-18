<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Laut Bercerita 2027 - festival laut, budaya pesisir, dan konservasi bersama Ikanpausikanpindang.">
        <title>Laut Bercerita 2027 - {{ config('app.name', 'Ikanpausikanpindang') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-[#031c35] text-white antialiased">
        <x-site-nav :overlay="true" />

        <main>
            <section id="beranda" class="relative isolate min-h-[720px] overflow-hidden bg-gradient-to-b from-[#031c35] via-[#06466a] to-[#0b86a4]">
                <div class="absolute inset-0 opacity-30" style="background-image: radial-gradient(circle at 20% 20%, #8deaff 0 1px, transparent 1px), radial-gradient(circle at 80% 60%, #8deaff 0 1px, transparent 1px); background-size: 80px 80px, 120px 120px;"></div>
                <div class="bubble absolute bottom-16 left-[12%] h-3 w-3 rounded-full border border-white/60"></div>
                <div class="bubble bubble-delay-1 absolute bottom-20 left-[28%] h-5 w-5 rounded-full border border-white/50"></div>
                <div class="bubble bubble-delay-2 absolute bottom-10 left-[66%] h-4 w-4 rounded-full border border-white/50"></div>
                <div class="bubble bubble-delay-3 absolute bottom-24 right-[12%] h-2 w-2 rounded-full border border-white/70"></div>

                <div class="relative mx-auto grid max-w-7xl gap-12 px-6 pb-36 pt-40 lg:grid-cols-[1.1fr_.9fr] lg:items-center lg:px-8">
                    <div class="max-w-3xl">
                        <p class="mb-6 inline-flex rounded-full border border-[#63d8f2]/40 bg-[#63d8f2]/10 px-4 py-2 text-xs font-bold uppercase tracking-[0.25em] text-[#a6f0ff]">
                            Festival laut & konservasi · {{ $event['date_range'] }}
                        </p>
                        <h1 class="font-serif text-5xl font-bold leading-[.98] tracking-tight sm:text-7xl">
                            Laut <span class="text-[#63d8f2]">bercerita.</span><br>
                            Kamu jadi bagiannya.
                        </h1>
                        <p class="mt-7 max-w-xl text-lg leading-8 text-white/75">
                            Tujuh hari untuk menyelam lebih dekat ke budaya pesisir, mencicipi rasa laut, dan bergerak bersama menjaga laut Indonesia.
                        </p>
                        <div class="mt-9 flex flex-wrap gap-4">
                            <a href="{{ route('registrations.create') }}" class="rounded-full bg-[#f7c95c] px-6 py-3.5 font-bold text-[#032744] transition hover:-translate-y-1 hover:bg-[#ffe18d]">Daftar acara <span aria-hidden="true">→</span></a>
                            <a href="#jadwal" class="rounded-full border border-white/25 px-6 py-3.5 font-bold text-white transition hover:border-[#63d8f2] hover:text-[#a6f0ff]">Lihat jadwal</a>
                        </div>
                    </div>

                    <div class="ocean-drift relative mx-auto w-full max-w-sm">
                        <div class="absolute -inset-8 rounded-full bg-[#63d8f2]/20 blur-3xl"></div>
                        <div class="relative rounded-[2rem] border border-white/20 bg-white/10 p-4 shadow-2xl backdrop-blur-sm">
                            <div class="flex min-h-[700px] flex-col justify-between overflow-hidden rounded-[1.4rem] bg-gradient-to-b from-[#107da0] via-[#075273] to-[#032744] p-7 sm:min-h-[760px]">
                                <div class="flex justify-between text-xs font-bold uppercase tracking-widest text-[#a6f0ff]"><span>LB / 27</span><span aria-hidden="true">●</span></div>
                                <div class="py-8"><img src="{{ asset('images/ikanpausikanpindang-mascot.jpeg') }}" alt="Maskot Ikanpausikanpindang" class="mx-auto mb-7 h-48 w-48 rounded-full border-4 border-[#a6f0ff]/80 object-cover shadow-xl sm:h-56 sm:w-56"><p class="font-serif text-3xl font-bold leading-tight sm:text-4xl">Temui laut dari sisi yang berbeda.</p></div>
                                <div class="border-t border-white/20 pt-4 text-sm text-white/65">{{ $event['location'] }}<br>{{ $event['date_range'] }} · 08.00–21.00 WIB</div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="absolute bottom-0 left-0 flex w-[200%] text-[#e9fbff] wave-slide" aria-hidden="true">
                    <svg class="h-28 w-1/2 shrink-0" viewBox="0 0 1440 120" preserveAspectRatio="none"><path fill="currentColor" d="M0 64c120-50 240-50 360 0s240 50 360 0 240-50 360 0 240 50 360 0v56H0z"/></svg>
                    <svg class="h-28 w-1/2 shrink-0" viewBox="0 0 1440 120" preserveAspectRatio="none"><path fill="currentColor" d="M0 64c120-50 240-50 360 0s240 50 360 0 240-50 360 0 240 50 360 0v56H0z"/></svg>
                </div>
            </section>

            <section id="acara" class="bg-[#e9fbff] py-20 text-[#032744] lg:py-28">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <div class="grid gap-8 lg:grid-cols-[.8fr_1.2fr] lg:items-end lg:gap-12">
                        <h2 class="font-serif text-4xl font-bold leading-tight text-balance sm:text-5xl">Satu akhir pekan. Banyak cerita.</h2>
                        <p class="max-w-2xl text-lg leading-8 text-[#032744]/70">Laut Bercerita adalah ruang temu untuk siapa pun yang ingin mengenal laut lebih dekat. Ikuti lokakarya, pertunjukan, jelajah kuliner, dan aksi nyata bersama komunitas pesisir.</p>
                    </div>

                    <div class="mt-14 grid overflow-hidden rounded-[2rem] shadow-xl shadow-[#032744]/15 md:grid-cols-3">
                        <article class="group relative flex min-h-[27rem] flex-col justify-between bg-gradient-to-b from-[#fff3cf] via-[#cdf3fb] to-[#a9e6f2] p-8 text-[#032744] lg:p-10">
                            <p class="font-mono text-sm font-medium tabular-nums text-[#075273]">0 m <span class="font-sans text-[#075273]/80">· permukaan</span></p>
                            <svg class="my-8 h-36 w-36 text-[#075273] motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover:-translate-y-1" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M30 70a30 30 0 0 1 60 0"/>
                                <path d="M60 22v8M27 34l6 6M93 34l-6 6M13 58h8M99 58h8"/>
                                <path d="M8 82c9-7 18-7 27 0s18 7 27 0 18-7 27 0 18 7 21 3"/>
                                <path d="M20 97c8-6 16-6 24 0s16 6 24 0 16-6 24 0"/>
                                <path d="M36 111c6-4 12-4 18 0s12 4 18 0"/>
                            </svg>
                            <div>
                                <h3 class="font-serif text-2xl font-bold">Senja di pesisir</h3>
                                <p class="mt-3 leading-7 text-[#032744]/75">Nikmati musik, cerita nelayan, dan langit senja dengan komunitas baru.</p>
                            </div>
                        </article>

                        <article class="group relative flex min-h-[27rem] flex-col justify-between bg-gradient-to-b from-[#0b7390] to-[#064f6e] p-8 text-white lg:p-10">
                            <p class="font-mono text-sm font-medium tabular-nums text-[#c9f6ff]">10 m <span class="font-sans text-[#c9f6ff]/85">· perairan dangkal</span></p>
                            <svg class="my-8 h-36 w-36 text-[#c9f6ff] motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover:-translate-y-1" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

                        <article class="group relative flex min-h-[27rem] flex-col justify-between overflow-hidden bg-gradient-to-b from-[#06385a] to-[#021426] p-8 text-white lg:p-10">
                            <span class="bubble absolute bottom-10 right-[22%] h-2.5 w-2.5 rounded-full border border-white/60" aria-hidden="true"></span>
                            <span class="bubble bubble-delay-2 absolute bottom-6 right-[40%] h-1.5 w-1.5 rounded-full border border-white/60" aria-hidden="true"></span>
                            <p class="font-mono text-sm font-medium tabular-nums text-[#8deaff]">30 m <span class="font-sans text-[#8deaff]/85">· terumbu karang</span></p>
                            <svg class="relative my-8 h-36 w-36 text-[#63d8f2] motion-safe:transition-transform motion-safe:duration-500 motion-safe:ease-out motion-safe:group-hover:-translate-y-1" viewBox="0 0 120 120" fill="none" stroke="currentColor" stroke-width="2.25" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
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

            <section id="jadwal" class="bg-[#06385a] py-20 lg:py-28">
                <div class="mx-auto max-w-7xl px-6 lg:px-8">
                    <div class="flex flex-col justify-between gap-5 sm:flex-row sm:items-end"><div><p class="text-sm font-bold uppercase tracking-[0.25em] text-[#63d8f2]">Agenda utama</p><h2 class="mt-4 font-serif text-4xl font-bold sm:text-5xl">Ikuti alirannya.</h2></div><p class="max-w-sm text-white/60">Pilih kegiatan favoritmu, lalu amankan tempat sebelum penuh.</p></div>
                    <div class="mt-12 grid gap-5 lg:grid-cols-2">
                        @foreach ($event['schedules'] as $index => $schedule)
                            <article class="rounded-3xl border border-white/10 bg-white/5 p-7">
                                <div class="flex items-center justify-between border-b border-white/10 pb-5">
                                    <div><p class="text-sm text-[#63d8f2]">{{ $schedule['day'] }}</p><p class="mt-1 text-2xl font-bold">{{ $schedule['time'] }} WIB</p></div>
                                    <span class="rounded-full bg-[#63d8f2] px-3 py-1 text-xs font-bold text-[#032744]">HARI {{ str_pad((string) $schedule['day_number'], 2, '0', STR_PAD_LEFT) }}</span>
                                </div>
                                <div class="pt-5"><h3 class="font-bold">{{ $schedule['title'] }}</h3><p class="mt-1 text-sm text-white/55">{{ $event['location'] }}</p></div>
                            </article>
                        @endforeach
                    </div>
                </div>
            </section>

            <section class="bg-[#bceff8] px-6 py-20 text-center text-[#032744] lg:py-28">
                <p class="text-sm font-bold uppercase tracking-[0.25em] text-[#0b86a4]">Amankan tempatmu</p>
                <h2 class="mx-auto mt-4 max-w-2xl font-serif text-4xl font-bold leading-tight sm:text-5xl">Siap ikut arus?</h2>
                <p class="mx-auto mt-5 max-w-xl leading-7 text-[#032744]/65">Daftar sekarang dan dapatkan konfirmasi acara langsung di email kamu.</p>
                <a href="{{ route('registrations.create') }}" class="mt-8 inline-flex rounded-full bg-[#032744] px-7 py-3.5 font-bold text-white transition hover:-translate-y-1 hover:bg-[#075273]">Isi formulir registrasi →</a>
            </section>
        </main>

        <footer class="bg-[#031c35] px-6 py-8 text-center text-sm text-white/55"><p>© {{ date('Y') }} Ikanpausikanpindang · Laut Bercerita 2027 · <a href="{{ route('privacy') }}" class="underline decoration-white/30 underline-offset-4 transition hover:text-[#63d8f2]">Kebijakan privasi</a></p></footer>
    </body>
</html>
