<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'id' => 1,
    'question' => '',
    'answer' => '',
    'isOpen' => false,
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
    'id' => 1,
    'question' => '',
    'answer' => '',
    'isOpen' => false,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<div 
    x-data="{ open: <?php echo e($isOpen ? 'true' : 'false'); ?> }"
    class="bg-white rounded-[20px] border border-[#DFEAFF] overflow-hidden transition-all duration-300 shadow-soft-card"
    :class="open ? 'shadow-faq-active border-[#1479FF]/40' : 'hover:border-[#1479FF]/30'"
>
    
    <button 
        type="button" 
        @click="open = !open" 
        class="w-full flex items-center justify-between text-left p-5 sm:px-7 sm:py-5 transition-colors duration-200 select-none cursor-pointer focus:outline-none"
        :class="open ? 'bg-[#EFF6FF]' : 'bg-white hover:bg-[#F9FBFF]'"
        :aria-expanded="open.toString()"
    >
        <span 
            class="text-base sm:text-lg font-bold transition-colors duration-200 pr-4 leading-snug"
            :class="open ? 'text-[#0866F5]' : 'text-[#0B1745]'"
        >
            <?php echo e($question); ?>

        </span>

        <span 
            class="w-8 h-8 sm:w-9 sm:h-9 rounded-full flex items-center justify-center flex-shrink-0 transition-transform duration-200"
            :class="open ? 'bg-[#0866F5] text-white' : 'bg-[#EFF6FF] text-[#0866F5] border border-[#DFEAFF]'"
        >
            
            <svg x-show="open" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 12h-15"></path>
            </svg>
            
            <svg x-show="!open" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"></path>
            </svg>
        </span>
    </button>

    
    <div 
        x-show="open" 
        x-collapse 
        x-cloak 
        class="px-5 pb-6 pt-3.5 sm:px-7 sm:pb-7 bg-white border-t border-[#DFEAFF]/60"
    >
        <p class="text-base text-[#52658F] leading-relaxed font-normal">
            <?php echo e($answer); ?>

        </p>
    </div>
</div>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\components\faq-item.blade.php ENDPATH**/ ?>