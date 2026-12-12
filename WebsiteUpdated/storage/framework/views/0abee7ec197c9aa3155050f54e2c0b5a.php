<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'visionMission' => null,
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
    'visionMission' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<section id="vision-mission" class="relative flex-1 min-h-0 w-full flex flex-col justify-start md:justify-center overflow-visible md:overflow-hidden text-white bg-transparent select-none">
    <div class="vm-hero-container">
        
        
        <div class="vm-header-wrap">
            
            <div>
                <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full border border-white/40 bg-white/10 backdrop-blur-md text-white text-xs sm:text-[13px] font-bold tracking-wide shadow-sm">
                    <span class="text-sm">🎯</span>
                    <span><?php echo e($visionMission->badge_title ?? 'Our Core Pillars'); ?></span>
                </span>
            </div>

            
            <h1 class="vm-hero-title text-3xl min-[360px]:text-[34px] sm:text-4xl md:text-5xl lg:text-[54px] xl:text-[58px] font-black text-white tracking-tight leading-[1.12]">
                <?php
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
                ?>
                <?php echo $vmHeading; ?>

            </h1>

            
            <p class="vm-hero-desc text-[13px] min-[360px]:text-[14px] min-[390px]:text-[15px] sm:text-base md:text-lg lg:text-[18px] text-white/95 font-normal leading-relaxed max-w-2xl mx-auto">
                <?php echo e($visionMission->subheading ?? 'Our foundational philosophy centers on bridging skill gaps and enabling transformative career opportunities for all.'); ?>

            </p>
        </div>

        
        <div class="vm-cards-grid">
            
            
            <div class="vm-card group">
                
                <div class="vm-card-header">
                    <?php
                        $vIcon = (!empty($visionMission?->vision_image) && file_exists(public_path($visionMission->vision_image)))
                            ? asset($visionMission->vision_image)
                            : asset('images/vm_eye_icon_perfect.png');
                    ?>
                    <div class="vm-card-icon-wrap">
                        <img src="<?php echo e($vIcon); ?>?v=<?php echo e(time()); ?>" alt="Vision Eye Icon" class="w-full h-full object-contain">
                    </div>
                    <div class="vm-card-titles">
                        <h3 class="vm-card-title">
                            <?php echo e($visionMission->vision_title ?? 'Our Vision'); ?>

                        </h3>
                        <p class="vm-card-subtitle">
                            <?php echo e($visionMission->vision_subtitle ?? 'Where we are guiding the future'); ?>

                        </p>
                    </div>
                </div>

                
                <p class="vm-card-desc">
                    <?php echo e($visionMission->vision_description ?? 'To be the world’s most trusted and transformative educational platform, empowering every learner regardless of geography to unlock economic opportunity through high-impact skills.'); ?>

                </p>

                
                <div class="vm-checklist">
                    <?php
                        $visionPoints = is_array($visionMission?->vision_points) 
                            ? $visionMission->vision_points 
                            : [
                                'Global accessibility without geographic barriers',
                                'Lifelong upskilling pathways',
                                'Fostering diverse tech talent',
                            ];
                    ?>
                    <?php $__currentLoopData = $visionPoints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="vm-point-item">
                            <div class="vm-point-icon">
                                <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span class="vm-point-text">
                                <?php echo e($point); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

            
            <div class="vm-card group">
                
                <div class="vm-card-header">
                    <?php
                        $mIcon = (!empty($visionMission?->mission_image) && file_exists(public_path($visionMission->mission_image)))
                            ? asset($visionMission->mission_image)
                            : asset('images/vm_target_icon_perfect.png');
                    ?>
                    <div class="vm-card-icon-wrap">
                        <img src="<?php echo e($mIcon); ?>?v=<?php echo e(time()); ?>" alt="Mission Target Icon" class="w-full h-full object-contain">
                    </div>
                    <div class="vm-card-titles">
                        <h3 class="vm-card-title">
                            <?php echo e($visionMission->mission_title ?? 'Our Mission'); ?>

                        </h3>
                        <p class="vm-card-subtitle">
                            <?php echo e($visionMission->mission_subtitle ?? 'How we deliver value every day'); ?>

                        </p>
                    </div>
                </div>

                
                <p class="vm-card-desc">
                    <?php echo e($visionMission->mission_description ?? 'To deliver rigorous, accessible, and outcome-oriented education by combining top-tier industry practitioners with cutting-edge learning technologies and compassionate student support.'); ?>

                </p>

                
                <div class="vm-checklist">
                    <?php
                        $missionPoints = is_array($visionMission?->mission_points) 
                            ? $visionMission->mission_points 
                            : [
                                'Curriculum co-created with high-growth employers',
                                'Zero-compromise instructional quality and practical rigor',
                                'Guaranteed portfolio development with demonstrable code',
                            ];
                    ?>
                    <?php $__currentLoopData = $missionPoints; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $point): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="vm-point-item">
                            <div class="vm-point-icon">
                                <svg class="w-4 h-4 sm:w-4.5 sm:h-4.5" fill="none" stroke="currentColor" stroke-width="2.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                    <polyline points="20 6 9 17 4 12"></polyline>
                                </svg>
                            </div>
                            <span class="vm-point-text">
                                <?php echo e($point); ?>

                            </span>
                        </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>

        </div>

    </div>
</section>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views/sections/vision-mission.blade.php ENDPATH**/ ?>