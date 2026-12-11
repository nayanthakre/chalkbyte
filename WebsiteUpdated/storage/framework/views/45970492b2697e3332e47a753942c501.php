<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'shape' => 'rounded-square', // rounded-square, circle
    'size' => 'md', // sm, md, lg, xl
    'gradient' => 'blue', // blue, subtle, light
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
    'shape' => 'rounded-square', // rounded-square, circle
    'size' => 'md', // sm, md, lg, xl
    'gradient' => 'blue', // blue, subtle, light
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
    'sm' => 'w-10 h-10 rounded-xl',
    'md' => 'w-13 h-13 sm:w-14 sm:h-14 rounded-2xl',
    'lg' => 'w-15 h-15 sm:w-16 sm:h-16 rounded-[20px]',
    'xl' => 'w-22 h-22 rounded-[24px]',
][$size] ?? 'w-13 h-13 sm:w-14 sm:h-14 rounded-2xl';

if ($shape === 'circle') {
    $shapeClass = 'rounded-full';
} else {
    $shapeClass = '';
}

$bgStyles = [
    'blue' => 'background: linear-gradient(135deg, #4CA0FF, #0759ED); color: #ffffff; box-shadow: 0 10px 20px -3px rgba(7, 89, 237, 0.35);',
    'subtle' => 'background: #EFF6FF; color: #0866F5; border: 1px solid #DFEAFF;',
    'solid-blue' => 'background: #0866F5; color: #ffffff;',
][$gradient] ?? 'background: linear-gradient(135deg, #4CA0FF, #0759ED); color: #ffffff;';
?>

<div <?php echo e($attributes->merge(['class' => "flex items-center justify-center flex-shrink-0 transition-transform duration-300 hover:scale-105 $sizeClasses $shapeClass"])); ?> style="<?php echo e($bgStyles); ?>">
    <?php echo e($slot); ?>

</div>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\components\icon-box.blade.php ENDPATH**/ ?>