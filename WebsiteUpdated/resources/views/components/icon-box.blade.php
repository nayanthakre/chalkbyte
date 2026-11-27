@props([
    'shape' => 'rounded-square', // rounded-square, circle
    'size' => 'md', // sm, md, lg, xl
    'gradient' => 'blue', // blue, subtle, light
])

@php
$sizeClasses = [
    'sm' => 'w-10 h-10 rounded-xl',
    'md' => 'w-13 h-13 sm:w-14 sm:h-14 rounded-2xl',
    'lg' => 'w-15 h-15 sm:w-16 sm:h-16 rounded-[20px]',
    'xl' => 'w-22 h-22 rounded-[24px]',
][$size] ?? 'w-13 h-13 sm:w-14 sm:h-14 rounded-2xl';

if ($shape === 'circle') {
    $shapeClass = 'rounded-full';
} else {
    $shapeClass = '';
}

$bgStyles = [
    'blue' => 'background: linear-gradient(135deg, #4CA0FF, #0759ED); color: #ffffff; box-shadow: 0 10px 20px -3px rgba(7, 89, 237, 0.35);',
    'subtle' => 'background: #EFF6FF; color: #0866F5; border: 1px solid #DFEAFF;',
    'solid-blue' => 'background: #0866F5; color: #ffffff;',
][$gradient] ?? 'background: linear-gradient(135deg, #4CA0FF, #0759ED); color: #ffffff;';
@endphp

<div {{ $attributes->merge(['class' => "flex items-center justify-center flex-shrink-0 transition-transform duration-300 hover:scale-105 $sizeClasses $shapeClass"]) }} style="{{ $bgStyles }}">
    {{ $slot }}
</div>
