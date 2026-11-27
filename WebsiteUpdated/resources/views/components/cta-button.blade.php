@props([
    'href' => null,
    'icon' => 'arrow',
    'size' => 'default', // default, sm, lg
])

@php
$sizeClasses = [
    'sm' => 'px-5 py-2.5 text-sm',
    'default' => 'px-7 py-3.5 text-base',
    'lg' => 'px-8 sm:px-9 py-4 text-lg',
][$size] ?? 'px-7 py-3.5 text-base';

$baseClasses = 'inline-flex items-center justify-center gap-2.5 rounded-full text-white font-semibold tracking-wide transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-button-glow active:translate-y-0 select-none';
$gradientStyle = 'background: linear-gradient(135deg, #1479FF, #0063ED); box-shadow: 0 10px 25px -4px rgba(20, 121, 255, 0.45);';
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => "$baseClasses $sizeClasses"]) }} style="{{ $gradientStyle }}">
        <span>{{ $slot }}</span>
        @if($icon === 'arrow')
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
            </svg>
        @endif
    </a>
@else
    <button {{ $attributes->merge(['type' => 'submit', 'class' => "$baseClasses $sizeClasses"]) }} style="{{ $gradientStyle }}">
        <span>{{ $slot }}</span>
        @if($icon === 'arrow')
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
            </svg>
        @endif
    </button>
@endif
