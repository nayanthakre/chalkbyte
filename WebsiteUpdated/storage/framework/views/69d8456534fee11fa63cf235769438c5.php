<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'features' => null,
    'section' => null,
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
    'section' => null,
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
                    <span><?php echo e($section->badge_title ?? 'Why Choose Us'); ?></span>
                </span>
            </div>

            
            <h1 class="about-hero-title text-3xl min-[360px]:text-[34px] sm:text-4xl md:text-5xl lg:text-[54px] xl:text-[60px] font-black text-white tracking-tight leading-[1.12]">
                <?php
                    $whyHeading = $section->heading ?? "Why <span class=\"text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]\">Chalkbyte?</span>";
                    if (!str_contains($whyHeading, '<span')) {
                        if (str_contains($whyHeading, 'Chalkbyte?')) {
                            $whyHeading = str_replace('Chalkbyte?', '<span class="text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]">Chalkbyte?</span>', $whyHeading);
                        } else {
                            $words = preg_split('/\s+/', trim($whyHeading));
                            $highlightCount = count($words) >= 4 ? 2 : (count($words) >= 2 ? 1 : 0);
                            if ($highlightCount > 0) {
                                $tail = implode(' ', array_slice($words, -$highlightCount));
                                $head = implode(' ', array_slice($words, 0, count($words) - $highlightCount));
                                $whyHeading = e($head) . ' <span class="text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]">' . e($tail) . '</span>';
                            } else {
                                $whyHeading = e($whyHeading);
                            }
                        }
                    }
                ?>
                <?php echo $whyHeading; ?>

            </h1>

            
            <p class="about-hero-desc text-[13px] min-[360px]:text-[14px] min-[390px]:text-[15px] sm:text-base md:text-lg lg:text-[18px] xl:text-[19px] text-white/95 font-normal leading-relaxed max-w-xl">
                <?php echo e($section->description ?? 'Because we believe in smarter learning, better skills, and a brighter future.'); ?>

            </p>

            
            <div class="why-cards-grid grid grid-cols-1 min-[520px]:grid-cols-2 gap-2.5 sm:gap-3 lg:gap-3.5 w-full max-w-2xl pt-0">
                <?php
                    $defaultFeatures = [
                        [
                            'title' => 'Expert-Led Courses',
                            'description' => 'Learn from industry experts',
                            'icon' => 'bi-lightning-charge',
                        ],
                        [
                            'title' => 'Trusted Platform',
                            'description' => 'Safe, secure and reliable',
                            'icon' => 'bi-shield-check',
                        ],
                        [
                            'title' => 'Personalized Learning',
                            'description' => 'Learn at your own pace',
                            'icon' => 'bi-bar-chart',
                        ],
                        [
                            'title' => '24/7 Support',
                            'description' => 'Always here to help',
                            'icon' => 'bi-headphones',
                        ],
                    ];
                    $activeFeatures = ($features && $features->count() > 0) ? $features : collect($defaultFeatures);
                ?>

                <?php $__currentLoopData = $activeFeatures; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $feature): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <?php
                        $fTitle = is_array($feature) ? $feature['title'] : $feature->title;
                        $fDesc = is_array($feature) ? $feature['description'] : $feature->description;
                        $rawIcon = is_array($feature) ? ($feature['icon'] ?? '') : ($feature->icon ?? '');
                        $iconClass = !empty($rawIcon) ? (str_starts_with($rawIcon, 'bi-') ? $rawIcon : 'bi-' . $rawIcon) : 'bi-stars';
                    ?>
                    <div class="why-feature-card">
                        <div class="why-card-icon-wrap flex items-center justify-center shrink-0">
                            <i class="bi <?php echo e($iconClass); ?> text-xl text-white"></i>
                        </div>
                        <div class="why-card-content">
                            <h3 class="why-card-title"><?php echo e($fTitle); ?></h3>
                            <p class="why-card-desc"><?php echo e($fDesc); ?></p>
                        </div>
                    </div>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
            </div>

        </div>

        
        <div class="about-right-col why-right-col">
            <div class="about-illustration-box why-illustration-box">
                
                <div class="pointer-events-none absolute inset-0 bg-radial from-white/20 via-[#68C2FF]/20 to-transparent rounded-full filter blur-3xl -z-10 transform scale-90"></div>

                
                <?php
                    $whyImg = (!empty($section?->image) && file_exists(public_path($section->image)))
                        ? asset($section->image)
                        : asset('images/why_choose_bulb_transparent.png');
                ?>
                <img 
                    src="<?php echo e($whyImg); ?>?v=<?php echo e(time()); ?>" 
                    alt="Why Chalkbyte 3D Graphic"
                    class="drop-shadow-[0_20px_45px_rgba(0,0,0,0.3)] select-none pointer-events-none"
                    loading="eager"
                >
            </div>
        </div>

    </div>
</section>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views/sections/why-choose-us.blade.php ENDPATH**/ ?>