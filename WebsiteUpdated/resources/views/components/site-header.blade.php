<header class="header-nav-wrap {{ request()->routeIs('home', 'gaze.index', 'about', 'why-choose-us', 'vision-mission', 'faq', 'contact') ? 'header-home' : 'header-subpage' }}" id="mainHeader">
    <div class="header-nav">
        {{-- Brand Logo --}}
        <a href="{{ route('home') }}" class="brand-logo" aria-label="Chalkbyte Home">
            <img src="{{ asset('images/chalkbyte-logo-white.svg') }}" alt="Chalkbyte" class="brand-logo-img">
        </a>

        {{-- Center Navigation Links (Route-based multi-page navigation) --}}
        <nav class="nav-links">
            <a href="{{ route('home') }}" class="nav-item {{ request()->routeIs('home', 'gaze.index') ? 'active' : '' }}">Home</a>
            <a href="{{ route('about') }}" class="nav-item {{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
            <a href="{{ route('why-choose-us') }}" class="nav-item {{ request()->routeIs('why-choose-us') ? 'active' : '' }}">Why Choose Us</a>
            <a href="{{ route('vision-mission') }}" class="nav-item {{ request()->routeIs('vision-mission') ? 'active' : '' }}">Vision &amp; Mission</a>
            <a href="{{ route('faq') }}" class="nav-item {{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>
            <a href="{{ route('contact') }}" class="nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a>
        </nav>

        {{-- Right Action Buttons --}}
        <div class="nav-actions">
            <a href="{{ env('STUDENT_APP_URL', route('webapp.student')) }}" class="btn-studyhub">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>StudyHub</span>
            </a>
            <a href="{{ env('WEB_APP_URL', route('webapp.admin')) }}" class="btn-edupanel">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                <span>EduPanel</span>
            </a>
        </div>

        {{-- Mobile Hamburger Button --}}
        <button type="button" class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Toggle Navigation Menu" aria-expanded="false" aria-controls="mobileNavMenu">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
        </button>
    </div>

    {{-- Mobile Dropdown Menu --}}
    <div class="mobile-nav-menu" id="mobileNavMenu">
        <a href="{{ route('home') }}" class="mobile-nav-item {{ request()->routeIs('home', 'gaze.index') ? 'active' : '' }}">Home</a>
        <a href="{{ route('about') }}" class="mobile-nav-item {{ request()->routeIs('about') ? 'active' : '' }}">About Us</a>
        <a href="{{ route('why-choose-us') }}" class="mobile-nav-item {{ request()->routeIs('why-choose-us') ? 'active' : '' }}">Why Choose Us</a>
        <a href="{{ route('vision-mission') }}" class="mobile-nav-item {{ request()->routeIs('vision-mission') ? 'active' : '' }}">Vision &amp; Mission</a>
        <a href="{{ route('faq') }}" class="mobile-nav-item {{ request()->routeIs('faq') ? 'active' : '' }}">FAQ</a>
        <a href="{{ route('contact') }}" class="mobile-nav-item {{ request()->routeIs('contact') ? 'active' : '' }}">Contact Us</a>
        <div class="mobile-nav-actions">
            <a href="{{ env('STUDENT_APP_URL', route('webapp.student')) }}" class="btn-studyhub">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>StudyHub</span>
            </a>
            <a href="{{ env('WEB_APP_URL', route('webapp.admin')) }}" class="btn-edupanel">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                <span>EduPanel</span>
            </a>
        </div>
    </div>
</header>
