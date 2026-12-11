<?php $__env->startSection('title', 'Enquiry Details: ' . $enquiry->subject); ?>
<?php $__env->startSection('page_title', 'Enquiry Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0" style="max-width: 900px;">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold mb-1">Contact Enquiry #<?php echo e($enquiry->id); ?></h4>
            <p class="text-muted small mb-0">Received on <?php echo e($enquiry->created_at->format('F d, Y \a\t h:i A')); ?> (<?php echo e($enquiry->created_at->diffForHumans()); ?>)</p>
        </div>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('admin.enquiries.index')); ?>" class="btn btn-light btn-sm rounded-pill px-3">
                <i class="bi bi-arrow-left me-1"></i> Back to Enquiries
            </a>
            <form action="<?php echo e(route('admin.enquiries.toggle-read', $enquiry->id)); ?>" method="POST">
                <?php echo csrf_field(); ?>
                <?php echo method_field('PATCH'); ?>
                <button type="submit" class="btn btn-outline-secondary btn-sm rounded-pill px-3">
                    <i class="bi bi-envelope<?php echo e($enquiry->is_read ? '-open' : ''); ?> me-1"></i>
                    Mark as <?php echo e($enquiry->is_read ? 'Unread' : 'Read'); ?>

                </button>
            </form>
        </div>
    </div>

    <div class="row g-4">
        <!-- Left: Sender Information & Message -->
        <div class="col-lg-8">
            <!-- Message Card -->
            <div class="admin-card mb-4">
                <h5 class="fw-bold mb-3 border-bottom pb-2">
                    <i class="bi bi-chat-left-text text-primary me-2"></i> Message Content
                </h5>

                <div class="mb-3">
                    <label class="text-muted small fw-semibold">Subject</label>
                    <div class="fs-5 fw-bold text-dark"><?php echo e($enquiry->subject); ?></div>
                </div>

                <div class="mb-4">
                    <label class="text-muted small fw-semibold">Full Message</label>
                    <div class="p-4 bg-light rounded-3 text-dark border" style="line-height: 1.8; white-space: pre-wrap;"><?php echo e($enquiry->message); ?></div>
                </div>

                <div class="d-flex align-items-center gap-2">
                    <a href="mailto:<?php echo e($enquiry->email); ?>?subject=<?php echo e(urlencode('Re: ' . $enquiry->subject . ' - Chalkbyte LMS')); ?>" class="btn btn-chalk-primary rounded-pill px-4">
                        <i class="bi bi-reply-fill me-1"></i> Reply via Email
                    </a>
                    <?php if($enquiry->phone): ?>
                        <a href="tel:<?php echo e($enquiry->phone); ?>" class="btn btn-outline-secondary rounded-pill px-3">
                            <i class="bi bi-telephone me-1"></i> Call <?php echo e($enquiry->phone); ?>

                        </a>
                    <?php endif; ?>
                </div>
            </div>
        </div>

        <!-- Right: Sender Details & Status Management -->
        <div class="col-lg-4">
            <!-- Sender Details Card -->
            <div class="admin-card mb-4">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Sender Information</h6>

                <div class="d-flex align-items-center gap-3 mb-3">
                    <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 44px; height: 44px; font-size: 1.1rem;">
                        <?php echo e(strtoupper(substr($enquiry->name, 0, 1))); ?>

                    </div>
                    <div>
                        <div class="fw-bold text-dark"><?php echo e($enquiry->name); ?></div>
                        <small class="text-muted">Prospective Student</small>
                    </div>
                </div>

                <div class="mb-2">
                    <small class="text-muted d-block">Email Address</small>
                    <a href="mailto:<?php echo e($enquiry->email); ?>" class="text-primary text-decoration-none fw-medium small">
                        <?php echo e($enquiry->email); ?>

                    </a>
                </div>

                <div class="mb-2">
                    <small class="text-muted d-block">Phone Number</small>
                    <span class="fw-medium small"><?php echo e($enquiry->phone ?: 'Not provided'); ?></span>
                </div>

                <div class="mb-2">
                    <small class="text-muted d-block">IP Address</small>
                    <code class="small text-muted"><?php echo e($enquiry->ip_address ?: '127.0.0.1'); ?></code>
                </div>
            </div>

            <!-- Status & Internal Notes Card -->
            <div class="admin-card mb-4">
                <h6 class="fw-bold mb-3 border-bottom pb-2">Enquiry Status & Notes</h6>

                <form action="<?php echo e(route('admin.enquiries.update-status', $enquiry->id)); ?>" method="POST">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('PATCH'); ?>

                    <div class="mb-3">
                        <label for="status" class="form-label small">Current Status</label>
                        <select name="status" id="status" class="form-select">
                            <option value="new" <?php echo e($enquiry->status === 'new' ? 'selected' : ''); ?>>🔴 New</option>
                            <option value="in_progress" <?php echo e($enquiry->status === 'in_progress' ? 'selected' : ''); ?>>🟡 In Progress</option>
                            <option value="resolved" <?php echo e($enquiry->status === 'resolved' ? 'selected' : ''); ?>>🟢 Resolved</option>
                        </select>
                    </div>

                    <div class="mb-3">
                        <label for="admin_notes" class="form-label small">Internal Admin Notes</label>
                        <textarea name="admin_notes" id="admin_notes" rows="4" class="form-control" placeholder="Add follow-up notes, phone call logs, or admission team comments..."><?php echo e(old('admin_notes', $enquiry->admin_notes)); ?></textarea>
                    </div>

                    <button type="submit" class="btn btn-primary btn-sm rounded-pill w-100 py-2">
                        <i class="bi bi-check-circle me-1"></i> Update Status & Notes
                    </button>
                </form>
            </div>

            <!-- Danger Zone: Delete -->
            <div class="text-end">
                <button type="button" class="btn btn-outline-danger btn-sm rounded-pill px-3" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-action="<?php echo e(route('admin.enquiries.destroy', $enquiry->id)); ?>" data-message="Are you sure you want to permanently delete this enquiry?">
                    <i class="bi bi-trash me-1"></i> Delete Enquiry
                </button>
            </div>
        </div>
    </div>

</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\admin\enquiries\show.blade.php ENDPATH**/ ?>