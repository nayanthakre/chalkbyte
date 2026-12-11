<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['settings' => null]));

foreach ($attributes->all() as $__key => $__value) {
    if (in_array($__key, $__propNames)) {
        $$__key = $$__key ?? $__value;
    } else {
        $__newAttributes[$__key] = $__value;
    }
}

$attributes = new \Illuminate\View\ComponentAttributeBag($__newAttributes);

unset($__propNames);
unset($__newAttributes);

foreach (array_filter((['settings' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<header 
    x-data="{ 
        mobileMenuOpen: false, 
        isScrolled: false 
    }" 
    x-init="
        window.addEventListener('scroll', () => { 
            isScrolled = window.scrollY > 20 
        })
    "
    class="sticky top-0 z-50 transition-all duration-300 bg-white"
    :class="isScrolled ? 'shadow-md py-3.5' : 'py-5 shadow-none border-b border-[#DFEAFF]/60'"
>
    <div class="max-w-[1500px] mx-auto px-4 sm:px-6 lg:px-12 flex items-center justify-between">
        
        
        <a href="#home" class="flex items-center group focus:outline-none" aria-label="Chalkbyte Home">
            <img src="<?php echo e(asset('images/chalkbyte-logo.svg')); ?>" alt="Chalkbyte" class="h-14 sm:h-16 w-auto object-contain transition-transform duration-300 group-hover:scale-105" style="max-height: 64px;">
        </a>

        
        <nav class="hidden lg:flex items-center gap-8">
            <a href="#home" class="text-[15px] font-semibold text-[#0B1745] hover:text-[#0866F5] transition-colors duration-200">
                Home
            </a>
            <a href="#about" class="text-[15px] font-semibold text-[#0B1745] hover:text-[#0866F5] transition-colors duration-200">
                About Us
            </a>
            <a href="#why-choose-us" class="text-[15px] font-semibold text-[#0B1745] hover:text-[#0866F5] transition-colors duration-200">
                Why Choose Us
            </a>
            <a href="#vision-mission" class="text-[15px] font-semibold text-[#0B1745] hover:text-[#0866F5] transition-colors duration-200">
                Vision & Mission
            </a>
            <a href="#faq" class="text-[15px] font-semibold text-[#0B1745] hover:text-[#0866F5] transition-colors duration-200">
                FAQ
            </a>
            <a href="#contact" class="text-[15px] font-semibold text-[#0B1745] hover:text-[#0866F5] transition-colors duration-200">
                Contact Us
            </a>
        </nav>

        
        <div class="hidden lg:flex items-center gap-2.5 shrink-0">
            <a 
                href="<?php echo e(env('STUDENT_APP_URL', route('webapp.student'))); ?>" 
                id="header-studentapp-btn"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-bold text-[#065F46] bg-[#ECFDF5] hover:bg-[#D1FAE5] border border-[#A7F3D0] whitespace-nowrap transition-all duration-200 transform hover:-translate-y-0.5"
            >
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <path d="M22 10v6M2 10l10-5 10 5-10 5z"></path>
                    <path d="M6 12v5c3 3 9 3 12 0v-5"></path>
                </svg>
                <span>Student App</span>
            </a>
            <a 
                href="<?php echo e(env('WEB_APP_URL', route('webapp.admin'))); ?>" 
                id="header-webapp-btn"
                class="inline-flex items-center justify-center gap-2 px-4 py-2.5 rounded-full text-sm font-bold text-[#0866F5] bg-[#EFF6FF] hover:bg-[#DFEAFF] border border-[#BFDBFE] whitespace-nowrap transition-all duration-200 transform hover:-translate-y-0.5"
            >
                <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round">
                    <rect x="3" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="3" width="7" height="7" rx="1.5"></rect>
                    <rect x="14" y="14" width="7" height="7" rx="1.5"></rect>
                    <rect x="3" y="14" width="7" height="7" rx="1.5"></rect>
                </svg>
                <span>Web App</span>
            </a>
        </div>

        
        <div class="flex items-center gap-2 lg:hidden">
            <a 
                href="<?php echo e(env('STUDENT_APP_URL', route('webapp.student'))); ?>" 
                id="mobile-header-studentapp-btn"
                class="hidden sm:inline-flex items-center gap-1 px-3 py-2 rounded-full text-xs font-bold text-[#065F46] bg-[#ECFDF5] border border-[#A7F3D0] whitespace-nowrap"
            >
                <span>Student App</span>
            </a>
            <a 
                href="<?php echo e(env('WEB_APP_URL', route('webapp.admin'))); ?>" 
                id="mobile-header-webapp-btn"
                class="hidden sm:inline-flex items-center gap-1 px-3 py-2 rounded-full text-xs font-bold text-[#0866F5] bg-[#EFF6FF] border border-[#BFDBFE] whitespace-nowrap"
            >
                <span>Web App</span>
            </a>

            <button 
                type="button" 
                @click="mobileMenuOpen = !mobileMenuOpen" 
                class="p-2.5 rounded-xl text-[#0B1745] hover:bg-[#EFF6FF] focus:outline-none transition-colors"
                aria-label="Toggle Navigation Menu"
            >
                <svg x-show="!mobileMenuOpen" class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5"></path>
                </svg>
                <svg x-show="mobileMenuOpen" x-cloak class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"></path>
                </svg>
            </button>
        </div>
    </div>

    
    <div 
        x-show="mobileMenuOpen" 
        x-cloak 
        x-collapse 
        class="lg:hidden border-t border-[#DFEAFF] bg-white px-6 py-6 shadow-xl space-y-4"
    >
        <div class="flex flex-col space-y-3">
            <a 
                href="#home" 
                @click="mobileMenuOpen = false" 
                class="text-base font-semibold text-[#0B1745] hover:text-[#0866F5] py-2 px-3 rounded-lg hover:bg-[#EFF6FF] transition-colors"
            >
                Home
            </a>
            <a 
                href="#about" 
                @click="mobileMenuOpen = false" 
                class="text-base font-semibold text-[#0B1745] hover:text-[#0866F5] py-2 px-3 rounded-lg hover:bg-[#EFF6FF] transition-colors"
            >
                About Us
            </a>
            <a 
                href="#why-choose-us" 
                @click="mobileMenuOpen = false" 
                class="text-base font-semibold text-[#0B1745] hover:text-[#0866F5] py-2 px-3 rounded-lg hover:bg-[#EFF6FF] transition-colors"
            >
                Why Choose Us
            </a>
            <a 
                href="#vision-mission" 
                @click="mobileMenuOpen = false" 
                class="text-base font-semibold text-[#0B1745] hover:text-[#0866F5] py-2 px-3 rounded-lg hover:bg-[#EFF6FF] transition-colors"
            >
                Vision & Mission
            </a>
            <a 
                href="#faq" 
                @click="mobileMenuOpen = false" 
                class="text-base font-semibold text-[#0B1745] hover:text-[#0866F5] py-2 px-3 rounded-lg hover:bg-[#EFF6FF] transition-colors"
            >
                FAQ
            </a>
            <a 
                href="#contact" 
                @click="mobileMenuOpen = false" 
                class="text-base font-semibold text-[#0B1745] hover:text-[#0866F5] py-2 px-3 rounded-lg hover:bg-[#EFF6FF] transition-colors"
            >
                Contact Us
            </a>
        </div>

        <div class="pt-4 border-t border-[#DFEAFF] flex flex-col gap-2.5">
            <a 
                href="<?php echo e(env('STUDENT_APP_URL', route('webapp.student'))); ?>" 
                @click="mobileMenuOpen = false" 
                class="w-full text-center py-3 rounded-full text-sm font-bold text-[#065F46] bg-[#ECFDF5] border border-[#A7F3D0] transition-all block"
            >
                Student App (Student Sign In)
            </a>
            <a 
                href="<?php echo e(env('WEB_APP_URL', route('webapp.admin'))); ?>" 
                @click="mobileMenuOpen = false" 
                class="w-full text-center py-3 rounded-full text-sm font-bold text-[#0866F5] bg-[#EFF6FF] border border-[#BFDBFE] transition-all block"
            >
                Web App (Admin &amp; School Portal)
            </a>
        </div>
    </div>
</header>

<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\components\header.blade.php ENDPATH**/ ?>