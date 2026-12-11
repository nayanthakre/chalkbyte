<?php $__env->startSection('title', 'Edit Student Review'); ?>
<?php $__env->startSection('page_title', 'Edit Review: ' . $testimonial->student_name); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0" style="max-width: 800px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Edit Student Review</h4>
            <p class="text-muted small mb-0">Update quote, rating, course designation, or student image.</p>
        </div>
        <a href="<?php echo e(route('admin.testimonials.index')); ?>" class="btn btn-light btn-sm rounded-pill px-3">
            <i class="bi bi-arrow-left me-1"></i> Back to Reviews
        </a>
    </div>

    <form action="<?php echo e(route('admin.testimonials.update', $testimonial->id)); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="admin-card mb-4">
            <!-- Student Name -->
            <div class="mb-3">
                <label for="student_name" class="form-label">Student Full Name <span class="text-danger">*</span></label>
                <input type="text" name="student_name" id="student_name" class="form-control <?php $__errorArgs = ['student_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('student_name', $testimonial->student_name)); ?>" required>
                <?php $__errorArgs = ['student_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Designation -->
            <div class="mb-3">
                <label for="designation" class="form-label">Designation / Course Enrolled <span class="text-danger">*</span></label>
                <input type="text" name="designation" id="designation" class="form-control <?php $__errorArgs = ['designation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('designation', $testimonial->designation)); ?>" required>
                <?php $__errorArgs = ['designation'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Star Rating & Display Order -->
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label for="rating" class="form-label">Star Rating (1 - 5) <span class="text-danger">*</span></label>
                    <select name="rating" id="rating" class="form-select <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required>
                        <option value="5" <?php echo e(old('rating', $testimonial->rating) == 5 ? 'selected' : ''); ?>>⭐⭐⭐⭐⭐ (5 Stars)</option>
                        <option value="4" <?php echo e(old('rating', $testimonial->rating) == 4 ? 'selected' : ''); ?>>⭐⭐⭐⭐ (4 Stars)</option>
                        <option value="3" <?php echo e(old('rating', $testimonial->rating) == 3 ? 'selected' : ''); ?>>⭐⭐⭐ (3 Stars)</option>
                        <option value="2" <?php echo e(old('rating', $testimonial->rating) == 2 ? 'selected' : ''); ?>>⭐⭐ (2 Stars)</option>
                        <option value="1" <?php echo e(old('rating', $testimonial->rating) == 1 ? 'selected' : ''); ?>>⭐ (1 Star)</option>
                    </select>
                    <?php $__errorArgs = ['rating'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>
                <div class="col-md-6">
                    <label for="display_order" class="form-label">Display Order</label>
                    <input type="number" name="display_order" id="display_order" class="form-control" value="<?php echo e(old('display_order', $testimonial->display_order)); ?>" min="0" required>
                </div>
            </div>

            <!-- Review Text -->
            <div class="mb-3">
                <label for="review" class="form-label">Review / Feedback Quote <span class="text-danger">*</span></label>
                <textarea name="review" id="review" rows="4" class="form-control <?php $__errorArgs = ['review'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" required><?php echo e(old('review', $testimonial->review)); ?></textarea>
                <?php $__errorArgs = ['review'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Student Image -->
            <div class="mb-3">
                <label for="student_image" class="form-label">Update Student Photo</label>
                <input type="file" name="student_image" id="student_image" class="form-control <?php $__errorArgs = ['student_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*" data-preview="studentPreview">
                <?php $__errorArgs = ['student_image'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                <?php if(!empty($testimonial->student_image) && file_exists(public_path($testimonial->student_image))): ?>
                    <div class="mt-3 d-flex align-items-center gap-3">
                        <img id="studentPreview" src="<?php echo e(asset($testimonial->student_image)); ?>" alt="Preview" class="rounded-circle border" width="60" height="60" style="object-fit: cover;">
                        <small class="text-muted">Current photo</small>
                    </div>
                <?php else: ?>
                    <img id="studentPreview" src="#" alt="Preview" class="d-none rounded-circle mt-3 border" width="60" height="60" style="object-fit: cover;">
                <?php endif; ?>
            </div>

            <!-- Active Status -->
            <div class="form-check form-switch pt-2">
                <input class="form-check-input" type="checkbox" name="is_active" id="is_active" value="1" <?php echo e(old('is_active', $testimonial->is_active) ? 'checked' : ''); ?>>
                <label class="form-check-label fw-semibold" for="is_active">
                    Active (Show in Homepage Carousel)
                </label>
            </div>
        </div>

        <div class="d-flex justify-content-between align-items-center">
            <a href="<?php echo e(route('admin.testimonials.index')); ?>" class="btn btn-light rounded-pill px-4">Cancel</a>
            <button type="submit" class="btn btn-chalk-primary rounded-pill px-5">
                <i class="bi bi-check-lg me-1"></i> Update Review
            </button>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\admin\testimonials\edit.blade.php ENDPATH**/ ?>