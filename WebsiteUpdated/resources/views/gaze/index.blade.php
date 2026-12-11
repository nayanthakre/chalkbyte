<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="page-home-html" style="background: #1074ef; background: radial-gradient(circle at 50% 36%, #1e8eff 0%, #1074ef 36%, #0860de 72%, #054ebf 100%);">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1074ef">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <title>Chalkbyte — Next-Gen Learning Platform</title>
    <meta name="description" content="Your day just got a little easier. Explore interactive learning with Chalkbyte.">

    {{-- Brand Favicon & Tab Title Logo --}}
    <link rel="icon" type="image/svg+xml" href="{{ asset('images/chalkbyte-favicon.svg') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/favicon-32x32.png') }}?v={{ time() }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/favicon-16x16.png') }}?v={{ time() }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/apple-touch-icon.png') }}?v={{ time() }}">
    <link rel="shortcut icon" href="{{ asset('favicon.ico') }}?v={{ time() }}">

    {{-- Typography: Plus Jakarta Sans & Inter --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    {{-- Tailwind & Application Styles --}}
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    {{-- Preload Center-Facing Character Frame for Instant Zero-Delay Paint on Refresh --}}
    <link rel="preload" as="image" href="{{ asset('assets/images/gaze/centre.webp') }}?v=20261211logo1" type="image/webp" fetchpriority="high">

    {{-- Gaze & Hero Page Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('assets/css/gaze.css') }}?v={{ time() }}">
</head>
<body class="page-home overflow-hidden" style="background: #1074ef; background: radial-gradient(circle at 50% 36%, #1e8eff 0%, #1074ef 36%, #0860de 72%, #054ebf 100%);">
    <div class="page-wrapper h-screen max-h-screen h-dvh max-h-dvh flex flex-col justify-between overflow-hidden">
        {{-- =================================================================
             1. Header Navigation Bar (Multi-Page Navigation)
             ================================================================= --}}
        @include('components.site-header')

        {{-- =================================================================
             2. Interactive Character Hero Content (Exact Markup from Chalkbyte)
             ================================================================= --}}
        <main class="flex-1 min-h-0 w-full flex flex-col justify-between overflow-hidden">
            <section id="home" class="relative flex-1 min-h-0 flex flex-col justify-between overflow-hidden select-none" style="touch-action: none; -webkit-tap-highlight-color: transparent;">
                
                <div id="hero-grid-container" class="max-w-[1440px] w-full mx-auto px-4 min-[360px]:px-5 sm:px-8 lg:px-12 relative z-10 flex-1 min-h-0 flex flex-col md:grid md:grid-cols-12 md:items-stretch lg:items-center justify-between gap-1 sm:gap-4 md:gap-2 lg:gap-4 pt-1 sm:pt-4 md:pt-4 lg:pt-2">

                    {{-- Left Column: Typography & Badge --}}
                    <div id="hero-left-col" class="shrink-0 flex flex-col items-start text-left pt-2 min-[360px]:pt-6 min-[414px]:pt-8 md:pt-4 md:pb-0 lg:self-center lg:pb-16 z-20 md:col-span-6 lg:col-span-5 xl:col-span-4">
                        <div class="hero-stagger hero-badge-container mb-2.5 min-[360px]:mb-3.5 sm:mb-4 lg:mb-6" style="opacity: 1;">
                            <span class="inline-flex items-center px-3.5 py-1.5 min-[360px]:px-4.5 min-[360px]:py-1.5 md:px-5 md:py-2 rounded-full border border-white/40 bg-white/10 backdrop-blur-sm text-white text-[11px] min-[360px]:text-[12px] min-[414px]:text-[13px] sm:text-[13px] md:text-[15px] font-semibold tracking-wide shadow-sm">
                                <span>{{ $hero->badge_text ?? 'NEXT-GEN LEARNING PLATFORM' }}</span>
                            </span>
                        </div>

                        @php
                            $heroHeading = $hero->heading ?? "YOUR DAY JUST\nGOT A LITTLE\nEASIER.";
                            if (str_contains($heroHeading, '<span') || str_contains($heroHeading, '<br')) {
                                $formattedHeadline = $heroHeading;
                            } else {
                                $lines = explode("\n", str_replace(["\r\n", "\r"], "\n", $heroHeading));
                                if (count($lines) === 1) {
                                    $words = explode(' ', trim($heroHeading));
                                    if (count($words) >= 4) {
                                        $lastWord = array_pop($words);
                                        $mid = (int) ceil(count($words) / 2);
                                        $line1 = implode(' ', array_slice($words, 0, $mid));
                                        $line2 = implode(' ', array_slice($words, $mid));
                                        $formattedHeadline = '<span class="hero-title-line">' . e($line1) . '</span><span class="hero-title-line">' . e($line2) . '</span><span class="hero-title-easier">' . e($lastWord) . '</span>';
                                    } else {
                                        $formattedHeadline = '<span class="hero-title-easier">' . e($heroHeading) . '</span>';
                                    }
                                } else {
                                    $lastLine = array_pop($lines);
                                    $formattedHeadline = '';
                                    foreach ($lines as $line) {
                                        if (trim($line) !== '') {
                                            $formattedHeadline .= '<span class="hero-title-line">' . e($line) . '</span>';
                                        }
                                    }
                                    $formattedHeadline .= '<span class="hero-title-easier">' . e($lastLine) . '</span>';
                                }
                            }
                        @endphp
                        <h1 class="hero-stagger uppercase font-extrabold tracking-tight" style="opacity: 1;">
                            {!! $formattedHeadline !!}
                        </h1>
                    </div>

                    {{-- Center Column: Interactive Character Boy (Gaze Tracking) --}}
                    <div id="hero-center-col" class="hero-center-col-wrap flex items-end justify-center pointer-events-none">
                        <div id="hero-boy-stage" class="stage select-none cursor-default will-change-transform flex items-end justify-center pointer-events-auto"
                             data-frames='{
                                 "centre": "{{ asset("assets/images/gaze/centre.webp") }}?v=20261211logo1",
                                 "right": "{{ asset("assets/images/gaze/right.webp") }}?v=20261211logo1",
                                 "left": "{{ asset("assets/images/gaze/left.webp") }}?v=20261211logo1",
                                 "down": "{{ asset("assets/images/gaze/down.webp") }}?v=20261211logo1",
                                 "downStraight": "{{ asset("assets/images/gaze/downStraight.webp") }}?v=20261211logo1",
                                 "lowerRight": "{{ asset("assets/images/gaze/lowerRight.webp") }}?v=20261211logo1",
                                 "lowerLeft": "{{ asset("assets/images/gaze/lowerLeft.webp") }}?v=20261211logo1",
                                 "up": "{{ asset("assets/images/gaze/up.webp") }}?v=20261211logo1",
                                 "upRight": "{{ asset("assets/images/gaze/upRight.webp") }}?v=20261211logo1",
                                 "upLeft": "{{ asset("assets/images/gaze/upLeft.webp") }}?v=20261211logo1"
                             }'
                             data-spritesheet="{{ asset('assets/images/gaze/spritesheet.webp') }}?v={{ time() }}"
                             data-frames-dir="{{ asset('assets/images/gaze/frames') }}"
                             data-horizontal-dir="{{ asset('assets/images/gaze/horizontal') }}"
                             data-vertical-dir="{{ asset('assets/images/gaze/vertical') }}"
                             data-total-frames="144"
                             aria-label="Interactive character">


                            {{-- Instant Poster Image (Zero-Delay Paint Center Frame) --}}
                            <img id="gazeFallback" 
                                 src="{{ asset('assets/images/gaze/centre.webp') }}?v=20261211logo1" 
                                 alt="Chalkbyte 3D Character" 
                                 class="stage-poster"
                                 loading="eager"
                                 fetchpriority="high">

                            {{-- Zero-Flicker Hardware Accelerated Canvas Buffer --}}
                            <canvas id="gazeCanvas" width="500" height="500"></canvas>
                        </div>
                    </div>

                    {{-- Right Column: Floating Educational Line-Art & Tagline --}}
                    <div id="hero-right-col" class="select-none pointer-events-none">
                        {{-- Open Book Graphic --}}
                        <div class="hero-doodle hero-book-wrap hero-doodle-float self-end mr-2 md:mr-4 lg:mr-4 -mt-2 md:mt-0 lg:-mt-6" style="opacity: 1;">
                            <svg class="hero-book-svg text-white/95 drop-shadow-sm" viewBox="0 0 110 90" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M55 24 C42 15, 22 14, 10 20 L18 68 C30 62, 46 63, 55 72 C64 63, 80 62, 92 68 L100 20 C88 14, 68 15, 55 24 Z"></path>
                                <path d="M55 24 L55 72"></path>
                                <path d="M22 30 C32 27, 42 28, 48 33"></path>
                                <path d="M23 40 C33 37, 43 38, 49 43"></path>
                                <path d="M25 50 C35 47, 44 48, 50 53"></path>
                                <path d="M88 30 C78 27, 68 28, 62 33"></path>
                                <path d="M87 40 C77 37, 67 38, 61 43"></path>
                                <path d="M85 50 C75 47, 66 48, 60 53"></path>
                                <path d="M12 68 L10 73 C26 67, 44 68, 55 77 C66 68, 84 67, 100 73 L98 68"></path>
                            </svg>
                        </div>

                        {{-- Paper Airplane with Looped Dotted Trail --}}
                        <div class="hero-doodle hero-airplane-wrap hero-doodle-float self-end -mr-2 md:mt-1 lg:mt-0" style="opacity: 1;">
                            <svg class="hero-airplane-svg text-white/95" viewBox="0 0 220 130" fill="none" stroke="currentColor" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M12 108 C42 115, 76 105, 86 84 C94 67, 74 56, 62 67 C51 77, 64 96, 92 94 C118 92, 134 75, 145 62" stroke-width="2.3" stroke-dasharray="6 7" opacity="0.9"></path>
                                <path d="M148 48 L208 20 L180 78 L164 58 L208 20" stroke-width="2.4"></path>
                                <path d="M164 58 L162 76 L173 66" stroke-width="2.2"></path>
                            </svg>
                        </div>

                        {{-- Tagline & Curved Underline --}}
                        <div class="hero-doodle hero-tagline-wrap self-end text-right mt-1 md:mt-1 lg:mt-2" style="opacity: 1;">
                            <p class="text-white text-base md:text-[22px] lg:text-[19px] xl:text-[21px] font-medium tracking-wide italic whitespace-nowrap" style="font-family: 'Plus Jakarta Sans', cursive, sans-serif;">
                                {{ $hero->subheading ?? 'Learn • Practice • Grow' }}
                            </p>
                            <svg class="w-36 md:w-52 lg:w-44 h-4 text-white/90 ml-auto mt-0.5" viewBox="0 0 180 14" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round">
                                <path d="M6 10 Q 90 2, 174 8"></path>
                            </svg>
                        </div>
                    </div>

                </div>
            </section>
        </main>
    </div>

    {{-- Gaze Tracking JavaScript Engine --}}
    <script src="{{ asset('assets/js/gaze-tracking.js') }}?v={{ time() }}"></script>

    {{-- Mobile Menu Interaction Script --}}
    <script>
        (() => {
            'use strict';
            const mobileNavToggle = document.getElementById('mobileNavToggle');
            const mobileNavMenu = document.getElementById('mobileNavMenu');

            if (mobileNavToggle && mobileNavMenu) {
                mobileNavToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    mobileNavMenu.classList.toggle('open');
                });

                document.addEventListener('click', (e) => {
                    if (!mobileNavMenu.contains(e.target) && !mobileNavToggle.contains(e.target)) {
                        mobileNavMenu.classList.remove('open');
                    }
                });
            }

            // Prevent unwanted vertical viewport shift/scroll on tablets during rotation or UI collapse
            window.addEventListener('resize', () => {
                if (window.innerWidth >= 600) {
                    window.scrollTo(0, 0);
                }
            }, { passive: true });
            window.addEventListener('orientationchange', () => {
                if (window.innerWidth >= 600) {
                    window.scrollTo(0, 0);
                }
            }, { passive: true });
        })();
    </script>
</body>
</html>
