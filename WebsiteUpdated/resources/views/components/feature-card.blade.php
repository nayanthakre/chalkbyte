@props([
    'title' => '',
    'subtitle' => null,
    'icon' => null,
    'layout' => 'horizontal', // horizontal (for About), compact (for Why Choose Us)
])

<div {{ $attributes->merge(['class' => 'bg-white rounded-[22px] border border-[#DFEAFF] p-5 sm:p-6 shadow-soft-card hover:shadow-soft-hover hover:border-[#1479FF]/40 transition-all duration-300 transform hover:-translate-y-1']) }}>
    @if($layout === 'compact')
        {{-- Why Choose Us 4-card style --}}
        <div class="flex flex-col items-center text-center space-y-3">
            <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-full flex items-center justify-center text-white shadow-md transform group-hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #1479FF, #0063ED);">
                @if($icon)
                    {{ $icon }}
                @endif
            </div>
            <div>
                <h4 class="text-sm sm:text-base font-bold text-[#0B1745] tracking-tight">{{ $title }}</h4>
                @if($subtitle)
                    <p class="text-xs sm:text-[13px] text-[#52658F] mt-1">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
    @else
        {{-- About Us 3-card style (icon left, text right) --}}
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0 text-[#0866F5] bg-[#EFF6FF] border border-[#DFEAFF]">
                @if($icon)
                    {{ $icon }}
                @endif
            </div>
            <div>
                <h4 class="text-base font-bold text-[#0B1745] tracking-tight leading-snug">{{ $title }}</h4>
                @if($subtitle)
                    <p class="text-xs sm:text-sm text-[#52658F] mt-0.5 leading-snug">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
    @endif
</div>
