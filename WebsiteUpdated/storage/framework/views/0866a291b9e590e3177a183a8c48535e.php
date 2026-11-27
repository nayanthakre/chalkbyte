<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames(([
    'settings' => null,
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
    'settings' => null,
]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<section id="contact" class="relative flex-1 min-h-0 w-full flex flex-col justify-start md:justify-center overflow-visible md:overflow-hidden text-white bg-transparent select-none m-0 p-0">
    <div class="contact-hero-container">
        
        
        
        
        <div class="contact-left-col">
            
            
            <div>
                <span class="inline-flex items-center gap-2.5 px-4 py-2 rounded-full border border-white/40 bg-white/10 backdrop-blur-md text-white text-sm sm:text-[15px] font-bold tracking-wide shadow-sm">
                    <span class="w-6 h-6 rounded-full bg-[#1479FF] flex items-center justify-center text-white shrink-0 shadow-xs">
                        
                        <svg class="w-3 h-3 transform -rotate-45 translate-x-[-0.5px]" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                        </svg>
                    </span>
                    <span>Get in Touch</span>
                </span>
            </div>

            
            <h1 class="contact-hero-title text-4xl sm:text-5xl md:text-6xl lg:text-[62px] xl:text-[68px] font-black text-white tracking-tight leading-[1.08]">
                Contact <span class="text-[#68C2FF] drop-shadow-[0_0_28px_rgba(104,194,255,0.45)]">Us</span>
            </h1>

            
            <div class="space-y-2 contact-subhead-wrap">
                <p class="text-xl sm:text-2xl lg:text-[24px] font-bold text-white tracking-tight">
                    Have questions? We're here to help!
                </p>
                <p class="text-base sm:text-lg lg:text-[18px] text-white/95 font-normal leading-relaxed max-w-lg">
                    Reach out to us for any inquiries, and we'll get back to you shortly.
                </p>
            </div>

            
            <div class="space-y-4 sm:space-y-5 contact-info-wrap">
                
                
                <div class="flex items-center gap-4 group">
                    <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-white/15 border border-white/25 backdrop-blur-md flex items-center justify-center shrink-0 text-white shadow-sm transition-all duration-200 group-hover:scale-105 group-hover:bg-white/25">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M20 4H4c-1.1 0-1.99.9-1.99 2L2 18c0 1.1.9 2 2 2h16c1.1 0 2-.9 2-2V6c0-1.1-.9-2-2-2zm0 4l-8 5-8-5V6l8 5 8-5v2z"/>
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <h4 class="text-base sm:text-lg font-bold text-white leading-tight">
                            Email Us
                        </h4>
                        <a href="mailto:<?php echo e($settings->email ?? 'info@chalkbyte.tech'); ?>" class="text-sm sm:text-base lg:text-[17px] font-semibold text-[#68C2FF] hover:underline transition-colors block">
                            <?php echo e($settings->email ?? 'info@chalkbyte.tech'); ?>

                        </a>
                    </div>
                </div>

                
                <div class="flex items-center gap-4 group">
                    <div class="w-12 h-12 sm:w-13 sm:h-13 rounded-full bg-white/15 border border-white/25 backdrop-blur-md flex items-center justify-center shrink-0 text-white shadow-sm transition-all duration-200 group-hover:scale-105 group-hover:bg-white/25">
                        <svg class="w-5 h-5 sm:w-6 sm:h-6 text-white" fill="currentColor" viewBox="0 0 24 24">
                            <path d="M12 2C8.13 2 5 5.13 5 9c0 5.25 7 13 7 13s7-7.75 7-13c0-3.87-3.13-7-7-7zm0 9.5c-1.38 0-2.5-1.12-2.5-2.5s1.12-2.5 2.5-2.5 2.5 1.12 2.5 2.5-1.12 2.5-2.5 2.5z"/>
                        </svg>
                    </div>
                    <div class="space-y-0.5">
                        <h4 class="text-base sm:text-lg font-bold text-white leading-tight">
                            Our Location
                        </h4>
                        <p class="text-sm sm:text-base font-normal text-white/90 leading-snug max-w-md">
                            <?php echo e($settings->address ?? '2nd floor morey sadan, opp. Bajaj KTM showroom, Nagpur, Maharashtra 440001'); ?>

                        </p>
                    </div>
                </div>

            </div>

        </div>

        
        
        
        <div class="contact-right-col">
            <div 
                x-data="{
                    name: '<?php echo e(old('name', '')); ?>',
                    email: '<?php echo e(old('email', '')); ?>',
                    subject: '<?php echo e(old('subject', '')); ?>',
                    message: '<?php echo e(old('message', '')); ?>',
                    loading: false,
                    successMessage: '<?php echo e(session('contact_success', '')); ?>',
                    errorMessage: '',
                    fieldErrors: {},

                    async submitForm(e) {
                        this.errorMessage = '';
                        this.fieldErrors = {};

                        if (!this.$refs.contactForm.checkValidity()) {
                            this.$refs.contactForm.reportValidity();
                            return;
                        }

                        this.loading = true;

                        const formData = new FormData(this.$refs.contactForm);

                        try {
                            const response = await fetch('<?php echo e(route('contact.submit')); ?>', {
                                method: 'POST',
                                headers: {
                                    'X-Requested-With': 'XMLHttpRequest',
                                    'Accept': 'application/json',
                                    'X-CSRF-TOKEN': '<?php echo e(csrf_token()); ?>'
                                },
                                body: formData
                            });

                            const result = await response.json().catch(() => ({}));

                            if (response.ok && result.success) {
                                this.successMessage = result.message || 'Thank you! Your message has been sent successfully.';
                                this.name = '';
                                this.email = '';
                                this.subject = '';
                                this.message = '';
                                this.$refs.contactForm.reset();
                            } else if (response.status === 422) {
                                this.fieldErrors = result.errors || {};
                                this.errorMessage = result.message || 'Please fix the errors indicated below.';
                            } else {
                                this.$refs.contactForm.submit();
                            }
                        } catch (err) {
                            this.$refs.contactForm.submit();
                        } finally {
                            this.loading = false;
                        }
                    }
                }"
                @prefill-contact.window="if ($event.detail?.subject) { subject = $event.detail.subject; }"
                class="contact-form-card bg-white rounded-[24px] p-6 sm:p-7 lg:p-7 shadow-[0_20px_50px_rgba(0,0,0,0.22)] border border-white/20 text-[#0B1745] relative w-full"
            >
                
                <h3 class="text-xl sm:text-2xl font-[800] text-[#0B1745] tracking-tight mb-4">
                    Send Us a Message
                </h3>

                
                <div 
                    x-show="successMessage" 
                    x-cloak
                    x-transition:enter="transition ease-out duration-200"
                    x-transition:enter-start="opacity-0 -translate-y-2"
                    x-transition:enter-end="opacity-100 translate-y-0"
                    class="mb-3.5 p-3 bg-[#EFFDF5] border border-[#16C784]/40 rounded-[12px] flex items-start justify-between gap-3"
                >
                    <div class="flex items-center gap-2.5">
                        <div class="w-6 h-6 rounded-full bg-[#16C784] text-white flex items-center justify-center shrink-0">
                            <svg class="w-3.5 h-3.5 stroke-[3]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <polyline points="20 6 9 17 4 12"></polyline>
                            </svg>
                        </div>
                        <p class="text-[#0B1745] font-semibold text-xs sm:text-sm" x-text="successMessage">
                            <?php echo e(session('contact_success')); ?>

                        </p>
                    </div>
                    <button type="button" @click="successMessage = ''" class="text-[#52658F] hover:text-[#0B1745] p-1">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                    </button>
                </div>

                
                <?php if(isset($errors) && $errors->any()): ?>
                    <div class="mb-3.5 p-3 bg-red-50 border border-red-200 rounded-[12px]">
                        <div class="flex items-start gap-2.5">
                            <div class="w-6 h-6 rounded-full bg-red-500 text-white flex items-center justify-center shrink-0 mt-0.5">
                                <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><line x1="18" y1="6" x2="6" y2="18"></line><line x1="6" y1="6" x2="18" y2="18"></line></svg>
                            </div>
                            <div>
                                <h4 class="text-xs sm:text-sm font-bold text-red-800">Please correct the following:</h4>
                                <ul class="list-disc list-inside text-xs text-red-600 mt-1 space-y-0.5">
                                    <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <li><?php echo e($error); ?></li>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </ul>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>

                <div 
                    x-show="errorMessage && Object.keys(fieldErrors).length > 0" 
                    x-cloak
                    class="mb-3.5 p-3 bg-red-50 border border-red-200 rounded-[12px]"
                >
                    <p class="text-xs sm:text-sm font-bold text-red-800" x-text="errorMessage"></p>
                </div>

                
                <form 
                    x-ref="contactForm"
                    action="<?php echo e(route('contact.submit')); ?>" 
                    method="POST" 
                    @submit.prevent="submitForm($event)"
                    class="space-y-3 sm:space-y-3.5"
                >
                    <?php echo csrf_field(); ?>

                    
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 sm:gap-3.5">
                        
                        
                        <div class="space-y-1">
                            <label for="contact_name" class="block text-xs sm:text-sm font-bold text-[#0B1745]">
                                Full Name <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="text" 
                                id="contact_name" 
                                name="name" 
                                x-model="name"
                                required
                                placeholder="e.g. Alex Morgan"
                                class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#DCE8FF] focus:border-[#1479FF] focus:ring-2 focus:ring-[#1479FF]/20 text-xs sm:text-sm text-[#0B1745] placeholder-[#9BB2DB] transition-all outline-none bg-white shadow-xs"
                                :class="fieldErrors.name ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : ''"
                            >
                            <template x-if="fieldErrors.name">
                                <p class="text-[11px] text-red-500 font-medium" x-text="fieldErrors.name[0]"></p>
                            </template>
                        </div>

                        
                        <div class="space-y-1">
                            <label for="contact_email" class="block text-xs sm:text-sm font-bold text-[#0B1745]">
                                Email Address <span class="text-red-500">*</span>
                            </label>
                            <input 
                                type="email" 
                                id="contact_email" 
                                name="email" 
                                x-model="email"
                                required
                                placeholder="alex@domain.com"
                                class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#DCE8FF] focus:border-[#1479FF] focus:ring-2 focus:ring-[#1479FF]/20 text-xs sm:text-sm text-[#0B1745] placeholder-[#9BB2DB] transition-all outline-none bg-white shadow-xs"
                                :class="fieldErrors.email ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : ''"
                            >
                            <template x-if="fieldErrors.email">
                                <p class="text-[11px] text-red-500 font-medium" x-text="fieldErrors.email[0]"></p>
                            </template>
                        </div>

                    </div>

                    
                    <div class="space-y-1">
                        <label for="contact_subject" class="block text-xs sm:text-sm font-bold text-[#0B1745]">
                            Subject <span class="text-red-500">*</span>
                        </label>
                        <input 
                            type="text" 
                            id="contact_subject" 
                            name="subject" 
                            x-model="subject"
                            required
                            placeholder="e.g. Course Information"
                            class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#DCE8FF] focus:border-[#1479FF] focus:ring-2 focus:ring-[#1479FF]/20 text-xs sm:text-sm text-[#0B1745] placeholder-[#9BB2DB] transition-all outline-none bg-white shadow-xs"
                            :class="fieldErrors.subject ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : ''"
                        >
                        <template x-if="fieldErrors.subject">
                            <p class="text-[11px] text-red-500 font-medium" x-text="fieldErrors.subject[0]"></p>
                        </template>
                    </div>

                    
                    <div class="space-y-1">
                        <label for="contact_message" class="block text-xs sm:text-sm font-bold text-[#0B1745]">
                            Your Message <span class="text-red-500">*</span>
                        </label>
                        <textarea 
                            id="contact_message" 
                            name="message" 
                            x-model="message"
                            rows="3" 
                            required
                            placeholder="Tell us how we can help..."
                            class="w-full px-3.5 py-2.5 rounded-[10px] border border-[#DCE8FF] focus:border-[#1479FF] focus:ring-2 focus:ring-[#1479FF]/20 text-xs sm:text-sm text-[#0B1745] placeholder-[#9BB2DB] transition-all outline-none bg-white resize-none shadow-xs"
                            :class="fieldErrors.message ? 'border-red-400 focus:border-red-500 focus:ring-red-200' : ''"
                        ></textarea>
                        <template x-if="fieldErrors.message">
                            <p class="text-[11px] text-red-500 font-medium" x-text="fieldErrors.message[0]"></p>
                        </template>
                    </div>

                    
                    <div class="pt-1">
                        <button 
                            type="submit" 
                            :disabled="loading"
                            class="w-full py-3 px-6 rounded-[12px] text-white font-bold text-sm sm:text-base transition-all duration-200 flex items-center justify-center gap-2 cursor-pointer disabled:opacity-75 disabled:cursor-not-allowed shadow-[0_10px_22px_-3px_rgba(20,121,255,0.4)] hover:shadow-[0_14px_26px_-3px_rgba(20,121,255,0.5)] transform hover:-translate-y-0.5 active:translate-y-0"
                            style="background-color: #1479FF;"
                        >
                            
                            <svg x-show="loading" x-cloak class="animate-spin -ml-1 mr-2 h-4 w-4 text-white" fill="none" viewBox="0 0 24 24">
                                <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                            </svg>

                            
                            <svg x-show="!loading" class="w-4 h-4 transform -rotate-45 translate-x-[-1px] text-white" fill="currentColor" viewBox="0 0 24 24">
                                <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                            </svg>

                            <span x-text="loading ? 'Sending Message...' : 'Send Message'">
                                Send Message
                            </span>
                        </button>
                    </div>

                </form>

            </div>
        </div>

    </div>
</section>
<?php /**PATH D:\Tushar\CharactorAdd\CharactorAdd\WebsiteChalkbyte\resources\views/sections/contact.blade.php ENDPATH**/ ?>