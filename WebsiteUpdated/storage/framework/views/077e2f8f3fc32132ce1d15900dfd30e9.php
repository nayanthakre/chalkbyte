<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'faqs' => null,
    'faqSection' => null,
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
    'faqs' => null,
    'faqSection' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<section id="faq" class="relative flex-1 min-h-0 w-full flex flex-col justify-start items-center overflow-visible text-white bg-transparent select-none">
    <div class="faq-hero-container">
        
        
        <div class="faq-header-wrap">
            
            <div class="faq-pill-wrap">
                <span class="faq-pill-badge inline-flex items-center gap-2 px-4 py-1.5 sm:px-5 sm:py-2 rounded-full bg-[#EFF6FF] border border-[#BFDBFE] shadow-sm">
                    <span class="faq-pill-icon w-[18px] h-[18px] sm:w-5 sm:h-5 rounded-full border-[1.5px] border-[#F87171] text-[#EF4444] font-bold flex items-center justify-center text-[11px] sm:text-[12.5px] leading-none flex-shrink-0 bg-white/90">?</span>
                    <span class="faq-pill-text text-xs sm:text-[13.5px] font-extrabold tracking-wider uppercase text-[#0066FF]"><?php echo e($faqSection->badge_title ?? 'FREQUENTLY ASKED QUESTIONS'); ?></span>
                </span>
            </div>

            
            <h1 class="faq-hero-title text-3xl min-[360px]:text-[34px] sm:text-4xl md:text-5xl lg:text-[52px] xl:text-[56px] font-black text-white tracking-tight leading-[1.12]">
                <?php
                    $faqHeading = $faqSection->heading ?? "Got Questions? We Have <span class=\"text-[#68C2FF] drop-shadow-[0_0_24px_rgba(104,194,255,0.45)]\">Answers.</span>";
                    if (!str_contains($faqHeading, '<span') && str_contains($faqHeading, 'Answers.')) {
                        $faqHeading = str_replace('Answers.', '<span class="text-[#68C2FF] drop-shadow-[0_0_24px_rgba(104,194,255,0.45)]">Answers.</span>', $faqHeading);
                    }
                ?>
                <?php echo $faqHeading; ?>

            </h1>

            
            <p class="faq-hero-desc text-[13.5px] min-[360px]:text-[14.5px] sm:text-base md:text-lg lg:text-[18px] text-white/95 font-normal leading-relaxed max-w-2xl mx-auto">
                <?php echo e($faqSection->subheading ?? 'Everything you need to know about our learning methodology, certificates, and student support.'); ?>

            </p>
        </div>

        
        <div 
            x-data="{ activeIndex: null }" 
            class="faq-accordion-list"
        >
            <?php
                $defaultFaqs = [
                    [
                        'question' => 'How does the Chalkbyte learning model work?',
                        'answer' => 'Chalkbyte delivers a hybrid model combining self-paced video modules, interactive cloud-based labs, weekly live mentor sessions, and capstone team projects. You learn at your own pace with continuous guidance from senior industry practitioners.',
                    ],
                    [
                        'question' => 'Do I receive a verified certificate upon course completion?',
                        'answer' => 'Yes! Students who successfully complete their courses and assessments receive an industry-recognized, verified certificate from Chalkbyte upon graduation.',
                    ],
                    [
                        'question' => 'Can I access course materials while working a full-time job?',
                        'answer' => 'Absolutely. Our flexible learning platform allows you to access course materials anytime, anywhere, making it ideal for working professionals.',
                    ],
                    [
                        'question' => 'What prerequisites are required before enrolling?',
                        'answer' => 'Most beginner and intermediate programs require only a passion for technology and a stable computer with internet access. Advanced specializations list recommended foundational knowledge on their course syllabus.',
                    ],
                    [
                        'question' => 'What kind of mentor support is included?',
                        'answer' => 'You get dedicated 1-on-1 mentorship checkpoints, weekly live problem-solving clinics, and 24/7 technical query resolution directly through our community Discord and student portal.',
                    ],
                ];

                // All Active FAQs from Database
                $faqList = ($faqs && $faqs->count() > 0) ? $faqs : collect($defaultFaqs);
            ?>

            <?php $__currentLoopData = $faqList; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $faq): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <?php
                    $q = is_array($faq) ? $faq['question'] : $faq->question;
                    $a = is_array($faq) ? $faq['answer'] : $faq->answer;
                ?>

                <div 
                    class="faq-card group"
                    :class="activeIndex === <?php echo e($index); ?> ? 'faq-card-active' : ''"
                >
                    
                    <button 
                        type="button" 
                        @click="activeIndex = (activeIndex === <?php echo e($index); ?> ? null : <?php echo e($index); ?>)" 
                        class="faq-card-btn"
                        :aria-expanded="(activeIndex === <?php echo e($index); ?>).toString()"
                    >
                        <span class="faq-card-question">
                            <?php echo e($q); ?>

                        </span>

                        <span 
                            class="faq-card-toggle"
                            :class="activeIndex === <?php echo e($index); ?> ? 'is-active' : ''"
                        >
                            
                            <svg x-show="activeIndex === <?php echo e($index); ?>" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                            
                            <svg x-show="activeIndex !== <?php echo e($index); ?>" class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.6" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24">
                                <line x1="12" y1="5" x2="12" y2="19"></line>
                                <line x1="5" y1="12" x2="19" y2="12"></line>
                            </svg>
                        </span>
                    </button>

                    
                    <div 
                        x-show="activeIndex === <?php echo e($index); ?>" 
                        x-collapse 
                        x-cloak 
                        class="faq-card-answer"
                    >
                        <?php
                            $answerLines = [];
                            if (!empty($a)) {
                                $normalized = str_replace(["\r\n", "\r"], "\n", trim($a));
                                $rawBlocks = explode("\n", $normalized);
                                foreach ($rawBlocks as $block) {
                                    $block = trim($block);
                                    if ($block === '') continue;
                                    // Split after full stop followed by space and next starting point
                                    $parts = preg_split('/(?<=[a-zA-Z0-9\)\}\]"\']\.)\s+(?=[A-Z0-9])/u', $block);
                                    foreach ($parts as $part) {
                                        $part = trim($part);
                                        if ($part !== '') {
                                            $answerLines[] = $part;
                                        }
                                    }
                                }
                            }
                        ?>
                        <div class="faq-answer-lines">
                            <?php $__currentLoopData = $answerLines; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $line): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <p class="faq-answer-line"><?php echo e($line); ?></p>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

    </div>
</section>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\sections\faq.blade.php ENDPATH**/ ?>