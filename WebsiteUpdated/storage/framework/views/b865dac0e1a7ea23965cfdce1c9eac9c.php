<?php $__env->startSection('title', 'About Us — Chalkbyte'); ?>
<?php $__env->startSection('meta_description', 'Discover how Chalkbyte is empowering learners, bridging skill gaps, and building better futures through modern interactive education.'); ?>

<?php $__env->startSection('no_footer', true); ?>

<?php $__env->startSection('content'); ?>
    
    <?php echo $__env->make('sections.about', ['about' => $about ?? null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\Scalar Techhub\Downloads\chalkbyte\WebsiteUpdated\resources\views/pages/about.blade.php ENDPATH**/ ?>