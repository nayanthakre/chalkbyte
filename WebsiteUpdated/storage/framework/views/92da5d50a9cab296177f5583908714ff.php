<?php $__env->startSection('title', 'Manage Hero Banner'); ?>
<?php $__env->startSection('page_title', 'Hero Banner Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Hero Section Management</h4>
            <p class="text-muted small mb-0">Control the main headline, description, call-to-actions, and illustration of your LMS homepage.</p>
        </div>
        <a href="<?php echo e(route('home')); ?>#hero" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Preview Section
        </a>
    </div>

    <form action="<?php echo e(route('admin.hero.update')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row g-4">
            <!-- Left: Content & Copy -->
            <div class="col-lg-7">
                <div class="admin-card mb-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-card-heading text-primary me-2"></i> Banner Content
                        </h5>
                        <!-- Active / Inactive Switch -->
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_active" id="hero_active" value="1" <?php echo e(old('is_active', $hero->is_active) ? 'checked' : ''); ?>>
                            <label class="form-check-label fw-semibold small" for="hero_active">
                                Show on Homepage
                            </label>
                        </div>
                    </div>

                    <!-- Badge Text -->
                    <div class="mb-3">
                        <label for="badge_text" class="form-label">Top Pill Badge Text</label>
                        <input type="text" name="badge_text" id="badge_text" class="form-control" value="<?php echo e(old('badge_text', $hero->badge_text)); ?>" placeholder="e.g. NEXT-GEN LEARNING PLATFORM">
                    </div>

                    <!-- Main Heading -->
                    <div class="mb-3">
                        <label for="heading" class="form-label">Hero Headline <span class="text-danger">*</span></label>
                        <input type="text" name="heading" id="heading" class="form-control <?php $__errorArgs = ['heading'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('heading', $hero->heading)); ?>" placeholder="Learn Smarter. Build Your Future." required>
                        <?php $__errorArgs = ['heading'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Subheading -->
                    <div class="mb-3">
                        <label for="subheading" class="form-label">Subheading</label>
                        <input type="text" name="subheading" id="subheading" class="form-control" value="<?php echo e(old('subheading', $hero->subheading)); ?>" placeholder="Master in-demand tech skills...">
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Supporting Description</label>
                        <textarea name="description" id="description" rows="4" class="form-control"><?php echo e(old('description', $hero->description)); ?></textarea>
                    </div>

                    <!-- Action Buttons -->
                    <div class="row g-3 pt-2 border-top">
                        <div class="col-md-6">
                            <label for="primary_btn_text" class="form-label">Primary CTA Text <span class="text-danger">*</span></label>
                            <input type="text" name="primary_btn_text" id="primary_btn_text" class="form-control" value="<?php echo e(old('primary_btn_text', $hero->primary_btn_text)); ?>" required>
                        </div>
                        <div class="col-md-6">
                            <label for="primary_btn_url" class="form-label">Primary CTA Target URL <span class="text-danger">*</span></label>
                            <input type="text" name="primary_btn_url" id="primary_btn_url" class="form-control" value="<?php echo e(old('primary_btn_url', $hero->primary_btn_url)); ?>" placeholder="#contact" required>
                        </div>

                        <div class="col-md-6">
                            <label for="secondary_btn_text" class="form-label">Secondary CTA Text</label>
                            <input type="text" name="secondary_btn_text" id="secondary_btn_text" class="form-control" value="<?php echo e(old('secondary_btn_text', $hero->secondary_btn_text)); ?>">
                        </div>
                        <div class="col-md-6">
                            <label for="secondary_btn_url" class="form-label">Secondary CTA Target URL</label>
                            <input type="text" name="secondary_btn_url" id="secondary_btn_url" class="form-control" value="<?php echo e(old('secondary_btn_url', $hero->secondary_btn_url)); ?>" placeholder="#why-us">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Right: Image & Floating Metric Badges -->
            <div class="col-lg-5">
                <!-- Image Upload Card -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-image text-primary me-2"></i> Banner Illustration / Image
                    </h5>

                    <div class="mb-3">
                        <label for="image" class="form-label">Upload Hero Graphic (Optional)</label>
                        <input type="file" name="image" id="image" class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*" onchange="previewFile(this, 'heroPreview')">
                        <small class="text-muted d-block mt-1">If empty or removed, the interactive 3D character boy with gaze tracking will display.</small>
                        <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        <?php
                            $currentHeroImg = (!empty($hero->image) && file_exists(public_path($hero->image))) ? asset($hero->image) : asset('assets/images/gaze/centre.webp');
                        ?>
                        <div class="mt-3 p-3 bg-light rounded text-center border">
                            <img id="heroPreview" src="<?php echo e($currentHeroImg); ?>?v=<?php echo e(time()); ?>" alt="Hero Preview" class="img-fluid rounded" style="max-height: 220px; object-fit: contain;">
                            <small class="text-muted d-block mt-2">Current Hero Graphic / Character</small>
                        </div>

                        <?php if(!empty($hero->image)): ?>
                            <div class="form-check mt-3">
                                <input class="form-check-input" type="checkbox" name="remove_image" id="remove_hero_image" value="1">
                                <label class="form-check-label text-danger small fw-semibold" for="remove_hero_image">
                                    Remove custom graphic and use default 3D Character Boy
                                </label>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>

                <!-- Floating Badges Card -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-patch-check text-primary me-2"></i> Trust & Satisfaction Metrics
                    </h5>

                    <!-- Stat Badge 1 -->
                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label small">Metric 1 Value</label>
                            <input type="text" name="stat_badge_1_value" class="form-control" value="<?php echo e(old('stat_badge_1_value', $hero->stat_badge_1_value)); ?>" placeholder="15,000+">
                        </div>
                        <div class="col-7">
                            <label class="form-label small">Metric 1 Label</label>
                            <input type="text" name="stat_badge_1_label" class="form-control" value="<?php echo e(old('stat_badge_1_label', $hero->stat_badge_1_label)); ?>" placeholder="Active Learners">
                        </div>
                    </div>

                    <!-- Stat Badge 2 -->
                    <div class="row g-2">
                        <div class="col-5">
                            <label class="form-label small">Metric 2 Value</label>
                            <input type="text" name="stat_badge_2_value" class="form-control" value="<?php echo e(old('stat_badge_2_value', $hero->stat_badge_2_value)); ?>" placeholder="4.9 / 5.0">
                        </div>
                        <div class="col-7">
                            <label class="form-label small">Metric 2 Label</label>
                            <input type="text" name="stat_badge_2_label" class="form-control" value="<?php echo e(old('stat_badge_2_label', $hero->stat_badge_2_label)); ?>" placeholder="Student Rating">
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-12">
                <div class="admin-card d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Update will immediately be reflected on the homepage hero section.</span>
                    <button type="submit" class="btn btn-chalk-primary rounded-pill px-5 py-2">
                        <i class="bi bi-check-lg me-1"></i> Save Hero Banner
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\admin\hero\edit.blade.php ENDPATH**/ ?>