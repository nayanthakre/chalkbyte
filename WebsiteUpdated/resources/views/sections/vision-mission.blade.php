@props([
    'visionMission' => null,
])

<section id="vision-mission" class="relative flex-1 min-h-0 w-full flex flex-col justify-start md:justify-center overflow-visible md:overflow-hidden text-white bg-transparent select-none">
    <div class="vm-hero-container">
        
        {{-- Section Header (Centered) --}}
        <div class="vm-header-wrap">
            {{-- Pill Badge: Target/Compass + Our Core Pillars --}}
            <div>
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/40 bg-white/10 backdrop-blur-md text-white text-xs sm:text-[13px] font-bold tracking-wide shadow-sm">
                    <span class="text-sm">🎯</span>
                    <span>{{ $visionMission->badge_title ?? 'Our Core Pillars' }}</span>
                </span>
            </div>

            {{-- Main Heading: Dynamic from Admin Panel --}}
            <h1 class="vm-hero-title text-3xl min-[360px]:text-[34px] sm:text-4xl md:text-5xl lg:text-[54px] xl:text-[58px] font-black text-white tracking-tight leading-[1.12]">
                @php
                    $vmHeading = $visionMission?->heading;
                    if (!empty($vmHeading)) {
                        if (!str_contains($vmHeading, '<span')) {
                            $words = preg_split('/\s+/', trim($vmHeading));
                            $highlightCount = count($words) >= 4 ? 2 : (count($words) >= 2 ? 1 : 0);
                            if ($highlightCount > 0) {
                                $tail = implode(' ', array_slice($words, -$highlightCount));
                                $head = implode(' ', array_slice($words, 0, count($words) - $highlightCount));
                                $vmHeading = e($head) . ' <span class="text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]">' . e($tail) . '</span>';
                            } else {
                                $vmHeading = e($vmHeading);
                            }
                        }
                    } else {
                        $vmHeading = 'Driven by <span class="text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]">Vision.</span> Powered by Our <span class="text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]">Mission.</span>';
                    }
                @endphp
                {!! $vmHeading !!}
            </h1>

            {{-- Description Text --}}
            <p class="vm-hero-desc text-[13px] min-[360px]:text-[14px] min-[390px]:text-[15px] sm:text-base md:text-lg lg:text-[18px] text-white/95 font-normal leading-relaxed max-w-2xl mx-auto">
                {{ $visionMission->subheading ?? 'Our foundational philosophy centers on bridging skill gaps and enabling transformative career opportunities for all.' }}
            </p>
        </div>

        {{-- Two Glassmorphic Cards: Our Vision & Our Mission --}}
        <div class="vm-cards-grid">
            
            {{-- Card 1: Our Vision --}}
            <div class="vm-card group">
                {{-- Card Header: Icon + Title & Subtitle --}}
                <div class="vm-card-header">
                    @php
                        $vIcon = (!empty($visionMission?->vision_image) && file_exists(public_path($visionMission->vision_image)))
                            ? asset($visionMission->vision_image)
                            : asset('images/vm_eye_icon_perfect.png');
                    @endphp
                    <div class="vm-card-icon-wrap">
                        <img src="{{ $vIcon }}?v={{ time() }}" alt="Vision Eye Icon" class="w-full h-full object-contain">
                    </div>
                    <div class="vm-card-titles">
                        <h3 class="vm-card-title">
                            {{ $visionMission->vision_title ?? 'Our Vision' }}
                        </h3>
                        <p class="vm-card-subtitle">
                            {{ $visionMission->vision_subtitle ?? 'Where we are guiding the future' }}
                        </p>
                    </div>
                </div>

                {{-- Card Description --}}
                <p class="vm-card-desc">
                    {{ $visionMission->vision_description ?? 'To be the world’s most trusted and transformative educational platform, empowering every learner regardless of geography to unlock economic opportunity through high-impact skills.' }}
                </p>

                {{-- Checklist with Glowing Blue Checkmarks --}}
                <div class="vm-checklist">
                    @php
                        $visionPoints = is_array($visionMission?->vision_points) 
                            ? $visionMission->vision_points 
                            : [
                                'Global accessibility without geographic barriers',
                                'Lifelong upskilling pathways',
                                'Fostering diverse tech talent',
                            ];
                    @endphp
                    @foreach($visionPoints as $point)
                        <div class="vm-point-item">
                            <div class="vm-point-icon">
                                <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span class="vm-point-text">
                                {{ $point }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

            {{-- Card 2: Our Mission --}}
            <div class="vm-card group">
                {{-- Card Header: Icon + Title & Subtitle --}}
                <div class="vm-card-header">
                    @php
                        $mIcon = (!empty($visionMission?->mission_image) && file_exists(public_path($visionMission->mission_image)))
                            ? asset($visionMission->mission_image)
                            : asset('images/vm_target_icon_perfect.png');
                    @endphp
                    <div class="vm-card-icon-wrap">
                        <img src="{{ $mIcon }}?v={{ time() }}" alt="Mission Target Icon" class="w-full h-full object-contain">
                    </div>
                    <div class="vm-card-titles">
                        <h3 class="vm-card-title">
                            {{ $visionMission->mission_title ?? 'Our Mission' }}
                        </h3>
                        <p class="vm-card-subtitle">
                            {{ $visionMission->mission_subtitle ?? 'How we deliver value every day' }}
                        </p>
                    </div>
                </div>

                {{-- Card Description --}}
                <p class="vm-card-desc">
                    {{ $visionMission->mission_description ?? 'To deliver rigorous, accessible, and outcome-oriented education by combining top-tier industry practitioners with cutting-edge learning technologies and compassionate student support.' }}
                </p>

                {{-- Checklist with Glowing Blue Checkmarks --}}
                <div class="vm-checklist">
                    @php
                        $missionPoints = is_array($visionMission?->mission_points) 
                            ? $visionMission->mission_points 
                            : [
                                'Curriculum co-created with high-growth employers',
                                'Zero-compromise instructional quality and practical rigor',
                                'Guaranteed portfolio development with demonstrable code',
                            ];
                    @endphp
                    @foreach($missionPoints as $point)
                        <div class="vm-point-item">
                            <div class="vm-point-icon">
                                <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span class="vm-point-text">
                                {{ $point }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>

        </div>

    </div>
</section>
