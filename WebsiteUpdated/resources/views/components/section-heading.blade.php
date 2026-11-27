@props([
    'align' => 'center', // center or left
    'badge' => null,
    'badgeVariant' => 'blue',
    'subtitle' => null,
])

<div {{ $attributes->merge(['class' => 'space-y-4 ' . ($align === 'center' ? 'text-center max-w-2xl mx-auto' : 'text-left max-w-xl')]) }}>
    @if($badge)
        <div>
            <x-badge :variant="$badgeVariant">{{ $badge }}</x-badge>
        </div>
    @endif

    <h2 class="text-3xl sm:text-4xl lg:text-[44px] font-extrabold text-[#0B1745] tracking-tight leading-[1.18]">
        {{ $slot }}
    </h2>

    @if($subtitle)
        <p class="text-base sm:text-lg text-[#52658F] font-normal leading-relaxed {{ $align === 'center' ? 'max-w-2xl mx-auto' : '' }}">
            {{ $subtitle }}
        </p>
    @endif
</div>
