<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'features' => null,
]));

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

foreach (array_filter(([
    'features' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<section id="why-choose-us" class="relative flex-1 min-h-0 w-full flex flex-col justify-start md:justify-center overflow-visible md:overflow-hidden text-white bg-transparent select-none">
    <div class="about-hero-container why-hero-container">
        
        
        <div class="about-left-col why-left-col">
            
            
            <div>
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/40 bg-white/10 backdrop-blur-md text-white text-xs sm:text-[13px] font-bold tracking-wide shadow-sm">
                    <svg class="w-4 h-4 text-white fill-current shrink-0" viewBox="0 0 24 24">
                        <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                    </svg>
                    <span>Why Choose Us</span>
                </span>
            </div>

            
            <h1 class="about-hero-title text-3xl min-[360px]:text-[34px] sm:text-4xl md:text-5xl lg:text-[54px] xl:text-[60px] font-black text-white tracking-tight leading-[1.12]">
                Why <span class="text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]">Chalkbyte?</span>
            </h1>

            
            <p class="about-hero-desc text-[13px] min-[360px]:text-[14px] min-[390px]:text-[15px] sm:text-base md:text-lg lg:text-[18px] xl:text-[19px] text-white/95 font-normal leading-relaxed max-w-xl">
                Because we believe in smarter learning, better skills, and a brighter future.
            </p>

            
            <div class="why-cards-grid grid grid-cols-1 min-[520px]:grid-cols-2 gap-3 sm:gap-3.5 lg:gap-4 w-full max-w-2xl pt-1">
                
                
                <div class="why-feature-card">
                    <div class="why-card-icon-wrap">
                        <svg class="w-5 h-5 text-white fill-current" viewBox="0 0 24 24">
                            <path d="M13 2L3 14h9l-1 8 10-12h-9l1-8z"/>
                        </svg>
                    </div>
                    <div class="why-card-content">
                        <h3 class="why-card-title">Expert-Led Courses</h3>
                        <p class="why-card-desc">Learn from industry experts</p>
                    </div>
                </div>

                
                <div class="why-feature-card">
                    <div class="why-card-icon-wrap">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10z"/>
                            <path d="m9 12 2 2 4-4"/>
                        </svg>
                    </div>
                    <div class="why-card-content">
                        <h3 class="why-card-title">Trusted Platform</h3>
                        <p class="why-card-desc">Safe, secure and reliable</p>
                    </div>
                </div>

                
                <div class="why-feature-card">
                    <div class="why-card-icon-wrap">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="18" y1="20" x2="18" y2="10"></line>
                            <line x1="12" y1="20" x2="12" y2="4"></line>
                            <line x1="6" y1="20" x2="6" y2="14"></line>
                            <path d="M4 18l6-6 4 4 6-6"></path>
                        </svg>
                    </div>
                    <div class="why-card-content">
                        <h3 class="why-card-title">Personalized Learning</h3>
                        <p class="why-card-desc">Learn at your own pace</p>
                    </div>
                </div>

                
                <div class="why-feature-card">
                    <div class="why-card-icon-wrap">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M3 18v-6a9 9 0 0 1 18 0v6"></path>
                            <path d="M21 19a2 2 0 0 1-2 2h-1a2 2 0 0 1-2-2v-3a2 2 0 0 1 2-2h3zM3 19a2 2 0 0 0 2 2h1a2 2 0 0 0 2-2v-3a2 2 0 0 0-2-2H3z"></path>
                        </svg>
                    </div>
                    <div class="why-card-content">
                        <h3 class="why-card-title">24/7 Support</h3>
                        <p class="why-card-desc">Always here to help</p>
                    </div>
                </div>

            </div>

        </div>

        
        <div class="about-right-col why-right-col">
            <div class="about-illustration-box why-illustration-box">
                
                <div class="pointer-events-none absolute inset-0 bg-radial from-white/20 via-[#68C2FF]/20 to-transparent rounded-full filter blur-3xl -z-10 transform scale-90"></div>

                
                <img 
                    src="<?php echo e(asset('images/why_choose_bulb_transparent.png')); ?>" 
                    alt="Why Chalkbyte 3D Glowing Idea Bulb on Pedestal with Floating Skill Cubes"
                    class="drop-shadow-[0_20px_45px_rgba(0,0,0,0.3)] select-none pointer-events-none"
                    loading="eager"
                >
            </div>
        </div>

    </div>
</section>
<?php /**PATH D:\Tushar\CharactorAdd\CharactorAdd\WebsiteChalkbyte\resources\views/sections/why-choose-us.blade.php ENDPATH**/ ?>