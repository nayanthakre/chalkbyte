<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => '',
    'subtitle' => null,
    'icon' => null,
    'layout' => 'horizontal', // horizontal (for About), compact (for Why Choose Us)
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
    'title' => '',
    'subtitle' => null,
    'icon' => null,
    'layout' => 'horizontal', // horizontal (for About), compact (for Why Choose Us)
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div <?php echo e($attributes->merge(['class' => 'bg-white rounded-[22px] border border-[#DFEAFF] p-5 sm:p-6 shadow-soft-card hover:shadow-soft-hover hover:border-[#1479FF]/40 transition-all duration-300 transform hover:-translate-y-1'])); ?>>
    <?php if($layout === 'compact'): ?>
        
        <div class="flex flex-col items-center text-center space-y-3">
            <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-full flex items-center justify-center text-white shadow-md transform group-hover:scale-110 transition-transform" style="background: linear-gradient(135deg, #1479FF, #0063ED);">
                <?php if($icon): ?>
                    <?php echo e($icon); ?>

                <?php endif; ?>
            </div>
            <div>
                <h4 class="text-sm sm:text-base font-bold text-[#0B1745] tracking-tight"><?php echo e($title); ?></h4>
                <?php if($subtitle): ?>
                    <p class="text-xs sm:text-[13px] text-[#52658F] mt-1"><?php echo e($subtitle); ?></p>
                <?php endif; ?>
            </div>
        </div>
    <?php else: ?>
        
        <div class="flex items-center gap-3.5">
            <div class="w-12 h-12 rounded-2xl flex items-center justify-center flex-shrink-0 text-[#0866F5] bg-[#EFF6FF] border border-[#DFEAFF]">
                <?php if($icon): ?>
                    <?php echo e($icon); ?>

                <?php endif; ?>
            </div>
            <div>
                <h4 class="text-base font-bold text-[#0B1745] tracking-tight leading-snug"><?php echo e($title); ?></h4>
                <?php if($subtitle): ?>
                    <p class="text-xs sm:text-sm text-[#52658F] mt-0.5 leading-snug"><?php echo e($subtitle); ?></p>
                <?php endif; ?>
            </div>
        </div>
    <?php endif; ?>
</div>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\components\feature-card.blade.php ENDPATH**/ ?>