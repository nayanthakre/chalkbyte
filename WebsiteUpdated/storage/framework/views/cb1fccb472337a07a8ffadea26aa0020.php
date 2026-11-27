<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'about' => null,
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
    'about' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<section id="about" class="relative flex-1 min-h-0 w-full flex flex-col justify-start md:justify-center overflow-visible md:overflow-hidden text-white bg-transparent select-none">
    <div class="about-hero-container">
        
        
        <div class="about-left-col">
            
            
            <div>
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/40 bg-white/10 backdrop-blur-md text-white text-xs sm:text-[13px] font-bold tracking-wide shadow-sm">
                    <svg class="w-4 h-4 text-white shrink-0" viewBox="0 0 24 24" fill="currentColor">
                        <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3z M5 13.18v4L12 21l7-3.82v-4L12 17l-7-3.82z"/>
                    </svg>
                    <span><?php echo e($about->badge_title ?? 'About Us'); ?></span>
                </span>
            </div>

            
            <h1 class="about-hero-title text-2xl sm:text-3xl min-[360px]:text-[28px] min-[390px]:text-[32px] sm:text-4xl md:text-5xl lg:text-[52px] xl:text-[58px] font-black text-white tracking-tight leading-[1.12]">
                <?php
                    $headingText = $about?->heading ?? "Empowering Learners,<br>Building <span class=\"text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]\">Better Futures</span>";
                    if (!str_contains($headingText, '<span') && str_contains($headingText, 'Better Futures')) {
                        $headingText = str_replace(
                            ['Empowering Learners, Building Better Futures', 'Building Better Futures', 'Better Futures'],
                            [
                                "Empowering Learners,<br>Building <span class=\"text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]\">Better Futures</span>",
                                "Building <span class=\"text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]\">Better Futures</span>",
                                "<span class=\"text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]\">Better Futures</span>"
                            ],
                            $headingText
                        );
                    }
                ?>
                <?php echo $headingText; ?>

            </h1>

            
            <p class="about-hero-desc text-[13px] min-[360px]:text-[14px] min-[390px]:text-[15px] sm:text-base md:text-lg lg:text-[18px] xl:text-[19px] text-white/95 font-normal leading-relaxed max-w-xl">
                <?php echo e($about->description ?? 'Chalkbyte is a modern online learning platform dedicated to helping students, professionals, and lifelong learners achieve their goals through quality education.'); ?>

            </p>

            
            <div class="about-stats-row">
                
                <div class="about-stat-col">
                    <div class="text-white shrink-0">
                        <svg class="about-stat-icon w-4.5 h-4.5 min-[360px]:w-5 min-[360px]:h-5 sm:w-6 sm:h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M16 11c1.66 0 2.99-1.34 2.99-3S17.66 5 16 5c-1.66 0-3 1.34-3 3s1.34 3 3 3zm-8 0c1.66 0 2.99-1.34 2.99-3S9.66 5 8 5C6.34 5 5 6.34 5 8s1.34 3 3 3zm0 2c-2.33 0-7 1.17-7 3.5V19h14v-2.5c0-2.33-4.67-3.5-7-3.5zm8 0c-.29 0-.62.02-.97.05 1.16.84 1.97 1.97 1.97 3.45V19h6v-2.5c0-2.33-4.67-3.5-7-3.5z"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="about-stat-value text-sm min-[360px]:text-base sm:text-2xl font-black text-white">
                            <?php echo e($about->stat_1_number ?? '50K+'); ?>

                        </div>
                        <div class="about-stat-label text-[10px] min-[360px]:text-[11px] sm:text-xs text-white/85 font-medium whitespace-nowrap">
                            <?php echo e($about->stat_1_label ?? 'Active Learners'); ?>

                        </div>
                    </div>
                </div>

                
                <div class="about-stat-divider"></div>

                
                <div class="about-stat-col">
                    <div class="text-white shrink-0">
                        <svg class="about-stat-icon w-4.5 h-4.5 min-[360px]:w-5 min-[360px]:h-5 sm:w-6 sm:h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M19 4H5a2 2 0 0 0-2 2v12a2 2 0 0 0 2 2h14a2 2 0 0 0 2-2V6a2 2 0 0 0-2-2zm-9 11.5v-7l6 3.5-6 3.5z"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="about-stat-value text-sm min-[360px]:text-base sm:text-2xl font-black text-white">
                            <?php echo e($about->stat_2_number ?? '10K+'); ?>

                        </div>
                        <div class="about-stat-label text-[10px] min-[360px]:text-[11px] sm:text-xs text-white/85 font-medium whitespace-nowrap">
                            <?php echo e($about->stat_2_label ?? 'Video Lessons'); ?>

                        </div>
                    </div>
                </div>

                
                <div class="about-stat-divider"></div>

                
                <div class="about-stat-col">
                    <div class="text-white shrink-0">
                        <svg class="about-stat-icon w-4.5 h-4.5 min-[360px]:w-5 min-[360px]:h-5 sm:w-6 sm:h-6 text-white" viewBox="0 0 24 24" fill="currentColor">
                            <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                        </svg>
                    </div>
                    <div class="leading-tight">
                        <div class="about-stat-value text-sm min-[360px]:text-base sm:text-2xl font-black text-white">
                            <?php echo e($about->stat_3_number ?? '4.8+'); ?>

                        </div>
                        <div class="about-stat-label text-[10px] min-[360px]:text-[11px] sm:text-xs text-white/85 font-medium whitespace-nowrap">
                            <?php echo e($about->stat_3_label ?? 'User Rating'); ?>

                        </div>
                    </div>
                </div>
            </div>

        </div>

        
        <div class="about-right-col">
            <div class="about-illustration-box">
                
                <div class="pointer-events-none absolute inset-0 bg-radial from-white/20 via-[#68C2FF]/20 to-transparent rounded-full filter blur-3xl -z-10 transform scale-90"></div>

                
                <?php
                    $aboutImg = (!empty($about?->image) && file_exists(public_path($about->image))) 
                        ? asset($about->image) 
                        : asset('images/about_illustration_full.png');
                ?>
                <img 
                    src="<?php echo e($aboutImg); ?>?v=<?php echo e(time()); ?>" 
                    alt="Chalkbyte 3D Educational Scene with Books, Cap, Lightbulb, Diploma and Clouds"
                    class="drop-shadow-[0_18px_36px_rgba(0,0,0,0.28)] select-none pointer-events-none"
                    loading="eager"
                >
            </div>
        </div>

    </div>
</section>
<?php /**PATH C:\Users\Scalar Techhub\Downloads\chalkbyte\WebsiteUpdated\resources\views/sections/about.blade.php ENDPATH**/ ?>