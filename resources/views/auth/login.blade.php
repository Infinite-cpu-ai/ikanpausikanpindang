<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        <title>Masuk - {{ config('app.name', 'Ikanpausikanpindang') }}</title>
        @vite(['resources/css/app.css', 'resources/js/app.js', 'resources/js/login.js'])
    </head>
    <body class="min-h-screen overflow-x-hidden bg-[#021426] text-white antialiased">
        <main class="relative isolate flex min-h-screen items-center justify-center overflow-hidden px-6 py-14">
            <div class="absolute inset-0 bg-[radial-gradient(circle_at_10%_0%,#0b86a4_0%,transparent_32%),radial-gradient(circle_at_90%_35%,#075273_0%,transparent_34%),linear-gradient(180deg,#031c35_0%,#06385a_58%,#021426_100%)]"></div>
            <x-sea-life />
            <div class="relative w-full max-w-md rounded-[2rem] border border-white/20 bg-[#082f4d]/80 p-8 shadow-2xl shadow-black/30 backdrop-blur-xl sm:p-10">
                <a href="{{ route('home') }}" class="flex items-center gap-3 font-serif text-lg font-bold tracking-tight">
                    <img src="{{ asset('images/ikanpausikanpindang-mascot.jpeg') }}" alt="Maskot Ikanpausikanpindang" class="h-10 w-10 rounded-full border border-[#63d8f2]/60 object-cover">
                    <span>ikanpaus<span class="text-[#63d8f2]">ikanpindang</span></span>
                </a>
                <h1 data-login-title class="mt-8 font-serif text-3xl font-bold leading-tight">Masuk untuk <span class="text-[#63d8f2]">mendaftar.</span></h1>
                <p data-login-subtitle class="mt-3 text-sm leading-6 text-white/65">Masuk dengan email dan password untuk mengamankan tiket {{ $event['name'] }}.</p>

                <form data-login-form class="mt-7 space-y-4" novalidate>
                    <div data-register-only class="hidden">
                        <label for="username" class="block text-sm font-semibold text-[#d9faff]">Username</label>
                        <input id="username" data-login-username type="text" autocomplete="username" minlength="3" maxlength="30" placeholder="namakamu" class="mt-2 block w-full rounded-xl border border-white/15 bg-[#031c35]/60 px-4 py-3 text-white placeholder:text-white/35 outline-none transition focus:border-[#63d8f2] focus:ring-2 focus:ring-[#63d8f2]/20">
                    </div>
                    <div>
                        <label for="email" class="block text-sm font-semibold text-[#d9faff]">Email</label>
                        <input id="email" data-login-email type="email" required autocomplete="email" placeholder="kamu@email.com" class="mt-2 block w-full rounded-xl border border-white/15 bg-[#031c35]/60 px-4 py-3 text-white placeholder:text-white/35 outline-none transition focus:border-[#63d8f2] focus:ring-2 focus:ring-[#63d8f2]/20">
                    </div>
                    <div>
                        <label for="password" class="block text-sm font-semibold text-[#d9faff]">Password</label>
                        <input id="password" data-login-password type="password" required minlength="8" autocomplete="current-password" placeholder="Minimal 8 karakter" class="mt-2 block w-full rounded-xl border border-white/15 bg-[#031c35]/60 px-4 py-3 text-white placeholder:text-white/35 outline-none transition focus:border-[#63d8f2] focus:ring-2 focus:ring-[#63d8f2]/20">
                    </div>
                    <button data-login-submit type="submit" class="w-full rounded-full bg-[#f7c95c] px-6 py-3.5 font-bold text-[#032744] shadow-lg shadow-[#f7c95c]/20 transition hover:bg-[#ffe18d] disabled:cursor-not-allowed disabled:opacity-60">Masuk</button>
                </form>
                <p class="mt-6 mb-4 flex items-center gap-3 text-xs uppercase tracking-widest text-white/40"><span class="h-px flex-1 bg-white/15"></span>atau<span class="h-px flex-1 bg-white/15"></span></p>
                <button data-login-google type="button" class="flex w-full items-center justify-center gap-2.5 rounded-full border border-white/25 bg-white px-5 py-2.5 text-sm font-semibold text-[#1f2937] transition hover:bg-white/90 disabled:cursor-not-allowed disabled:opacity-60">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" aria-hidden="true"><path fill="#4285F4" d="M23.5 12.27c0-.85-.08-1.67-.22-2.45H12v4.64h6.46a5.52 5.52 0 0 1-2.4 3.62v3h3.88c2.27-2.09 3.56-5.17 3.56-8.81Z"/><path fill="#34A853" d="M12 24c3.24 0 5.96-1.07 7.94-2.92l-3.88-3c-1.07.72-2.45 1.15-4.06 1.15-3.12 0-5.77-2.11-6.71-4.95H1.28v3.1A12 12 0 0 0 12 24Z"/><path fill="#FBBC05" d="M5.29 14.28a7.2 7.2 0 0 1 0-4.56v-3.1H1.28a12 12 0 0 0 0 10.76l4.01-3.1Z"/><path fill="#EA4335" d="M12 4.77c1.76 0 3.34.61 4.58 1.8l3.43-3.43C17.95 1.19 15.23 0 12 0A12 12 0 0 0 1.28 6.62l4.01 3.1C6.23 6.88 8.88 4.77 12 4.77Z"/></svg>
                    Masuk dengan Google
                </button>
                <p class="mt-6 text-center text-sm text-white/60">
                    <span data-switch-prompt>Belum punya akun?</span>
                    <button data-login-switch type="button" class="font-bold text-[#63d8f2] underline-offset-4 hover:underline">Daftar</button>
                </p>
                <div data-login-message class="hidden" role="status" aria-live="polite"></div>
            </div>
        </main>
    </body>
</html>
