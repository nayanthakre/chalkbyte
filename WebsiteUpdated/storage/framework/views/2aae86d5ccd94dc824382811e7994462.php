<?php $__env->startSection('title', 'Frequently Asked Questions — Chalkbyte'); ?>
<?php $__env->startSection('meta_description', 'Find answers to common questions about Chalkbyte courses, admissions, certificates, mentorship, and platform access.'); ?>

<?php $__env->startSection('no_footer', true); ?>

<?php $__env->startSection('content'); ?>
    
    <?php echo $__env->make('sections.faq', ['faqs' => $faqs ?? null, 'faqSection' => $faqSection ?? null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\pages\faq.blade.php ENDPATH**/ ?>