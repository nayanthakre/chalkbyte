@php
    $isRoyalPage = request()->routeIs('about', 'why-choose-us', 'vision-mission', 'faq', 'contact');
    $specificPageClass = '';
    if (request()->routeIs('about')) {
        $specificPageClass = 'page-about';
    } elseif (request()->routeIs('why-choose-us')) {
        $specificPageClass = 'page-why-choose';
    } elseif (request()->routeIs('vision-mission')) {
        $specificPageClass = 'page-vision-mission';
    } elseif (request()->routeIs('faq')) {
        $specificPageClass = 'page-faq';
    } elseif (request()->routeIs('contact')) {
        $specificPageClass = 'page-contact';
    }
@endphp
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="md:scroll-smooth {{ $isRoyalPage ? 'html-royal ' . ($specificPageClass ? 'html-' . $specificPageClass : '') : '' }}"
      style="{{ $isRoyalPage ? 'background: #1074ef; background: radial-gradient(circle at 50% 36%, #1e8eff 0%, #1074ef 36%, #0860de 72%, #054ebf 100%);' : '' }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#1074ef">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <title>@yield('title', 'Chalkbyte — Next-Gen Learning Platform')</title>
    <meta name="description" content="@yield('meta_description', 'Your day just got a little easier. Explore interactive learning with Chalkbyte.')">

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
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    {{-- Tailwind & Application Compiled Styles --}}
    @if (file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @endif

    {{-- Gaze & Header Page Stylesheet --}}
    <link rel="stylesheet" href="{{ asset('assets/css/gaze.css') }}?v={{ time() }}">

    @stack('styles')
</head>
<body class="{{ $isRoyalPage ? $specificPageClass . ' text-white min-h-screen w-full flex flex-col justify-between' : 'bg-white text-[#52658F] min-h-screen overflow-x-hidden justify-between' }} font-sans antialiased flex flex-col"
      style="{{ $isRoyalPage ? 'background: radial-gradient(circle at 50% 36%, #1e8eff 0%, #1074ef 36%, #0860de 72%, #054ebf 100%);' : '' }}">

    {{-- Top Sticky Navigation Header --}}
    @include('components.site-header')

    {{-- Optional Hero Page Banner for Subpages --}}
    @hasSection('page_header')
        @yield('page_header')
    @endif

    {{-- Main Content Area --}}
    <main class="{{ $isRoyalPage ? 'flex-1 min-h-0 w-full flex flex-col justify-center overflow-visible' : 'min-h-[60vh]' }}">
        @yield('content')
    </main>

    {{-- Reusable Site Footer (Can be suppressed with @section('no_footer')) --}}
    @hasSection('no_footer')
    @else
        @include('components.footer', ['settings' => $settings ?? null])
    @endif

    {{-- Mobile Menu & Interaction Scripts --}}
    <script>
        (() => {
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

            // Prevent unwanted vertical viewport shift/scroll on tablets and lock to top
            const lockToTopOnTablets = () => {
                if (window.innerWidth >= 600) {
                    window.scrollTo(0, 0);
                    if (document.documentElement) document.documentElement.scrollTop = 0;
                    if (document.body) document.body.scrollTop = 0;
                }
            };
            window.addEventListener('orientationchange', lockToTopOnTablets, { passive: true });
            window.addEventListener('resize', lockToTopOnTablets, { passive: true });
            window.addEventListener('load', lockToTopOnTablets, { passive: true });
        })();
    </script>

    {{-- =========================================================================
         GLOBAL FLOATING TOAST NOTIFICATION (Strictly Anchored to Right Top Corner - 2s Auto Dismiss)
         ========================================================================= --}}
    <div 
        id="chalkbyteToast"
        class="cb-toast-notification toast-top-right-container"
        role="alert"
        aria-live="assertive"
    >
        <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
            <div class="cb-toast-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <p id="chalkbyteToastText" class="cb-toast-text">
                {{ session('contact_success') ?: session('success') ?: session('status') ?: 'Thank you for reaching out to Chalkbyte! Your enquiry has been received and our admissions team will contact you shortly.' }}
            </p>
        </div>
        <button 
            type="button" 
            onclick="window.closeToast()" 
            class="cb-toast-close"
            aria-label="Close notification"
        >
            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <script>
        (function() {
            var toastTimer = null;

            window.showToast = function(msg) {
                var toast = document.getElementById('chalkbyteToast');
                var textEl = document.getElementById('chalkbyteToastText');
                if (!toast) return;

                if (msg && textEl) {
                    textEl.textContent = msg;
                }

                if (toastTimer) clearTimeout(toastTimer);

                // Smoothly trigger entrance on the next animation frame
                requestAnimationFrame(function() {
                    toast.classList.add('cb-toast-visible');
                });

                // Auto dismiss after exactly 2 seconds
                toastTimer = setTimeout(function() {
                    window.closeToast();
                }, 2000);
            };

            window.closeToast = function() {
                var toast = document.getElementById('chalkbyteToast');
                if (!toast) return;

                if (toastTimer) clearTimeout(toastTimer);
                toast.classList.remove('cb-toast-visible');
            };

            // Global event listener for show-toast
            window.addEventListener('show-toast', function(e) {
                var message = (e.detail && e.detail.message) ? e.detail.message : (e.detail || '');
                window.showToast(message);
            });

            @if(session('contact_success') || session('success') || session('status'))
                var flashMsg = {!! json_encode(session('contact_success') ?: session('success') ?: session('status')) !!};
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        setTimeout(function() { window.showToast(flashMsg); }, 150);
                    });
                } else {
                    setTimeout(function() { window.showToast(flashMsg); }, 150);
                }
            @endif
        })();
    </script>

    @stack('scripts')
</body>
</html>

