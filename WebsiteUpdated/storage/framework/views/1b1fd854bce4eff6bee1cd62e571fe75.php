<?php $__env->startSection('title', 'Website Settings'); ?>
<?php $__env->startSection('page_title', 'Website Settings'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Global Website Settings</h4>
            <p class="text-muted small mb-0">Configure your branding, contact info, social accounts, and SEO tags.</p>
        </div>
        <a href="<?php echo e(route('home')); ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3">
            <i class="bi bi-box-arrow-up-right me-1"></i> View Changes Live
        </a>
    </div>

    <form action="<?php echo e(route('admin.settings.update')); ?>" method="POST" enctype="multipart/form-data">
        <?php echo csrf_field(); ?>
        <?php echo method_field('PUT'); ?>

        <div class="row g-4">
            <!-- Left Column: Branding & Colors -->
            <div class="col-lg-6">
                <!-- Branding Card -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-palette text-primary me-2"></i> Brand Identity & Colors
                    </h5>

                    <!-- Site Name -->
                    <div class="mb-3">
                        <label for="site_name" class="form-label">Brand / Website Name <span class="text-danger">*</span></label>
                        <input type="text" name="site_name" id="site_name" class="form-control <?php $__errorArgs = ['site_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('site_name', $settings->site_name)); ?>" required>
                        <?php $__errorArgs = ['site_name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Tagline -->
                    <div class="mb-3">
                        <label for="tagline" class="form-label">Tagline</label>
                        <input type="text" name="tagline" id="tagline" class="form-control <?php $__errorArgs = ['tagline'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('tagline', $settings->tagline)); ?>">
                        <?php $__errorArgs = ['tagline'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Color Pickers -->
                    <div class="row g-3 mb-3">
                        <div class="col-md-6">
                            <label for="primary_color" class="form-label">Primary Blue Color</label>
                            <div class="input-group">
                                <input type="color" name="primary_color" id="primary_color" class="form-control form-control-color" value="<?php echo e(old('primary_color', $settings->primary_color ?? '#1456A0')); ?>">
                                <input type="text" class="form-control" value="<?php echo e(old('primary_color', $settings->primary_color ?? '#1456A0')); ?>" readonly>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label for="secondary_color" class="form-label">Secondary Blue Color</label>
                            <div class="input-group">
                                <input type="color" name="secondary_color" id="secondary_color" class="form-control form-control-color" value="<?php echo e(old('secondary_color', $settings->secondary_color ?? '#2475D5')); ?>">
                                <input type="text" class="form-control" value="<?php echo e(old('secondary_color', $settings->secondary_color ?? '#2475D5')); ?>" readonly>
                            </div>
                        </div>
                    </div>

                    <!-- Logo Upload -->
                    <div class="mb-3">
                        <label for="logo" class="form-label">Custom Logo</label>
                        <input type="file" name="logo" id="logo" class="form-control <?php $__errorArgs = ['logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*" data-preview="logoPreview">
                        <small class="text-muted d-block mt-1">Recommended format: PNG, SVG, WEBP (Max 2MB)</small>
                        <?php $__errorArgs = ['logo'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        <div class="mt-2 p-2 bg-light rounded text-center border">
                            <img id="logoPreview" src="<?php echo e(!empty($settings->logo) && file_exists(public_path($settings->logo)) ? asset($settings->logo) : asset('images/chalkbyte-logo.svg')); ?>" alt="Logo Preview" style="max-height: 48px;">
                        </div>
                    </div>

                    <!-- Favicon Upload -->
                    <div class="mb-3">
                        <label for="favicon" class="form-label">Custom Favicon</label>
                        <input type="file" name="favicon" id="favicon" class="form-control <?php $__errorArgs = ['favicon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" accept="image/*" data-preview="faviconPreview">
                        <small class="text-muted d-block mt-1">Recommended: ICO, PNG, SVG (Square 32x32 or 64x64)</small>
                        <?php $__errorArgs = ['favicon'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>

                        <div class="mt-2 p-2 bg-light rounded text-center border">
                            <img id="faviconPreview" src="<?php echo e(!empty($settings->favicon) && file_exists(public_path($settings->favicon)) ? asset($settings->favicon) : asset('images/chalkbyte-icon.svg')); ?>" alt="Favicon Preview" style="max-height: 32px;">
                        </div>
                    </div>
                </div>

                <!-- Footer Summary Card -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-layout-text-window-reverse text-primary me-2"></i> Footer Content
                    </h5>
                    <div class="mb-3">
                        <label for="footer_text" class="form-label">Footer Description</label>
                        <textarea name="footer_text" id="footer_text" rows="3" class="form-control"><?php echo e(old('footer_text', $settings->footer_text)); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Right Column: Contact Info, Social & SEO -->
            <div class="col-lg-6">
                <!-- Contact Information Card -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-telephone-outbound text-primary me-2"></i> Contact Information
                    </h5>

                    <!-- Email -->
                    <div class="mb-3">
                        <label for="email" class="form-label">Admissions / Contact Email <span class="text-danger">*</span></label>
                        <input type="email" name="email" id="email" class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('email', $settings->email)); ?>" required>
                        <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Phone -->
                    <div class="mb-3">
                        <label for="phone" class="form-label">Support / Contact Phone <span class="text-danger">*</span></label>
                        <input type="text" name="phone" id="phone" class="form-control <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('phone', $settings->phone)); ?>" required>
                        <?php $__errorArgs = ['phone'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Address -->
                    <div class="mb-3">
                        <label for="address" class="form-label">Headquarters / Campus Address <span class="text-danger">*</span></label>
                        <input type="text" name="address" id="address" class="form-control <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('address', $settings->address)); ?>" required>
                        <?php $__errorArgs = ['address'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>

                    <!-- Google Map Embed URL -->
                    <div class="mb-3">
                        <label for="map_iframe" class="form-label">Google Maps Embed URL</label>
                        <textarea name="map_iframe" id="map_iframe" rows="2" class="form-control" placeholder="https://www.google.com/maps/embed?..."><?php echo e(old('map_iframe', $settings->map_iframe)); ?></textarea>
                        <small class="text-muted">Paste the URL from the iframe embed code of Google Maps.</small>
                    </div>
                </div>

                <!-- Social Links Card -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-share text-primary me-2"></i> Social Media Links
                    </h5>
                    <div class="mb-2">
                        <label for="linkedin_url" class="form-label small">LinkedIn Profile URL</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-linkedin"></i></span>
                            <input type="url" name="linkedin_url" id="linkedin_url" class="form-control" value="<?php echo e(old('linkedin_url', $settings->linkedin_url)); ?>" placeholder="https://linkedin.com/company/...">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="twitter_url" class="form-label small">X / Twitter URL</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-twitter-x"></i></span>
                            <input type="url" name="twitter_url" id="twitter_url" class="form-control" value="<?php echo e(old('twitter_url', $settings->twitter_url)); ?>" placeholder="https://x.com/...">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="facebook_url" class="form-label small">Facebook URL</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-facebook"></i></span>
                            <input type="url" name="facebook_url" id="facebook_url" class="form-control" value="<?php echo e(old('facebook_url', $settings->facebook_url)); ?>" placeholder="https://facebook.com/...">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="instagram_url" class="form-label small">Instagram URL</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-instagram"></i></span>
                            <input type="url" name="instagram_url" id="instagram_url" class="form-control" value="<?php echo e(old('instagram_url', $settings->instagram_url)); ?>" placeholder="https://instagram.com/...">
                        </div>
                    </div>
                    <div class="mb-2">
                        <label for="youtube_url" class="form-label small">YouTube Channel URL</label>
                        <div class="input-group">
                            <span class="input-group-text"><i class="bi bi-youtube"></i></span>
                            <input type="url" name="youtube_url" id="youtube_url" class="form-control" value="<?php echo e(old('youtube_url', $settings->youtube_url)); ?>" placeholder="https://youtube.com/@...">
                        </div>
                    </div>
                </div>

                <!-- SEO Card -->
                <div class="admin-card mb-4">
                    <h5 class="fw-bold mb-3 border-bottom pb-2">
                        <i class="bi bi-search text-primary me-2"></i> SEO & Meta Tags
                    </h5>
                    <div class="mb-3">
                        <label for="meta_title" class="form-label">Page Title <span class="text-danger">*</span></label>
                        <input type="text" name="meta_title" id="meta_title" class="form-control <?php $__errorArgs = ['meta_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" value="<?php echo e(old('meta_title', $settings->meta_title)); ?>" required>
                        <?php $__errorArgs = ['meta_title'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> <div class="invalid-feedback"><?php echo e($message); ?></div> <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                    </div>
                    <div class="mb-3">
                        <label for="meta_description" class="form-label">Meta Description</label>
                        <textarea name="meta_description" id="meta_description" rows="3" class="form-control"><?php echo e(old('meta_description', $settings->meta_description)); ?></textarea>
                    </div>
                </div>
            </div>

            <!-- Submit Action Footer -->
            <div class="col-12">
                <div class="admin-card d-flex justify-content-between align-items-center">
                    <span class="text-muted small">All changes take effect immediately on your homepage.</span>
                    <button type="submit" class="btn btn-chalk-primary rounded-pill px-5 py-2">
                        <i class="bi bi-check-lg me-1"></i> Save Website Settings
                    </button>
                </div>
            </div>
        </div>
    </form>

</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\admin\settings\edit.blade.php ENDPATH**/ ?>