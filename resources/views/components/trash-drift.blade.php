@props(['level' => 1])

@php
    $shapes = [
        'bottle' => 'M20 2h8v6l3 5v31a3 3 0 0 1-3 3H20a3 3 0 0 1-3-3V13l3-5z',
        'can' => 'M14 8h20l1 4v28l-2 4H15l-2-4V12z',
        'bag' => 'M12 16h24l2 28H10zM17 16c0-9 14-9 14 0h-3c0-5-8-5-8 0z',
        'tire' => 'M24 4a20 20 0 1 0 0 40 20 20 0 0 0 0-40zm0 12a8 8 0 1 1 0 16 8 8 0 0 1 0-16z',
        'sandal' => 'M14 4c6-2 14-2 18 2 4 5 2 12 0 18-1 6 0 14-4 18-5 4-13 3-15-3-2-6 0-10 0-16S10 8 14 4z',
    ];

    // Makin dalam, makin banyak sampah yang mengendap.
    $sets = [
        1 => [
            ['bottle', '8%', '12%', 'w-14', -18, 26, 0, '.10'],
            ['bag', '84%', '70%', 'w-20', 12, 32, -9, '.09'],
            ['can', '62%', '18%', 'w-12', 28, 24, -4, '.08'],
        ],
        2 => [
            ['bottle', '6%', '20%', 'w-16', 24, 28, 0, '.12'],
            ['tire', '88%', '8%', 'w-28', 0, 36, -12, '.10'],
            ['bag', '72%', '78%', 'w-24', -14, 30, -6, '.11'],
            ['sandal', '30%', '88%', 'w-16', 40, 26, -15, '.10'],
            ['can', '50%', '4%', 'w-12', -32, 22, -3, '.09'],
        ],
        3 => [
            ['tire', '4%', '30%', 'w-32', 10, 40, -8, '.12'],
            ['bottle', '90%', '16%', 'w-16', -26, 28, 0, '.13'],
            ['bag', '22%', '78%', 'w-28', 8, 34, -14, '.12'],
            ['sandal', '76%', '62%', 'w-20', -38, 30, -5, '.11'],
            ['can', '48%', '10%', 'w-14', 34, 24, -10, '.10'],
            ['bag', '60%', '44%', 'w-16', 20, 38, -20, '.08'],
            ['bottle', '36%', '58%', 'w-12', -50, 27, -2, '.09'],
        ],
    ];
@endphp

<div {{ $attributes->class('pointer-events-none absolute inset-0 overflow-hidden') }} data-trash-drift aria-hidden="true">
    @foreach ($sets[$level] ?? $sets[1] as [$shape, $left, $top, $width, $tilt, $duration, $delay, $opacity])
        <svg class="trash absolute {{ $width }} text-mist" style="left: {{ $left }}; top: {{ $top }}; opacity: {{ round((float) $opacity * 1.9, 2) }}; --tilt: {{ $tilt }}deg; --spin: {{ $loop->odd ? 14 : -14 }}deg; --dx: {{ $loop->odd ? 18 : -18 }}px; --dy: {{ $loop->odd ? -22 : 22 }}px; --dur: {{ $duration }}s; --delay: {{ $delay }}s;" viewBox="0 0 48 48" fill="currentColor" fill-rule="evenodd">
            <path d="{{ $shapes[$shape] }}"/>
        </svg>
    @endforeach
</div>
