<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="Kebijakan privasi pendaftaran {{ $event['name'] }} bersama Ikanpausikanpindang.">
        <title>Kebijakan Privasi - {{ config('app.name', 'Ikanpausikanpindang') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-[#021426] text-white antialiased">
        <x-site-nav />

        <main class="mx-auto max-w-3xl px-6 py-14">
            <p class="text-sm font-bold uppercase tracking-[0.25em] text-[#63d8f2]">Privasi</p>
            <h1 class="mt-3 font-serif text-4xl font-bold leading-tight sm:text-5xl">Kebijakan Privasi</h1>
            <p class="mt-4 text-white/60">Berlaku untuk pendaftaran peserta {{ $event['name'] }}, {{ $event['date_range'] }} di {{ $event['location'] }}.</p>

            <div class="mt-10 space-y-9 text-base leading-7 text-white/80">
                <section>
                    <h2 class="font-serif text-2xl font-bold text-white">Data yang kami kumpulkan</h2>
                    <ul class="mt-3 list-inside list-disc space-y-1">
                        <li>Alamat email dan nama dari akun yang kamu pakai untuk masuk (email atau Google).</li>
                        <li>Data yang kamu isi di formulir: nama lengkap, nomor telepon, jenis kelamin, pilihan jadwal kegiatan, dan catatan (opsional).</li>
                        <li>Kode tiket yang dibuat saat kamu mendaftar, dan waktu check-in di lokasi acara.</li>
                    </ul>
                    <p class="mt-3">Kami tidak menerima kata sandi akunmu. Saat masuk dengan Google, kami hanya menerima alamat email dan nama yang dibagikan Google.</p>
                </section>

                <section>
                    <h2 class="font-serif text-2xl font-bold text-white">Untuk apa data dipakai</h2>
                    <ul class="mt-3 list-inside list-disc space-y-1">
                        <li>Memproses pendaftaran dan mengelola kuota kegiatan.</li>
                        <li>Mengirim email konfirmasi dan tiket.</li>
                        <li>Memverifikasi kehadiranmu saat registrasi ulang.</li>
                        <li>Menghubungimu bila ada perubahan atau informasi penting tentang acara.</li>
                    </ul>
                    <p class="mt-3">Data tidak dijual dan tidak dipakai untuk iklan.</p>
                </section>

                <section>
                    <h2 class="font-serif text-2xl font-bold text-white">Di mana data disimpan</h2>
                    <p class="mt-3">Data pendaftaran dan akun disimpan di layanan basis data Supabase. Proses masuk memakai Supabase Auth dan, bila kamu memilihnya, Google Sign-In. Email konfirmasi dikirim lewat penyedia layanan email kami. Pihak-pihak ini hanya memproses data untuk menjalankan layanan tersebut.</p>
                </section>

                <section>
                    <h2 class="font-serif text-2xl font-bold text-white">Siapa yang bisa melihat datamu</h2>
                    <p class="mt-3">Hanya kamu dan panitia yang bertugas mengelola pendaftaran dan check-in. Peserta lain hanya melihat jumlah sisa slot per kegiatan, bukan data pribadi siapa pun.</p>
                </section>

                <section>
                    <h2 class="font-serif text-2xl font-bold text-white">Berapa lama data disimpan</h2>
                    <p class="mt-3">Selama diperlukan untuk penyelenggaraan acara dan keperluan administrasi sesudahnya. Kamu bisa membatalkan pendaftaran kapan saja dari halaman tiketmu, dan slotnya akan dikembalikan.</p>
                </section>

                <section>
                    <h2 class="font-serif text-2xl font-bold text-white">Hakmu</h2>
                    <p class="mt-3">Kamu dapat meminta salinan, perbaikan, atau penghapusan datamu dengan menghubungi kami di <a href="mailto:{{ config('mail.from.address') }}" class="text-[#63d8f2] underline underline-offset-4">{{ config('mail.from.address') }}</a>.</p>
                </section>

                <section>
                    <h2 class="font-serif text-2xl font-bold text-white">Perubahan kebijakan</h2>
                    <p class="mt-3">Kebijakan ini dapat diperbarui. Versi terbaru selalu tersedia di halaman ini.</p>
                </section>
            </div>
        </main>

        <footer class="bg-[#031c35] px-6 py-8 text-center text-sm text-white/55"><p>© {{ date('Y') }} Ikanpausikanpindang · Laut Bercerita 2027</p></footer>
    </body>
</html>
