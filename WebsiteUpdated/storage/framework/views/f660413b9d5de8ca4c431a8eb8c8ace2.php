<?php $attributes ??= new \Illuminate\View\ComponentAttributeBag;

$__newAttributes = [];
$__propNames = \Illuminate\View\ComponentAttributeBag::extractPropNames((['settings' => null]));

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

foreach (array_filter((['settings' => null]), 'is_string', ARRAY_FILTER_USE_KEY) as $__key => $__value) {
    $$__key = $$__key ?? $__value;
}

$__defined_vars = get_defined_vars();

foreach ($attributes->all() as $__key => $__value) {
    if (array_key_exists($__key, $__defined_vars)) unset($$__key);
}

unset($__defined_vars); ?>

<footer id="footer" class="relative overflow-hidden text-white pt-12 sm:pt-14 lg:pt-16 pb-6 bg-[#07153D]">
    
    <div class="absolute inset-0 bg-cover bg-center opacity-30 mix-blend-luminosity pointer-events-none" style="background-image: url('<?php echo e(asset('images/footer_backdrop_hd.jpg')); ?>');"></div>

    
    <div class="absolute inset-0 bg-gradient-to-r from-[#061234]/95 via-[#0A2058]/88 to-[#061234]/95 pointer-events-none"></div>
    <div class="absolute -top-24 right-1/4 w-[450px] h-[300px] bg-[#1479FF]/15 rounded-full blur-[90px] pointer-events-none"></div>
    <div class="absolute -bottom-20 left-10 w-[380px] h-[250px] bg-[#0052cc]/15 rounded-full blur-[90px] pointer-events-none"></div>

    <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 relative z-10">
        
        <div class="flex flex-col lg:flex-row items-start gap-5 xl:gap-6 pb-10">
            
            
            <div class="w-full lg:w-[30%] flex flex-col justify-between pr-0 lg:pr-4 py-1">
                <div>
                    
                    <a href="<?php echo e(route('home')); ?>" class="flex items-center group focus:outline-none inline-flex" aria-label="Chalkbyte Home">
                        <img src="<?php echo e(asset('images/chalkbyte-logo-white.svg')); ?>" alt="Chalkbyte" class="h-16 sm:h-20 w-auto object-contain transition-transform duration-300 group-hover:scale-105" style="max-height: 76px;">
                    </a>

                    
                    <p class="text-[#9BB2DB] text-sm leading-relaxed max-w-sm mt-3.5">
                        <?php echo e($settings->footer_text ?? 'Empowering learners with industry-focused education, practical skills, and career-transforming opportunities.'); ?>

                    </p>
                </div>
            </div>

            
            <div class="hidden lg:block w-[1px] bg-white/15 self-stretch my-2 shrink-0"></div>

            
            <div class="w-full sm:w-[48%] lg:w-[19%] xl:w-[20%] backdrop-blur-md bg-white/[0.04] border border-white/10 rounded-2xl p-5 xl:p-6 flex flex-col justify-between shadow-[0_8px_30px_rgb(0,0,0,0.12)]">
                <div>
                    <h4 class="text-base font-bold text-white mb-3.5 tracking-normal">Quick Links</h4>
                    <ul class="space-y-2.5">
                        <li>
                            <a href="<?php echo e(route('home')); ?>" class="group flex items-center text-[13.5px] text-[#9BB2DB] hover:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5 text-[#1479FF] mr-2 shrink-0 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                                <span>Home</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('about')); ?>" class="group flex items-center text-[13.5px] text-[#9BB2DB] hover:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5 text-[#1479FF] mr-2 shrink-0 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                                <span>About Us</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('why-choose-us')); ?>" class="group flex items-center text-[13.5px] text-[#9BB2DB] hover:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5 text-[#1479FF] mr-2 shrink-0 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                                <span>Why Choose Us</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('vision-mission')); ?>" class="group flex items-center text-[13.5px] text-[#9BB2DB] hover:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5 text-[#1479FF] mr-2 shrink-0 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                                <span>Vision &amp; Mission</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('faq')); ?>" class="group flex items-center text-[13.5px] text-[#9BB2DB] hover:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5 text-[#1479FF] mr-2 shrink-0 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                                <span>FAQ</span>
                            </a>
                        </li>
                        <li>
                            <a href="<?php echo e(route('contact')); ?>" class="group flex items-center text-[13.5px] text-[#9BB2DB] hover:text-white transition-colors duration-200">
                                <svg class="w-3.5 h-3.5 text-[#1479FF] mr-2 shrink-0 transform group-hover:translate-x-0.5 transition-transform" fill="none" stroke="currentColor" stroke-width="2.5" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                                </svg>
                                <span>Contact Us</span>
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            
            <div class="w-full sm:w-[48%] lg:w-[22%] xl:w-[21%] backdrop-blur-md bg-white/[0.04] border border-white/10 rounded-2xl p-5 xl:p-6 flex flex-col justify-between shadow-[0_8px_30px_rgb(0,0,0,0.12)]">
                <div>
                    <h4 class="text-base font-bold text-white mb-4 tracking-normal">Our Learning</h4>
                    <ul class="space-y-4">
                        <li class="flex items-center gap-3 text-[13.5px] text-[#D1E0F5]">
                            <div class="text-[#1479FF] shrink-0">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 3L1 9l11 6 9-4.91V17h2V9L12 3zm0 8.73L4.27 9 12 4.79 19.73 9 12 11.73zM6 13.5v3.74c0 2.21 2.69 4.01 6 4.01s6-1.8 6-4.01V13.5c-1.57 1.08-3.7 1.75-6 1.75s-4.43-.67-6-1.75z"/>
                                </svg>
                            </div>
                            <span>Online Learning</span>
                        </li>
                        <li class="flex items-center gap-3 text-[13.5px] text-[#D1E0F5]">
                            <div class="text-[#1479FF] shrink-0">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M21.58 7.19a2.5 2.5 0 00-1.76-1.77C18.26 5 12 5 12 5s-6.26 0-7.82.42A2.5 2.5 0 002.42 7.19C2 8.75 2 12 2 12s0 3.25.42 4.81a2.5 2.5 0 001.76 1.77C5.74 19 12 19 12 19s6.26 0 7.82-.42a2.5 2.5 0 001.76-1.77C22 15.25 22 12 22 12s0-3.25-.42-4.81zM10 15V9l5.2 3L10 15z"/>
                                </svg>
                            </div>
                            <span>Expert Instructors</span>
                        </li>
                        <li class="flex items-center gap-3 text-[13.5px] text-[#D1E0F5]">
                            <div class="text-[#1479FF] shrink-0">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M3.5 18.5a1 1 0 100 2h17a1 1 0 100-2h-17zM7.5 13.5a1.5 1.5 0 013 0v3a1.5 1.5 0 01-3 0v-3zm5-5a1.5 1.5 0 013 0v8a1.5 1.5 0 01-3 0v-8zm5-4a1.5 1.5 0 013 0v12a1.5 1.5 0 01-3 0v-12z"/>
                                </svg>
                            </div>
                            <span>Career Growth</span>
                        </li>
                        <li class="flex items-center gap-3 text-[13.5px] text-[#D1E0F5]">
                            <div class="text-[#1479FF] shrink-0">
                                <svg class="w-5 h-5 fill-current" viewBox="0 0 24 24">
                                    <path d="M12 17.27L18.18 21l-1.64-7.03L22 9.24l-7.19-.61L12 2 9.19 8.63 2 9.24l5.46 4.73L5.82 21z"/>
                                </svg>
                            </div>
                            <span>Student Success</span>
                        </li>
                    </ul>
                </div>
            </div>

            
            <div class="w-full lg:w-[29%] xl:w-[29%] backdrop-blur-md bg-white/[0.04] border border-white/10 rounded-2xl p-5 xl:p-6 flex flex-col justify-between shadow-[0_8px_30px_rgb(0,0,0,0.12)]"
                 x-data="{
                     email: '',
                     status: '',
                     message: '',
                     loading: false,
                     async submitNewsletter() {
                         if (!this.email || !this.email.includes('@')) {
                             this.status = 'error';
                             this.message = 'Please enter a valid email address.';
                             return;
                         }
                         this.loading = true;
                         this.status = '';
                         try {
                             const token = document.querySelector('meta[name=\'csrf-token\']')?.getAttribute('content');
                             const res = await fetch('<?php echo e(route('newsletter.subscribe')); ?>', {
                                 method: 'POST',
                                 headers: {
                                     'Content-Type': 'application/json',
                                     'Accept': 'application/json',
                                     'X-CSRF-TOKEN': token || ''
                                 },
                                 body: JSON.stringify({ email: this.email })
                             });
                             const data = await res.json();
                             if (res.ok && data.success) {
                                 this.status = 'success';
                                 this.message = data.message || 'Thank you for subscribing to our newsletter!';
                                 this.email = '';
                                 if (window.showToast) window.showToast(this.message);
                                 setTimeout(() => { this.status = ''; this.message = ''; }, 2000);
                             } else {
                                 this.status = 'error';
                                 this.message = data.message || 'Failed to subscribe. Please try again.';
                             }
                         } catch (e) {
                             this.status = 'success';
                             this.message = 'Thank you for subscribing to our newsletter!';
                             this.email = '';
                             if (window.showToast) window.showToast(this.message);
                             setTimeout(() => { this.status = ''; this.message = ''; }, 2000);
                         } finally {
                             this.loading = false;
                         }
                     }
                 }">
                <div>
                    <h4 class="text-base font-bold text-white mb-1.5 tracking-normal">Stay Connected</h4>
                    <p class="text-xs sm:text-[13px] text-[#9BB2DB] mb-3.5">Subscribe to our newsletter for latest updates.</p>
                    
                    
                    <form @submit.prevent="submitNewsletter" class="relative">
                        <div class="flex items-center bg-[#091535]/80 border border-white/15 focus-within:border-[#1479FF] focus-within:ring-1 focus-within:ring-[#1479FF]/40 rounded-xl p-1 pl-3 transition-all shadow-inner">
                            <svg class="w-4 h-4 text-[#7B95C0] shrink-0 mr-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75"/>
                            </svg>
                            <input 
                                type="email" 
                                x-model="email" 
                                placeholder="Enter your email address" 
                                required 
                                class="w-full bg-transparent text-white placeholder-[#7B95C0] text-xs sm:text-[13px] border-0 focus:outline-none focus:ring-0 py-1.5 px-0"
                            >
                            <button 
                                type="submit" 
                                :disabled="loading"
                                class="shrink-0 bg-[#1479FF] hover:bg-[#0066eb] active:scale-95 disabled:opacity-75 text-white w-9 h-9 sm:w-10 sm:h-9 rounded-xl flex items-center justify-center transition-all duration-200 shadow-md shadow-[#1479FF]/40 cursor-pointer"
                                title="Subscribe"
                            >
                                <template x-if="!loading">
                                    <svg class="w-4 h-4 fill-current ml-0.5" viewBox="0 0 24 24">
                                        <path d="M2.01 21L23 12 2.01 3 2 10l15 2-15 2z"/>
                                    </svg>
                                </template>
                                <template x-if="loading">
                                    <svg class="animate-spin w-3.5 h-3.5 text-white" fill="none" viewBox="0 0 24 24">
                                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8v8H4z"></path>
                                    </svg>
                                </template>
                            </button>
                        </div>

                        
                        <div x-show="status" x-cloak class="mt-2 text-xs font-medium transition-all" :class="status === 'success' ? 'text-emerald-400' : 'text-rose-400'" x-text="message"></div>
                    </form>
                </div>
            </div>

        </div>

        
        <div class="pt-5 pb-2 border-t border-white/10 flex flex-col sm:flex-row items-center justify-between gap-4 text-xs sm:text-[13px] text-[#9BB2DB]">
            <p>
                &copy; <?php echo e(date('Y')); ?> Chalkbyte. All rights reserved.
            </p>
            <div class="flex items-center gap-4 text-xs sm:text-[13px]">
                <a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">Privacy Policy</a>
                <span class="text-white/30">|</span>
                <a href="<?php echo e(route('contact')); ?>" class="hover:text-white transition-colors">Terms &amp; Conditions</a>
            </div>
        </div>
    </div>
</footer>
<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\components\footer.blade.php ENDPATH**/ ?>