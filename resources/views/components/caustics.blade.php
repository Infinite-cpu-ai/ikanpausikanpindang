<div class="pointer-events-none absolute inset-0 overflow-hidden" aria-hidden="true" data-caustics>
    <svg class="caustics absolute -inset-[10%] h-[120%] w-[120%] opacity-30" xmlns="http://www.w3.org/2000/svg" preserveAspectRatio="none">
        <filter id="caustic-light" x="0" y="0" width="100%" height="100%" color-interpolation-filters="sRGB">
            <feTurbulence type="fractalNoise" baseFrequency="0.011 0.017" numOctaves="2" seed="11" result="noise"/>
            <feColorMatrix in="noise" type="matrix" values="0 0 0 0 0.52  0 0 0 0 0.9  0 0 0 0 1  1 0 0 0 0" result="tinted"/>
            <feComponentTransfer in="tinted" result="lines">
                <feFuncA type="table" tableValues="0 0 0 0 0 0 0 1 0 0 0 0 0 0 0 0"/>
            </feComponentTransfer>
            <feGaussianBlur in="lines" stdDeviation="0.8"/>
        </filter>
        <rect width="100%" height="100%" filter="url(#caustic-light)"/>
    </svg>
</div>
