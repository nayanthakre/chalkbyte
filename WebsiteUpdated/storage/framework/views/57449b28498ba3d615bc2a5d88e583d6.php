<header class="header-nav-wrap <?php echo e(request()->routeIs('home', 'gaze.index', 'about', 'why-choose-us', 'vision-mission', 'faq', 'contact') ? 'header-home' : 'header-subpage'); ?>" id="mainHeader">
    <div class="header-nav">
        
        <a href="<?php echo e(route('home')); ?>" class="brand-logo">
            <div class="brand-icon">
                <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z"></path>
                    <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z"></path>
                </svg>
            </div>
            <span class="brand-text">Chalkbyte</span>
        </a>

        
        <nav class="nav-links">
            <a href="<?php echo e(route('home')); ?>" class="nav-item <?php echo e(request()->routeIs('home', 'gaze.index') ? 'active' : ''); ?>">Home</a>
            <a href="<?php echo e(route('about')); ?>" class="nav-item <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About Us</a>
            <a href="<?php echo e(route('why-choose-us')); ?>" class="nav-item <?php echo e(request()->routeIs('why-choose-us') ? 'active' : ''); ?>">Why Choose Us</a>
            <a href="<?php echo e(route('vision-mission')); ?>" class="nav-item <?php echo e(request()->routeIs('vision-mission') ? 'active' : ''); ?>">Vision &amp; Mission</a>
            <a href="<?php echo e(route('faq')); ?>" class="nav-item <?php echo e(request()->routeIs('faq') ? 'active' : ''); ?>">FAQ</a>
            <a href="<?php echo e(route('contact')); ?>" class="nav-item <?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Contact Us</a>
        </nav>

        
        <div class="nav-actions">
            <a href="<?php echo e(env('STUDENT_APP_URL', route('webapp.student'))); ?>" class="btn-studyhub">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>StudyHub</span>
            </a>
            <a href="<?php echo e(env('WEB_APP_URL', route('webapp.admin'))); ?>" class="btn-edupanel">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                <span>EduPanel</span>
            </a>
        </div>

        
        <button type="button" class="mobile-nav-toggle" id="mobileNavToggle" aria-label="Toggle Navigation Menu">
            <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"/>
            </svg>
        </button>
    </div>

    
    <div class="mobile-nav-menu" id="mobileNavMenu">
        <a href="<?php echo e(route('home')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('home', 'gaze.index') ? 'active' : ''); ?>">Home</a>
        <a href="<?php echo e(route('about')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('about') ? 'active' : ''); ?>">About Us</a>
        <a href="<?php echo e(route('why-choose-us')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('why-choose-us') ? 'active' : ''); ?>">Why Choose Us</a>
        <a href="<?php echo e(route('vision-mission')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('vision-mission') ? 'active' : ''); ?>">Vision &amp; Mission</a>
        <a href="<?php echo e(route('faq')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('faq') ? 'active' : ''); ?>">FAQ</a>
        <a href="<?php echo e(route('contact')); ?>" class="mobile-nav-item <?php echo e(request()->routeIs('contact') ? 'active' : ''); ?>">Contact Us</a>
        <div class="mobile-nav-actions">
            <a href="<?php echo e(env('STUDENT_APP_URL', route('webapp.student'))); ?>" class="btn-studyhub">
                <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>StudyHub</span>
            </a>
            <a href="<?php echo e(env('WEB_APP_URL', route('webapp.admin'))); ?>" class="btn-edupanel">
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
<?php /**PATH D:\Tushar\CharactorAdd\CharactorAdd\WebsiteChalkbyte\resources\views/components/site-header.blade.php ENDPATH**/ ?>