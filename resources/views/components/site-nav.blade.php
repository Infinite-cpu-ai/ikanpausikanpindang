@props(['overlay' => false])

<header {{ $attributes->class([
    'z-30 border-b border-white/10 bg-[#031c35]/30 backdrop-blur-md',
    'absolute inset-x-0 top-0' => $overlay,
    'relative' => ! $overlay,
]) }}>
    <nav class="mx-auto flex max-w-7xl items-center justify-between px-6 py-5 lg:px-8" aria-label="Navigasi utama">
        <a href="{{ route('home') }}" class="flex items-center gap-3 font-serif text-xl font-bold tracking-tight">
            <img src="{{ asset('images/ikanpausikanpindang-mascot.jpeg') }}" alt="Maskot Ikanpausikanpindang" class="h-11 w-11 rounded-full border border-[#63d8f2]/60 object-cover">
            <span>ikanpaus<span class="text-[#63d8f2]">ikanpindang</span></span>
        </a>
        <div class="flex items-center gap-6 text-sm font-semibold text-white/75">
            <a href="{{ route('home') }}#acara" class="hidden transition hover:text-[#63d8f2] sm:block">Tentang acara</a>
            <a href="{{ route('home') }}#jadwal" class="hidden transition hover:text-[#63d8f2] sm:block">Jadwal</a>
            @auth
                @if (auth()->user()->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="transition hover:text-[#63d8f2]">Panitia</a>
                @endif
                <a href="{{ route('registrations.mine') }}" class="rounded-full bg-[#f7c95c] px-4 py-2 text-[#032744] transition hover:bg-[#ffe18d]">Tiket saya</a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="transition hover:text-[#63d8f2]">Keluar</button>
                </form>
            @else
                <a href="{{ route('registrations.create') }}" class="rounded-full bg-[#f7c95c] px-4 py-2 text-[#032744] transition hover:bg-[#ffe18d]">Daftar</a>
            @endauth
        </div>
    </nav>
</header>
