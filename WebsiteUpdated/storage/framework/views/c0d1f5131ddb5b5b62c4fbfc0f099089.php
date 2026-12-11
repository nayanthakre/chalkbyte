<?php $__env->startSection('title', 'Manage About Us'); ?>
<?php $__env->startSection('page_title', 'About Us Section'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">About Chalkbyte Section</h4>
            <p class="text-muted small mb-0">Manage company introduction, educational philosophy, and key impact statistics.</p>
        </div>
        <a href="<?php echo e(route('home')); ?>#about" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> Preview Section
        </a>
    </div>

    <form action="<?php echo e(route('admin.about.update')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row g-4">
            <!-- Left: Texts & Descriptions -->
            <div class="col-lg-7">
                <div class="admin-card mb-4">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-3 mb-3">
                        <h5 class="fw-bold mb-0">
                            <i class="bi bi-file-earmark-text text-primary me-2"></i> Section Content
                        </h5>
                        <div class="form-check form-switch mb-0">
                            <input class="form-check-input" type="checkbox" name="is_active" id="about_active" value="1" <?php echo e(old('is_active', $about->is_active) ? 'checked' : ''); ?>>
                            <label class="form-check-label fw-semibold small" for="about_active">
                                Show on Homepage
                            </label>
                        </div>
                    </div>

                    <!-- Badge Title -->
                    <div class="mb-3">
                        <label for="badge_title" class="form-label">Section Subtitle / Badge</label>
                        <input type="text" name="badge_title" id="badge_title" class="form-control" value="<?php echo e(old('badge_title', $about->badge_title)); ?>" placeholder="ABOUT CHALKBYTE">
                    </div>

                    <!-- Heading -->
                    <div class="mb-3">
                        <label for="heading" class="form-label">Section Heading <span class="text-danger">*</span></label>
                        <input type="text" name="heading" id="heading" class="form-control <?php $__errorArgs = ['heading'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('heading', $about->heading)); ?>" required>
                        <?php $__errorArgs = ['heading'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Main Description -->
                    <div class="mb-3">
                        <label for="description" class="form-label">Primary Description <span class="text-danger">*</span></label>
                        <textarea name="description" id="description" rows="4" class="form-control <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php echo e(old('description', $about->description)); ?></textarea>
                        <?php $__errorArgs = ['description'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Secondary Description -->
                    <div class="mb-3">
                        <label for="secondary_description" class="form-label">Secondary / Detailed Description</label>
                        <textarea name="secondary_description" id="secondary_description" rows="3" class="form-control"><?php echo e(old('secondary_description', $about->secondary_description)); ?></textarea>
                    </div>

                    <!-- Key Highlights (one per line) -->
                    <?php
                        $highlightsText = '';
                        if (!empty($about->highlights)) {
                            $decoded = json_decode($about->highlights, true);
                            if (is_array($decoded)) {
                                $highlightsText = implode("\n", $decoded);
                            } else {
                                $highlightsText = $about->highlights;
                            }
                        }
                    ?>
                    <div class="mb-3">
                        <label for="highlights" class="form-label">Key Highlights (Enter one per line)</label>
                        <textarea name="highlights" id="highlights" rows="4" class="form-control" placeholder="Accredited certifications verified by employers&#10;Direct 1-on-1 code reviews&#10;Lifetime access to updated starter kits"><?php echo e(old('highlights', $highlightsText)); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Right: 4 Impact Statistics & Image -->
            <div class="col-lg-5">
                <!-- 4 Statistics Grid -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-graph-up-arrow text-primary me-2"></i> 4 Impact Statistics
                    </h5>

                    <!-- Stat 1 -->
                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label small">Stat 1 Value</label>
                            <input type="text" name="stat_1_number" class="form-control" value="<?php echo e(old('stat_1_number', $about->stat_1_number)); ?>" placeholder="15,000+" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small">Stat 1 Label</label>
                            <input type="text" name="stat_1_label" class="form-control" value="<?php echo e(old('stat_1_label', $about->stat_1_label)); ?>" placeholder="Graduated Students" required>
                        </div>
                    </div>

                    <!-- Stat 2 -->
                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label small">Stat 2 Value</label>
                            <input type="text" name="stat_2_number" class="form-control" value="<?php echo e(old('stat_2_number', $about->stat_2_number)); ?>" placeholder="250+" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small">Stat 2 Label</label>
                            <input type="text" name="stat_2_label" class="form-control" value="<?php echo e(old('stat_2_label', $about->stat_2_label)); ?>" placeholder="Industry Courses" required>
                        </div>
                    </div>

                    <!-- Stat 3 -->
                    <div class="row g-2 mb-3">
                        <div class="col-5">
                            <label class="form-label small">Stat 3 Value</label>
                            <input type="text" name="stat_3_number" class="form-control" value="<?php echo e(old('stat_3_number', $about->stat_3_number)); ?>" placeholder="98%" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small">Stat 3 Label</label>
                            <input type="text" name="stat_3_label" class="form-control" value="<?php echo e(old('stat_3_label', $about->stat_3_label)); ?>" placeholder="Success Rate" required>
                        </div>
                    </div>

                    <!-- Stat 4 -->
                    <div class="row g-2">
                        <div class="col-5">
                            <label class="form-label small">Stat 4 Value</label>
                            <input type="text" name="stat_4_number" class="form-control" value="<?php echo e(old('stat_4_number', $about->stat_4_number)); ?>" placeholder="50,000+" required>
                        </div>
                        <div class="col-7">
                            <label class="form-label small">Stat 4 Label</label>
                            <input type="text" name="stat_4_label" class="form-control" value="<?php echo e(old('stat_4_label', $about->stat_4_label)); ?>" placeholder="Guided Hours" required>
                        </div>
                    </div>
                </div>

                <!-- Custom Image Upload -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-image text-primary me-2"></i> Section 3D Illustration / Graphic
                    </h5>
                    <p class="text-muted small">Upload a custom 3D illustration or graphic for the About Us section.</p>
                    <input type="file" name="image" id="about_image" class="form-control <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*" onchange="previewFile(this, 'aboutPreview')">
                    <?php $__errorArgs = ['image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                    <?php
                        $previewImg = (!empty($about->image) && file_exists(public_path($about->image))) ? asset($about->image) : asset('images/about_illustration_full.png');
                    ?>
                    <div class="mt-3 p-2 bg-light rounded text-center border">
                        <img id="aboutPreview" src="<?php echo e($previewImg); ?>?v=<?php echo e(time()); ?>" alt="About Preview" class="img-fluid rounded" style="max-height: 160px; object-fit: contain;">
                    </div>
                    <?php if(!empty($about->image) && str_starts_with($about->image, 'uploads/')): ?>
                        <div class="form-check mt-2">
                            <input class="form-check-input" type="checkbox" name="remove_image" id="remove_about_image" value="1">
                            <label class="form-check-label text-danger small fw-semibold" for="remove_about_image">
                                Delete uploaded image and reset to default 3D illustration
                            </label>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="col-12">
                <div class="admin-card d-flex justify-content-between align-items-center">
                    <span class="text-muted small">Updated statistics and story will immediately update on your homepage.</span>
                    <button type="submit" class="btn btn-chalk-primary rounded-pill px-5 py-2">
                        <i class="bi bi-check-lg me-1"></i> Save About Us Section
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\admin\about\edit.blade.php ENDPATH**/ ?>