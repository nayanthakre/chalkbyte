<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'href' => null,
    'icon' => 'arrow',
    'size' => 'default', // default, sm, lg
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
    'href' => null,
    'icon' => 'arrow',
    'size' => 'default', // default, sm, lg
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<?php
$sizeClasses = [
    'sm' => 'px-5 py-2.5 text-sm',
    'default' => 'px-7 py-3.5 text-base',
    'lg' => 'px-8 sm:px-9 py-4 text-lg',
][$size] ?? 'px-7 py-3.5 text-base';

$baseClasses = 'inline-flex items-center justify-center gap-2.5 rounded-full text-white font-semibold tracking-wide transition-all duration-300 transform hover:-translate-y-0.5 hover:shadow-button-glow active:translate-y-0 select-none';
$gradientStyle = 'background: linear-gradient(135deg, #1479FF, #0063ED); box-shadow: 0 10px 25px -4px rgba(20, 121, 255, 0.45);';
?>

<?php if($href): ?>
    <a href="<?php echo e($href); ?>" <?php echo e($attributes->merge(['class' => "$baseClasses $sizeClasses"])); ?> style="<?php echo e($gradientStyle); ?>">
        <span><?php echo e($slot); ?></span>
        <?php if($icon === 'arrow'): ?>
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
            </svg>
        <?php endif; ?>
    </a>
<?php else: ?>
    <button <?php echo e($attributes->merge(['type' => 'submit', 'class' => "$baseClasses $sizeClasses"])); ?> style="<?php echo e($gradientStyle); ?>">
        <span><?php echo e($slot); ?></span>
        <?php if($icon === 'arrow'): ?>
            <svg class="w-4 h-4 transition-transform duration-200 group-hover:translate-x-1" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"></path>
            </svg>
        <?php endif; ?>
    </button>
<?php endif; ?>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\components\cta-button.blade.php ENDPATH**/ ?>