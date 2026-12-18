<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Form registrasi Laut Bercerita 2027 bersama Ikanpausikanpindang.">
        <title>Daftar Laut Bercerita 2027 - {{ config('app.name', 'Ikanpausikanpindang') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/slots.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-trench text-white antialiased">
        <x-site-nav />

        <main class="relative isolate overflow-hidden px-6 py-14 sm:py-20 lg:px-8">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_10%_0%,var(--color-reef)_0%,transparent_32%),radial-gradient(circle_at_90%_35%,var(--color-tide)_0%,transparent_34%),linear-gradient(180deg,var(--color-deep)_0%,var(--color-abyss)_58%,var(--color-trench)_100%)]"></div>
            <div class="ocean-glow absolute -left-24 top-28 h-72 w-72 rounded-full bg-mist/20 blur-3xl"></div>
            <div class="ocean-glow absolute -right-24 bottom-20 h-96 w-96 rounded-full bg-sun/10 blur-3xl" style="animation-delay: 2s"></div>
            <div class="absolute inset-0 opacity-20" style="background-image: radial-gradient(circle at 20% 20%, var(--color-mist) 0 1px, transparent 1px), radial-gradient(circle at 80% 60%, var(--color-mist) 0 1px, transparent 1px); background-size: 72px 72px, 110px 110px;"></div>
            <div class="bubble absolute left-[10%] top-32 h-4 w-4 rounded-full border border-white/50"></div>
            <div class="bubble bubble-delay-1 absolute right-[16%] top-48 h-3 w-3 rounded-full border border-white/60"></div>
            <div class="bubble bubble-delay-2 absolute bottom-28 left-[27%] h-5 w-5 rounded-full border border-white/40"></div>
            <div class="bubble bubble-delay-3 absolute bottom-48 right-[30%] h-2 w-2 rounded-full border border-white/70"></div>
            <x-sea-life />

            <div class="relative mx-auto max-w-6xl">
                <div class="text-center">
                    <h1 class="font-serif text-4xl font-bold leading-tight text-balance sm:text-6xl">Amankan tempatmu di <span class="block text-mist">Laut Bercerita.</span></h1>
                    <p class="mx-auto mt-5 max-w-2xl text-lg leading-8 text-white/70">Isi data berikut untuk ikut festival laut, budaya pesisir, dan konservasi pada {{ $event['date_range'] }} di {{ $event['location'] }}.</p>
                </div>

                <div class="relative mx-auto mt-12 max-w-4xl overflow-hidden rounded-[2rem] border border-white/20 bg-deep/80 p-6 shadow-2xl shadow-black/30 backdrop-blur-xl sm:p-10">
                    <div class="absolute -right-20 -top-20 h-52 w-52 rounded-full bg-mist/10 blur-3xl"></div>
                    @if ($ticket)
                        <div class="relative overflow-hidden rounded-[2rem] border border-mist/50 bg-gradient-to-br from-tide via-abyss to-deep p-7 text-mist shadow-2xl shadow-black/30 sm:p-10" role="status">
                            <div class="absolute -right-16 -top-24 h-72 w-72 rounded-full bg-mist/20 blur-3xl"></div>
                            <div class="absolute -bottom-28 -left-20 h-64 w-64 rounded-full bg-sun/10 blur-3xl"></div>
                            <div class="relative flex flex-col gap-8 border-b border-white/15 pb-8 lg:flex-row lg:items-start lg:justify-between">
                                <div>
                                    <h2 class="font-serif text-4xl font-bold leading-tight text-white sm:text-5xl">Pendaftaran berhasil!</h2>
                                    <p class="mt-4 max-w-2xl text-base leading-7 text-white/70">Tiketmu sudah siap. Simpan kode tiket di bawah dan tunjukkan ke panitia saat check-in. Tiket ini juga selalu bisa dibuka lagi lewat menu <strong class="text-mist">Tiket saya</strong>.</p>
                                </div>
                                <div class="shrink-0 rounded-3xl border-2 border-sun/70 bg-sun/15 px-6 py-5 lg:min-w-64 lg:text-right">
                                    <p class="text-xs font-bold uppercase tracking-[0.25em] text-sun">Kode tiket</p>
                                    <p class="mt-2 break-all font-mono text-2xl font-black tracking-[0.12em] text-white sm:text-3xl">{{ $ticket['code'] }}</p>
                                </div>
                            </div>
                            <div class="relative grid gap-4 border-b border-white/15 py-8 sm:grid-cols-3">
                                <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-mist">Acara</p>
                                    <p class="mt-2 text-base font-bold text-white">{{ $event['name'] }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-mist">Tanggal</p>
                                    <p class="mt-2 text-base font-bold text-white">{{ $event['date_range'] }}</p>
                                </div>
                                <div class="rounded-2xl border border-white/10 bg-white/10 p-4">
                                    <p class="text-xs font-bold uppercase tracking-[0.18em] text-mist">Lokasi</p>
                                    <p class="mt-2 text-base font-bold text-white">{{ $event['location'] }}</p>
                                </div>
                            </div>
                            <div class="relative pt-8">
                                <div class="flex flex-wrap items-end justify-between gap-3">
                                    <div>
                                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-sun">Agenda terdaftar</p>
                                        <h3 class="mt-2 font-serif text-2xl font-bold text-white">Jadwal pilihanmu</h3>
                                    </div>
                                    <p class="text-sm text-white/50">{{ count($ticket['schedule']) }} kegiatan terpilih</p>
                                </div>
                                <div class="mt-5 grid gap-4 sm:grid-cols-2">
                                @foreach ($ticket['schedule'] as $schedule)
                                    <div class="rounded-2xl border border-white/15 bg-white/10 p-5">
                                        <p class="text-sm font-bold text-mist">{{ config("event.schedules.{$schedule}.day") }} · {{ config("event.schedules.{$schedule}.time") }}</p>
                                        <p class="mt-2 text-base font-semibold leading-6 text-white">{{ config("event.schedules.{$schedule}.title") }}</p>
                                    </div>
                                @endforeach
                                </div>
                            </div>
                            <div class="relative mt-8 flex flex-col gap-3 rounded-2xl border border-sun/25 bg-sun/10 p-5 sm:flex-row sm:items-center sm:justify-between">
                                <p class="text-sm leading-6 text-white/75"><strong class="text-sun">Simpan tiket ini.</strong><br>Tunjukkan kode tiket saat registrasi ulang di lokasi acara.</p>
                                <img src="{{ asset('images/ikanpausikanpindang-mascot.jpeg') }}" alt="Maskot Ikanpausikanpindang" class="h-16 w-16 rounded-full border-2 border-mist/70 object-cover">
                            </div>
                            @if ($ticket['is_owner'])
                                <form method="POST" action="{{ route('registrations.destroy') }}" class="relative mt-4 text-right" onsubmit="return confirm('Batalkan pendaftaran? Slot kamu akan dikembalikan.')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-semibold text-white/55 underline decoration-white/30 underline-offset-4 transition hover:text-red-200">Batalkan pendaftaran</button>
                                </form>
                            @endif
                        </div>
                    @endif

                    @if (session('status'))
                        <div class="relative mb-8 rounded-2xl border border-mist/40 bg-mist/10 p-5 text-mist" role="status">{{ session('status') }}</div>
                    @endif

                    @if ($errors->any())
                        <div class="relative mb-8 rounded-2xl border border-red-300/40 bg-red-400/10 p-5 text-red-100" role="alert">
                            <p class="font-semibold">Periksa kembali data berikut:</p>
                            <ul class="mt-2 list-inside list-disc text-sm">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    @if (!$ticket)
                    <form method="POST" action="{{ route('registrations.store') }}" class="relative space-y-6">
                        @csrf
                        <div class="grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="name" class="block text-sm font-semibold text-mist">Nama lengkap</label>
                                <input id="name" name="name" type="text" value="{{ old('name', auth()->user()->name) }}" required maxlength="120" autocomplete="name" placeholder="Nama sesuai identitas" class="mt-2 block w-full rounded-xl border border-white/15 bg-deep/60 px-4 py-3 text-white placeholder:text-white/35 outline-none transition focus:border-mist focus:ring-2 focus:ring-mist/20">
                                @error('name')<p class="mt-1 text-sm text-red-300">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="email" class="block text-sm font-semibold text-mist">Email (dari akun login)</label>
                                <input id="email" type="email" value="{{ auth()->user()->email }}" readonly class="mt-2 block w-full cursor-not-allowed rounded-xl border border-white/10 bg-deep/30 px-4 py-3 text-white/60 outline-none">
                                @error('email')<p class="mt-1 text-sm text-red-300">{{ $message }}</p>@enderror
                            </div>
                        </div>

                        <div class="grid gap-4 border-t border-white/10 pt-5 sm:grid-cols-2">
                        <div>
                            <label for="phone" class="block text-sm font-semibold text-mist">Nomor telepon</label>
                            <input id="phone" name="phone" type="tel" value="{{ old('phone') }}" required maxlength="30" autocomplete="tel" placeholder="08xxxxxxxxxx" class="mt-2 block w-full rounded-xl border border-white/15 bg-deep/60 px-4 py-3 text-white placeholder:text-white/35 outline-none transition focus:border-mist focus:ring-2 focus:ring-mist/20">
                            @error('phone')<p class="mt-1 text-sm text-red-300">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="gender" class="block text-sm font-semibold text-mist">Jenis kelamin</label>
                            <select id="gender" name="gender" required class="mt-2 block w-full appearance-none rounded-xl border border-white/15 bg-deep/60 px-4 py-3 text-white outline-none transition focus:border-mist focus:ring-2 focus:ring-mist/20">
                                <option value="" class="bg-deep" disabled @selected(old('gender') === null)>Pilih jenis kelamin</option>
                                <option value="male" class="bg-deep" @selected(old('gender') === 'male')>Laki-laki</option>
                                <option value="female" class="bg-deep" @selected(old('gender') === 'female')>Perempuan</option>
                                <option value="other" class="bg-deep" @selected(old('gender') === 'other')>Other</option>
                            </select>
                            @error('gender')<p class="mt-1 text-sm text-red-300">{{ $message }}</p>@enderror
                        </div>
                        <div id="gender-other-wrapper" class="{{ old('gender') === 'other' ? '' : 'hidden' }} sm:col-span-2">
                            <label for="gender_other" class="block text-sm font-semibold text-mist">Sebutkan jenis kelamin</label>
                            <input id="gender_other" name="gender_other" type="text" value="{{ old('gender_other') }}" maxlength="80" placeholder="Tulis jawabanmu" class="mt-2 block w-full rounded-xl border border-white/15 bg-deep/60 px-4 py-3 text-white placeholder:text-white/35 outline-none transition focus:border-mist focus:ring-2 focus:ring-mist/20">
                            @error('gender_other')<p class="mt-1 text-sm text-red-300">{{ $message }}</p>@enderror
                        </div>
                        </div>

                        <fieldset class="border-t border-white/10 pt-5">
                            <legend class="text-sm font-semibold text-mist">Pilih jadwal yang ingin kamu ikuti</legend>
                            <p class="mt-1 text-sm text-white/55">Kamu bisa memilih lebih dari satu kegiatan.</p>
                            <div class="mt-4 grid gap-3 sm:grid-cols-2">
                                @foreach ($event['schedules'] as $value => $schedule)
                                    @php($remaining = $slots->has($value) ? $slots[$value]->remaining() : null)
                                    <label data-slot-card="{{ $value }}" class="group flex cursor-pointer items-start gap-3 rounded-2xl border border-white/15 bg-deep/45 p-4 transition hover:-translate-y-0.5 hover:border-mist/70 hover:bg-tide/50 has-[:checked]:border-sun has-[:checked]:bg-tide/70 has-[:disabled]:cursor-not-allowed has-[:disabled]:opacity-50 has-[:disabled]:hover:translate-y-0">
                                        <input type="checkbox" name="schedule[]" value="{{ $value }}" data-slot-input @checked(in_array($value, old('schedule', []), true)) @disabled($remaining === 0) class="mt-1 accent-sun">
                                        <span class="flex-1"><strong class="block text-sm text-mist">{{ $schedule['day'] }} · {{ $schedule['time'] }}</strong><span class="mt-1 block text-sm text-white/55 transition group-hover:text-white/75">{{ $schedule['title'] }}</span>
                                            @if ($remaining !== null)
                                                <span data-slot-remaining="{{ $value }}" class="mt-2 inline-flex rounded-full px-2.5 py-0.5 text-xs font-bold {{ $remaining === 0 ? 'bg-red-400/20 text-red-200' : ($remaining <= 5 ? 'bg-sun/20 text-sun' : 'bg-mist/15 text-mist') }}">{{ $remaining === 0 ? 'Penuh' : "Sisa {$remaining} slot" }}</span>
                                            @endif
                                        </span>
                                    </label>
                                @endforeach
                            </div>
                            @error('schedule')<p class="mt-1 text-sm text-red-300">{{ $message }}</p>@enderror
                            @error('schedule.*')<p class="mt-1 text-sm text-red-300">{{ $message }}</p>@enderror
                        </fieldset>

                        <div>
                            <label for="notes" class="block text-sm font-semibold text-mist">Catatan <span class="font-normal text-white/40">(opsional)</span></label>
                            <textarea id="notes" name="notes" rows="3" maxlength="1000" placeholder="Ada kebutuhan khusus atau pesan untuk panitia?" class="mt-2 block w-full rounded-xl border border-white/15 bg-deep/60 px-4 py-3 text-white placeholder:text-white/35 outline-none transition focus:border-mist focus:ring-2 focus:ring-mist/20">{{ old('notes') }}</textarea>
                            @error('notes')<p class="mt-1 text-sm text-red-300">{{ $message }}</p>@enderror
                        </div>

                        <label class="flex items-start gap-3 text-sm text-white/65">
                            <input type="checkbox" name="agree" value="1" @checked(old('agree')) required class="mt-1 accent-sun">
                            <span>Saya menyatakan data yang diisi benar dan menyetujui data ini digunakan untuk pendaftaran acara.</span>
                        </label>
                        @error('agree')<p class="-mt-3 text-sm text-red-300">{{ $message }}</p>@enderror

                        <button type="submit" class="w-full rounded-full bg-sun px-6 py-3.5 font-bold text-deep shadow-lg shadow-sun/20 transition hover:-translate-y-1 hover:bg-sun-soft">Kirim pendaftaran <span aria-hidden="true">→</span></button>
                    </form>
                    @endif
                </div>
            </div>
        </main>

        <footer class="bg-deep px-6 py-8 text-center text-sm text-white/55"><p>© {{ date('Y') }} Ikanpausikanpindang · Laut Bercerita 2027 · <a href="{{ route('privacy') }}" class="underline decoration-white/30 underline-offset-4 transition hover:text-mist">Kebijakan privasi</a></p></footer>
        <script>
            document.getElementById('gender')?.addEventListener('change', (event) => {
                const wrapper = document.getElementById('gender-other-wrapper');
                const input = document.getElementById('gender_other');
                const isOther = event.target.value === 'other';

                wrapper?.classList.toggle('hidden', !isOther);
                if (input) {
                    input.required = isOther;
                    if (!isOther) {
                        input.value = '';
                    }
                }
            });
        </script>
    </body>
</html>
