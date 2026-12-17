@php
    $customSvg = public_path('images/logo.svg');
    $customPng = public_path('images/logo.png');
    $customWebp = public_path('images/logo.webp');
@endphp

<a href="{{ route('home') }}" class="group inline-flex shrink-0 items-center gap-3 focus:outline-none">
    @if (file_exists($customSvg) || file_exists($customPng) || file_exists($customWebp))
        @php
            $logoPath = file_exists($customSvg)
                ? asset('images/logo.svg')
                : (file_exists($customPng) ? asset('images/logo.png') : asset('images/logo.webp'));
        @endphp
        <img src="{{ $logoPath }}" alt="Trysocio — Go Digital, Grow Business" class="h-9 w-auto object-contain brightness-110 drop-shadow-[0_2px_12px_rgba(125,162,240,0.3)] transition-transform duration-300 group-hover:scale-[1.03] sm:h-10">
    @else
        <span class="font-display text-lg font-bold tracking-tight text-white">TRYSOCIO</span>
    @endif
</a>
