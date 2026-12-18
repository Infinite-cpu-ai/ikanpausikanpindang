@php
    $whale = 'M44 58C30 50 18 34 4 28c8 16 10 24 18 30-8 8-10 18-16 34 16-8 30-16 42-22 32 14 82 22 128 14 30-6 52-18 60-26-4-18-36-36-86-40-40-4-80 16-106 40ZM150 78c0 14-12 24-26 26 6-10 8-18 10-24Z';
    $fish = 'M76 18C66 6 46 2 28 8c-8 3-14 7-18 10L2 8l2 10-2 10 8-10c4 3 10 7 18 10 18 6 38 2 48-10Z';

    $swimmers = [
        ['shape' => 'whale', 'top' => '18%', 'width' => 'w-72 sm:w-[34rem]', 'duration' => 95, 'delay' => -30, 'opacity' => 'opacity-[.10]', 'reverse' => false, 'rest' => '12vw'],
        ['shape' => 'whale', 'top' => '68%', 'width' => 'w-40 sm:w-72', 'duration' => 70, 'delay' => -48, 'opacity' => 'opacity-[.08]', 'reverse' => true, 'rest' => '55vw'],
        ['shape' => 'fish', 'top' => '8%', 'width' => 'w-10 sm:w-14', 'duration' => 34, 'delay' => -6, 'opacity' => 'opacity-[.16]', 'reverse' => true, 'rest' => '70vw'],
        ['shape' => 'fish', 'top' => '9.5%', 'width' => 'w-8 sm:w-11', 'duration' => 36, 'delay' => -9, 'opacity' => 'opacity-[.13]', 'reverse' => true, 'rest' => '78vw'],
        ['shape' => 'fish', 'top' => '7%', 'width' => 'w-7 sm:w-9', 'duration' => 38, 'delay' => -12, 'opacity' => 'opacity-[.12]', 'reverse' => true, 'rest' => '85vw'],
        ['shape' => 'fish', 'top' => '42%', 'width' => 'w-10 sm:w-14', 'duration' => 30, 'delay' => -4, 'opacity' => 'opacity-[.15]', 'reverse' => false, 'rest' => '30vw'],
        ['shape' => 'fish', 'top' => '44%', 'width' => 'w-8 sm:w-11', 'duration' => 32, 'delay' => -1, 'opacity' => 'opacity-[.12]', 'reverse' => false, 'rest' => '22vw'],
        ['shape' => 'fish', 'top' => '86%', 'width' => 'w-9 sm:w-12', 'duration' => 40, 'delay' => -20, 'opacity' => 'opacity-[.14]', 'reverse' => true, 'rest' => '40vw'],
    ];
@endphp

<div data-sea-life class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true">
    @foreach ($swimmers as $swimmer)
        <div class="swim {{ $swimmer['reverse'] ? 'swim-reverse' : '' }} absolute left-0 {{ $swimmer['width'] }} {{ $swimmer['opacity'] }} text-[#8deaff]"
             style="top: {{ $swimmer['top'] }}; --swim-duration: {{ $swimmer['duration'] }}s; --swim-delay: {{ $swimmer['delay'] }}s; --rest-x: {{ $swimmer['rest'] }};">
            <div @class(['-scale-x-100' => $swimmer['reverse']])>
                @if ($swimmer['shape'] === 'whale')
                    <svg class="swim-bob h-auto w-full" style="--bob-duration: {{ 8 + $loop->index }}s" viewBox="0 0 240 110" fill="currentColor"><path d="{{ $whale }}"/></svg>
                @else
                    <svg class="swim-bob h-auto w-full" style="--bob-duration: {{ 4 + $loop->index % 3 }}s" viewBox="0 0 80 36" fill="currentColor"><path d="{{ $fish }}"/></svg>
                @endif
            </div>
        </div>
    @endforeach
</div>
