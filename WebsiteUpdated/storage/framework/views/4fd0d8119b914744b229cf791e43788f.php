<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'hero' => null,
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
    'hero' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<section id="home" class="relative overflow-hidden bg-white pt-10 sm:pt-14 lg:pt-16 pb-14 lg:pb-24">
    
    <div class="decor-circle-light w-[560px] h-[560px] -top-30 -left-30"></div>
    <div class="decor-circle-light w-[660px] h-[660px] top-1/4 -right-44"></div>

    
    <div class="absolute top-22 left-1/3 w-30 h-18 decor-dots-grid pointer-events-none hidden lg:block"></div>
    <div class="absolute bottom-18 right-16 w-30 h-18 decor-dots-grid pointer-events-none hidden lg:block"></div>

    <div class="max-w-[1450px] mx-auto px-4 sm:px-6 lg:px-10 relative z-10">
        <div class="flex flex-col lg:flex-row items-center justify-between gap-10 lg:gap-8 min-h-[560px] lg:min-h-[640px]">
            
            
            <div class="w-full lg:w-[52%] space-y-6 sm:space-y-7 text-left">
                
                
                <div>
                    <span class="inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#EFF6FF] text-[#0866F5] text-xs sm:text-[13px] font-bold tracking-wider uppercase border border-[#DFEAFF] shadow-xs">
                        <span class="w-2.5 h-2.5 rounded-full bg-[#16C784]"></span>
                        <span><?php echo e($hero->badge_text ?? 'NEXT-GEN LEARNING PLATFORM'); ?></span>
                    </span>
                </div>

                
                <h1 class="text-4xl sm:text-5xl lg:text-[60px] xl:text-[66px] font-[800] text-[#0B1745] tracking-tight leading-[1.1]">
                    Learn <span class="text-[#1479FF]">Smarter.</span> Build<br>Your Future.
                </h1>

                
                <p class="text-base sm:text-lg lg:text-[18px] text-[#52658F] font-normal leading-relaxed max-w-xl">
                    <?php echo e($hero->description ?? 'Join over 15,000 ambitious learners elevating their career trajectory. Gain hands-on project experience with personalized guidance from senior engineers and domain leaders.'); ?>

                </p>

                
                <div class="pt-1">
                    <a 
                        href="#contact" 
                        class="inline-flex items-center justify-center gap-2.5 px-7 sm:px-8 py-3.5 sm:py-4 rounded-full text-white font-bold text-base transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-button-glow select-none"
                        style="background: linear-gradient(135deg, #1479FF, #0063ED); box-shadow: 0 10px 25px -4px rgba(20, 121, 255, 0.45);"
                    >
                        <span>Get Started</span>
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
                        </svg>
                    </a>
                </div>

                
                <div class="pt-2">
                    <div class="inline-flex items-center gap-2.5 sm:gap-4 md:gap-5 bg-white rounded-full px-3.5 py-2 sm:px-5 sm:py-2.5 md:px-6 border border-[#DFEAFF] shadow-soft-card max-w-full">
                        
                        <img 
                            src="<?php echo e(asset('images/hero_avatars_group.png')); ?>" 
                            alt="Student Avatars" 
                            class="h-7 sm:h-9 md:h-10 w-auto object-contain select-none pointer-events-none flex-shrink-0"
                            width="137"
                            height="40"
                            loading="eager"
                        >

                        
                        <div class="h-7 w-[1px] bg-[#DFEAFF] flex-shrink-0"></div>

                        
                        <div class="flex flex-col sm:flex-row lg:flex-col xl:flex-row sm:items-center lg:items-start xl:items-center gap-0.5 sm:gap-3.5 md:gap-4 lg:gap-0.5 xl:gap-4 min-w-0">
                            <div class="flex items-center gap-1.5 sm:gap-2 flex-shrink-0">
                                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 md:w-5 md:h-5 text-[#FFC928] fill-current flex-shrink-0" width="20" height="20" viewBox="0 0 24 24">
                                    <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
                                </svg>
                                <span class="text-xs sm:text-sm md:text-base font-extrabold text-[#0B1745] whitespace-nowrap leading-tight">4.9 / 5.0</span>
                            </div>

                            <span class="text-[10px] sm:text-xs md:text-sm text-[#52658F] font-medium leading-tight sm:whitespace-nowrap lg:whitespace-normal xl:whitespace-nowrap">
                                Trusted by 15,000+ students &amp; learners
                            </span>
                        </div>
                    </div>
                </div>

            </div>

            
            <div class="w-full lg:w-[48%] flex items-center justify-center relative py-5 lg:py-9">
                
                
                <div class="absolute w-[390px] h-[390px] sm:w-[480px] sm:h-[480px] rounded-full bg-gradient-to-tr from-[#EFF6FF] via-[#E8F2FF] to-transparent -z-10 blur-3xl opacity-90 pointer-events-none"></div>
                
                
                <div class="absolute bottom-4 right-0 w-26 h-15 decor-dots-grid pointer-events-none -z-10 hidden sm:block"></div>
                <div class="absolute -top-4 left-4 w-22 h-13 decor-dots-grid pointer-events-none -z-10 hidden sm:block"></div>

                
                <div class="relative w-full max-w-[330px] sm:max-w-[380px] lg:max-w-[420px] mx-auto flex items-center justify-center animate-float-slow">
                    
                    
                    <div class="absolute inset-0 bg-radial from-[#EFF6FF] via-[#EAF3FF]/80 to-transparent rounded-full filter blur-2xl -z-10 transform scale-95 pointer-events-none"></div>

                    <?php
                        $heroImage = (!empty($hero->image) && file_exists(public_path($hero->image)) && !str_contains($hero->image, 'composition'))
                            ? asset($hero->image)
                            : asset('images/hero_3d_phone_model_isolated.png');
                    ?>

                    
                    <img 
                        src="<?php echo e($heroImage); ?>" 
                        alt="3D Chalkbyte Mobile Learning Platform Preview" 
                        class="w-full h-auto object-contain select-none pointer-events-none drop-shadow-[0_22px_45px_rgba(11,23,69,0.22)] transition-transform duration-500 hover:scale-[1.02]"
                        loading="eager"
                    >
                </div>

            </div>

        </div>
    </div>
</section>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\sections\hero.blade.php ENDPATH**/ ?>