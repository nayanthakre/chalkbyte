<?php $__env->startSection('title', 'Vision & Mission — Chalkbyte'); ?>
<?php $__env->startSection('meta_description', 'Our core pillars: Driven by our bold vision for global educational access and powered by our outcome-oriented mission.'); ?>

<?php $__env->startSection('no_footer', true); ?>

<?php $__env->startSection('content'); ?>
    
    <?php echo $__env->make('sections.vision-mission', ['visionMission' => $visionMission ?? null], array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.frontend', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\Tushar\CharactorAdd\CharactorAdd\WebsiteChalkbyte\resources\views/pages/vision-mission.blade.php ENDPATH**/ ?>