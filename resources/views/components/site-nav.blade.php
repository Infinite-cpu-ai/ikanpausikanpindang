@props(['overlay' => false])

<header {{ $attributes->class([
    'z-30 border-b border-white/10 bg-deep/30 backdrop-blur-md',
    'absolute inset-x-0 top-0' => $overlay,
    'relative' => ! $overlay,
]) }}>
    <nav class="mx-auto flex max-w-7xl items-center justify-between gap-4 px-4 py-4 sm:px-6 sm:py-5 lg:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex min-w-0 shrink items-center gap-2.5 font-serif text-base font-bold tracking-tight sm:gap-3 sm:text-xl">
            <img src="{{ asset('images/ikanpausikanpindang-mascot.jpeg') }}" alt="Maskot Ikanpausikanpindang" class="h-9 w-9 shrink-0 sm:h-11 sm:w-11 rounded-full border border-mist/60 object-cover">
            <span class="truncate">ikanpaus<span class="text-mist">ikanpindang</span></span>
        </a>
        <div class="flex shrink-0 items-center gap-3 whitespace-nowrap text-sm font-semibold text-white/75 sm:gap-5 lg:gap-6">
            <a href="{{ route('home') }}#acara" class="hidden transition hover:text-mist lg:block">Tentang acara</a>
            <a href="{{ route('home') }}#jadwal" class="hidden transition hover:text-mist lg:block">Jadwal</a>
            <a href="{{ route('realtime') }}" class="hidden transition hover:text-mist lg:block">Realtime</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="transition hover:text-mist">Panitia</a>
                @endif
                <a href="{{ route('registrations.mine') }}" class="rounded-full bg-sun px-3.5 py-2 text-deep transition hover:bg-sun-soft sm:px-4">Tiket saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="transition hover:text-mist">Keluar</button>
                </form>
            @else
                <a href="{{ route('registrations.create') }}" class="rounded-full bg-sun px-4 py-2 text-deep transition hover:bg-sun-soft">Daftar</a>
            @endauth
        </div>
    </nav>
</header>
