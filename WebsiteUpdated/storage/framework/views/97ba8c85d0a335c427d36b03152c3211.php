<?php
    $isRoyalPage = request()->routeIs('about', 'why-choose-us', 'vision-mission', 'faq', 'contact');
    $specificPageClass = '';
    if (request()->routeIs('about')) {
        $specificPageClass = 'page-about';
    } elseif (request()->routeIs('why-choose-us')) {
        $specificPageClass = 'page-why-choose';
    } elseif (request()->routeIs('vision-mission')) {
        $specificPageClass = 'page-vision-mission';
    } elseif (request()->routeIs('faq')) {
        $specificPageClass = 'page-faq';
    } elseif (request()->routeIs('contact')) {
        $specificPageClass = 'page-contact';
    }
?>
<!DOCTYPE html>
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="md:scroll-smooth <?php echo e($isRoyalPage ? 'html-royal ' . ($specificPageClass ? 'html-' . $specificPageClass : '') : ''); ?>"
      style="<?php echo e($isRoyalPage ? 'background: #1074ef; background: radial-gradient(circle at 50% 36%, #1e8eff 0%, #1074ef 36%, #0860de 72%, #054ebf 100%);' : ''); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <meta name="theme-color" content="#1074ef">
    <meta name="apple-mobile-web-app-status-bar-style" content="black-translucent">

    <title><?php echo $__env->yieldContent('title', 'Chalkbyte — Next-Gen Learning Platform'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Your day just got a little easier. Explore interactive learning with Chalkbyte.'); ?>">

    
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/chalkbyte-favicon.svg')); ?>?v=<?php echo e(time()); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('images/favicon-32x32.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('images/favicon-16x16.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('images/apple-touch-icon.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>?v=<?php echo e(time()); ?>">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">

    
    <?php if(file_exists(public_path('build/manifest.json'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php endif; ?>

    
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/gaze.css')); ?>?v=<?php echo e(time()); ?>">

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="<?php echo e($isRoyalPage ? $specificPageClass . ' text-white min-h-screen w-full flex flex-col justify-between' : 'bg-white text-[#52658F] min-h-screen overflow-x-hidden justify-between'); ?> font-sans antialiased flex flex-col"
      style="<?php echo e($isRoyalPage ? 'background: radial-gradient(circle at 50% 36%, #1e8eff 0%, #1074ef 36%, #0860de 72%, #054ebf 100%);' : ''); ?>">

    
    <?php echo $__env->make('components.site-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php if (! empty(trim($__env->yieldContent('page_header')))): ?>
        <?php echo $__env->yieldContent('page_header'); ?>
    <?php endif; ?>

    
    <main class="<?php echo e($isRoyalPage ? 'flex-1 min-h-0 w-full flex flex-col justify-center overflow-visible' : 'min-h-[60vh]'); ?>">
        <?php echo $__env->yieldContent('content'); ?>
    </main>

    
    <?php if (! empty(trim($__env->yieldContent('no_footer')))): ?>
    <?php else: ?>
        <?php echo $__env->make('components.footer', ['settings' => $settings ?? null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
    <?php endif; ?>

    
    <script>
        (() => {
            const mobileNavToggle = document.getElementById('mobileNavToggle');
            const mobileNavMenu = document.getElementById('mobileNavMenu');

            if (mobileNavToggle && mobileNavMenu) {
                mobileNavToggle.addEventListener('click', (e) => {
                    e.stopPropagation();
                    mobileNavMenu.classList.toggle('open');
                });

                document.addEventListener('click', (e) => {
                    if (!mobileNavMenu.contains(e.target) && !mobileNavToggle.contains(e.target)) {
                        mobileNavMenu.classList.remove('open');
                    }
                });
            }

            // Prevent unwanted vertical viewport shift/scroll on tablets and lock to top
            const lockToTopOnTablets = () => {
                if (window.innerWidth >= 600) {
                    window.scrollTo(0, 0);
                    if (document.documentElement) document.documentElement.scrollTop = 0;
                    if (document.body) document.body.scrollTop = 0;
                }
            };
            window.addEventListener('orientationchange', lockToTopOnTablets, { passive: true });
            window.addEventListener('resize', lockToTopOnTablets, { passive: true });
            window.addEventListener('load', lockToTopOnTablets, { passive: true });
        })();
    </script>

    
    <div 
        id="chalkbyteToast"
        class="cb-toast-notification toast-top-right-container"
        role="alert"
        aria-live="assertive"
    >
        <div style="display: flex; align-items: center; gap: 10px; min-width: 0;">
            <div class="cb-toast-badge">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor">
                    <polyline points="20 6 9 17 4 12"></polyline>
                </svg>
            </div>
            <p id="chalkbyteToastText" class="cb-toast-text">
                <?php echo e(session('contact_success') ?: session('success') ?: session('status') ?: 'Thank you for reaching out to Chalkbyte! Your enquiry has been received and our admissions team will contact you shortly.'); ?>

            </p>
        </div>
        <button 
            type="button" 
            onclick="window.closeToast()" 
            class="cb-toast-close"
            aria-label="Close notification"
        >
            <svg style="width: 16px; height: 16px;" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
    </div>

    <script>
        (function() {
            var toastTimer = null;

            window.showToast = function(msg) {
                var toast = document.getElementById('chalkbyteToast');
                var textEl = document.getElementById('chalkbyteToastText');
                if (!toast) return;

                if (msg && textEl) {
                    textEl.textContent = msg;
                }

                if (toastTimer) clearTimeout(toastTimer);

                // Smoothly trigger entrance on the next animation frame
                requestAnimationFrame(function() {
                    toast.classList.add('cb-toast-visible');
                });

                // Auto dismiss after exactly 2 seconds
                toastTimer = setTimeout(function() {
                    window.closeToast();
                }, 2000);
            };

            window.closeToast = function() {
                var toast = document.getElementById('chalkbyteToast');
                if (!toast) return;

                if (toastTimer) clearTimeout(toastTimer);
                toast.classList.remove('cb-toast-visible');
            };

            // Global event listener for show-toast
            window.addEventListener('show-toast', function(e) {
                var message = (e.detail && e.detail.message) ? e.detail.message : (e.detail || '');
                window.showToast(message);
            });

            <?php if(session('contact_success') || session('success') || session('status')): ?>
                var flashMsg = <?php echo json_encode(session('contact_success') ?: session('success') ?: session('status')); ?>;
                if (document.readyState === 'loading') {
                    document.addEventListener('DOMContentLoaded', function() {
                        setTimeout(function() { window.showToast(flashMsg); }, 150);
                    });
                } else {
                    setTimeout(function() { window.showToast(flashMsg); }, 150);
                }
            <?php endif; ?>
        })();
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH C:\Users\Scalar Techhub\Downloads\chalkbyte\WebsiteUpdated\resources\views/layouts/frontend.blade.php ENDPATH**/ ?>