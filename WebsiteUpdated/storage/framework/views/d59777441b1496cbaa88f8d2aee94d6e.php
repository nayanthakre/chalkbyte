<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'title' => '',
    'value' => '',
    'href' => null,
    'icon' => 'mail', // mail, phone, map
    'hasDivider' => true,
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
    'value' => '',
    'href' => null,
    'icon' => 'mail', // mail, phone, map
    'hasDivider' => true,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div class="space-y-6">
    <div class="flex items-center gap-5 sm:gap-6">
        <div class="w-14 h-14 sm:w-16 sm:h-16 rounded-full flex items-center justify-center text-white flex-shrink-0 shadow-md transition-transform duration-300 hover:scale-105" style="background: linear-gradient(135deg, #1479FF, #0063ED); box-shadow: 0 10px 20px -3px rgba(20, 121, 255, 0.4);">
            <?php if($icon === 'mail'): ?>
                <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"></path>
                </svg>
            <?php elseif($icon === 'phone'): ?>
                <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 6.75c0 8.284 6.716 15 15 15h2.25a2.25 2.25 0 002.25-2.25v-1.372c0-.516-.351-.966-.852-1.091l-4.423-1.106c-.44-.11-.902.055-1.173.417l-.97 1.293c-.282.376-.769.542-1.21.38a12.035 12.035 0 01-7.143-7.143c-.162-.441.004-.928.38-1.21l1.293-.97c.363-.271.527-.734.417-1.173L6.963 3.102a1.125 1.125 0 00-1.091-.852H4.5A2.25 2.25 0 002.25 4.5v2.25z"></path>
                </svg>
            <?php elseif($icon === 'map'): ?>
                <svg class="w-6 h-6 sm:w-7 sm:h-7" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z"></path>
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25S4.5 17.642 4.5 10.5a7.5 7.5 0 1115 0z"></path>
                </svg>
            <?php else: ?>
                <?php echo e($slot); ?>

            <?php endif; ?>
        </div>

        <div class="space-y-1">
            <h4 class="text-lg sm:text-xl font-bold text-[#0B1745] tracking-tight"><?php echo e($title); ?></h4>
            <?php if($href): ?>
                <a href="<?php echo e($href); ?>" class="text-base sm:text-lg text-[#0866F5] hover:underline font-medium break-all">
                    <?php echo e($value); ?>

                </a>
            <?php else: ?>
                <p class="text-base sm:text-lg text-[#52658F] font-medium leading-snug">
                    <?php echo e($value); ?>

                </p>
            <?php endif; ?>
        </div>
    </div>

    <?php if($hasDivider): ?>
        <hr class="border-t border-[#DFEAFF]">
    <?php endif; ?>
</div>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\components\contact-info-item.blade.php ENDPATH**/ ?>