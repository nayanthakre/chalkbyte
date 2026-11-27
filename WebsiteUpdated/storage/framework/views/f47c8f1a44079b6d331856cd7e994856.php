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
<html lang="<?php echo e(str_replace('_', '-', app()->getLocale())); ?>" class="md:scroll-smooth <?php echo e($isRoyalPage ? 'html-royal ' . ($specificPageClass ? 'html-' . $specificPageClass : '') . ' md:h-full md:max-h-screen md:overflow-hidden' : ''); ?>">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no, viewport-fit=cover">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">

    <title><?php echo $__env->yieldContent('title', 'Chalkbyte — Next-Gen Learning Platform'); ?></title>
    <meta name="description" content="<?php echo $__env->yieldContent('meta_description', 'Your day just got a little easier. Explore interactive learning with Chalkbyte.'); ?>">

    
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@500;600;700;800;900&display=swap" rel="stylesheet">

    
    <?php if(file_exists(public_path('build/manifest.json'))): ?>
        <?php echo app('Illuminate\Foundation\Vite')(['resources/css/app.css', 'resources/js/app.js']); ?>
    <?php endif; ?>

    
    <link rel="stylesheet" href="<?php echo e(asset('assets/css/gaze.css')); ?>?v=<?php echo e(time()); ?>">

    <?php echo $__env->yieldPushContent('styles'); ?>
</head>
<body class="<?php echo e($isRoyalPage ? $specificPageClass . ' text-white min-h-screen md:h-screen md:max-h-screen md:h-dvh md:max-h-dvh md:overflow-hidden' : 'bg-white text-[#52658F] min-h-screen overflow-x-hidden justify-between'); ?> font-sans antialiased flex flex-col"
      style="<?php echo e($isRoyalPage ? 'background: radial-gradient(circle at 50% 36%, #1e8eff 0%, #1074ef 36%, #0860de 72%, #054ebf 100%);' : ''); ?>">

    
    <?php echo $__env->make('components.site-header', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>

    
    <?php if (! empty(trim($__env->yieldContent('page_header')))): ?>
        <?php echo $__env->yieldContent('page_header'); ?>
    <?php endif; ?>

    
    <main class="<?php echo e($isRoyalPage ? 'flex-1 min-h-0 w-full flex flex-col justify-start md:justify-center overflow-visible md:overflow-hidden' : 'min-h-[60vh]'); ?>">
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

            // Prevent unwanted vertical viewport shift/scroll on tablets during rotation
            window.addEventListener('orientationchange', () => {
                if (window.innerWidth >= 600) {
                    window.scrollTo(0, 0);
                }
            }, { passive: true });
        })();
    </script>

    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>

<?php /**PATH D:\Tushar\CharactorAdd\CharactorAdd\WebsiteChalkbyte\resources\views/layouts/frontend.blade.php ENDPATH**/ ?>