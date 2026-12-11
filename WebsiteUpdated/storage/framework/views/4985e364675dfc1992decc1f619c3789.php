<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'variant' => 'blue', // green-dot, blue-dot, star, airplane, question, target
    'icon' => null,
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
    'variant' => 'blue', // green-dot, blue-dot, star, airplane, question, target
    'icon' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<span <?php echo e($attributes->merge(['class' => 'inline-flex items-center gap-2 px-4 py-1.5 rounded-full bg-[#EFF6FF] text-[#0866F5] text-xs sm:text-[13px] font-bold tracking-wider uppercase border border-[#DFEAFF] shadow-xs select-none'])); ?>>
    <?php if($variant === 'green-dot'): ?>
        <span class="w-2.5 h-2.5 rounded-full bg-[#16C784] animate-pulse"></span>
    <?php elseif($variant === 'blue-dot'): ?>
        <span class="w-2.5 h-2.5 rounded-full bg-[#0866F5]"></span>
    <?php elseif($variant === 'star'): ?>
        <svg class="w-3.5 h-3.5 text-[#0866F5] fill-current" viewBox="0 0 24 24">
            <polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/>
        </svg>
    <?php elseif($variant === 'airplane'): ?>
        <svg class="w-3.5 h-3.5 text-[#0866F5]" fill="currentColor" viewBox="0 0 24 24">
            <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
        </svg>
    <?php elseif($variant === 'question'): ?>
        <svg class="w-3.5 h-3.5 text-[#0866F5]" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
            <circle cx="12" cy="12" r="10"></circle>
            <path d="M9.09 9a3 3 0 0 1 5.83 1c0 2-3 3-3 3"></path>
            <line x1="12" y1="17" x2="12.01" y2="17"></line>
        </svg>
    <?php elseif($variant === 'target'): ?>
        <span class="text-sm">🎯</span>
    <?php elseif($icon): ?>
        <?php echo e($icon); ?>

    <?php endif; ?>

    <span><?php echo e($slot); ?></span>
</span>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\components\badge.blade.php ENDPATH**/ ?>