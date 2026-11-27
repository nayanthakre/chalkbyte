@props([
    'variant' => 'blue', // green-dot, blue-dot, star, airplane, question, target
    'icon' => null,
])

<span {{ $attributes->merge(['class' => 'inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#EFF6FF] text-[#0866F5] text-xs sm:text-[13px] font-bold tracking-wider uppercase border border-[#DFEAFF] shadow-xs select-none']) }}>
    @if($variant === 'green-dot')
        <span class="w-2.5 h-2.5 rounded-full bg-[#16C784] animate-pulse"></span>
    @elseif($variant === 'blue-dot')
        <span class="w-2.5 h-2.5 rounded-full bg-[#0866F5]"></span>
    @elseif($variant === 'star')
        <svg class="w-3.5 h-3.5 text-[#0866F5] fill-current" viewBox="0 0 24 24">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
        </svg>
    @elseif($variant === 'airplane')
        <svg class="w-3.5 h-3.5 text-[#0866F5]" fill="currentColor" viewBox="0 0 24 24">
            <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
        </svg>
    @elseif($variant === 'question')
        <svg class="w-3.5 h-3.5 text-[#0866F5]" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
    @elseif($variant === 'target')
        <span class="text-sm">🎯</span>
    @elseif($icon)
        {{ $icon }}
    @endif

    <span>{{ $slot }}</span>
</span>
