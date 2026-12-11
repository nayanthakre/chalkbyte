<?php $__env->startSection('title', 'Contact Enquiries'); ?>
<?php $__env->startSection('page_title', 'Contact Enquiries Management'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid px-0">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-md-center mb-4 gap-3">
        <div>
            <h4 class="fw-bold mb-1">Prospective Student Enquiries</h4>
            <p class="text-muted small mb-0">Manage incoming admission requests, corporate training inquiries, and messages.</p>
        </div>
        <div class="d-flex align-items-center gap-2">
            <a href="<?php echo e(route('admin.enquiries.export')); ?>" class="btn btn-outline-success btn-sm rounded-pill px-3 d-inline-flex align-items-center gap-1">
                <i class="bi bi-file-earmark-spreadsheet"></i>
                <span>Export CSV</span>
            </a>
            <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-2 fw-semibold">
                <?php echo e($unreadCount); ?> Unread Enquiries
            </span>
            <span class="badge bg-light text-muted border rounded-pill px-3 py-2">
                <?php echo e($totalCount); ?> Total Submissions
            </span>
        </div>
    </div>

    <!-- Search & Filter Controls -->
    <div class="admin-card mb-4 p-3">
        <form action="<?php echo e(route('admin.enquiries.index')); ?>" method="GET" class="row g-2 align-items-center">
            <div class="col-md-4">
                <div class="input-group">
                    <span class="input-group-text bg-white"><i class="bi bi-search text-muted"></i></span>
                    <input type="text" name="search" class="form-control border-start-0" placeholder="Search by name, email, subject..." value="<?php echo e(request('search')); ?>">
                </div>
            </div>

            <!-- Status Filter -->
            <div class="col-md-3">
                <select name="status" class="form-select">
                    <option value="all" <?php echo e(request('status') == 'all' ? 'selected' : ''); ?>>All Statuses</option>
                    <option value="new" <?php echo e(request('status') == 'new' ? 'selected' : ''); ?>>New Enquiries</option>
                    <option value="in_progress" <?php echo e(request('status') == 'in_progress' ? 'selected' : ''); ?>>In Progress</option>
                    <option value="resolved" <?php echo e(request('status') == 'resolved' ? 'selected' : ''); ?>>Resolved</option>
                </select>
            </div>

            <!-- Read / Unread Filter -->
            <div class="col-md-3">
                <select name="read" class="form-select">
                    <option value="all" <?php echo e(request('read') == 'all' ? 'selected' : ''); ?>>All Read States</option>
                    <option value="unread" <?php echo e(request('read') == 'unread' ? 'selected' : ''); ?>>Unread Only</option>
                    <option value="read" <?php echo e(request('read') == 'read' ? 'selected' : ''); ?>>Read Only</option>
                </select>
            </div>

            <div class="col-auto">
                <button type="submit" class="btn btn-primary btn-sm rounded-pill px-3">Apply Filters</button>
                <?php if(request('search') || request('status') || request('read')): ?>
                    <a href="<?php echo e(route('admin.enquiries.index')); ?>" class="btn btn-light btn-sm rounded-pill px-3">Reset</a>
                <?php endif; ?>
            </div>
        </form>
    </div>

    <!-- Enquiries Table -->
    <div class="admin-card p-0 overflow-hidden">
        <?php if($enquiries->count() > 0): ?>
            <div class="table-responsive">
                <table class="table-custom">
                    <thead>
                        <tr>
                            <th>Sender Info</th>
                            <th>Subject & Excerpt</th>
                            <th>Phone</th>
                            <th>Status</th>
                            <th>Received At</th>
                            <th class="text-end" style="width: 140px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $enquiries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $enquiry): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr class="<?php echo e($enquiry->is_read ? '' : 'table-light fw-medium'); ?>">
                            <td>
                                <div class="d-flex align-items-center gap-3">
                                    <div class="rounded-circle <?php echo e($enquiry->is_read ? 'bg-light text-muted' : 'bg-primary text-white'); ?> fw-bold d-flex align-items-center justify-content-center" style="width: 38px; height: 38px; font-size: 0.9rem;">
                                        <?php echo e(strtoupper(substr($enquiry->name, 0, 1))); ?>

                                    </div>
                                    <div>
                                        <div class="text-dark <?php echo e($enquiry->is_read ? '' : 'fw-bold'); ?>">
                                            <?php echo e($enquiry->name); ?>

                                            <?php if(!$enquiry->is_read): ?>
                                                <span class="badge bg-danger rounded-pill ms-1" style="font-size: 0.65rem;">NEW</span>
                                            <?php endif; ?>
                                        </div>
                                        <small class="text-muted"><?php echo e($enquiry->email); ?></small>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="fw-semibold text-dark"><?php echo e($enquiry->subject); ?></div>
                                <small class="text-muted d-inline-block text-truncate" style="max-width: 320px;">
                                    <?php echo e($enquiry->message); ?>

                                </small>
                            </td>
                            <td>
                                <small class="text-muted"><?php echo e($enquiry->phone ?: 'N/A'); ?></small>
                            </td>
                            <td>
                                <?php if($enquiry->status === 'new'): ?>
                                    <span class="badge bg-danger-subtle text-danger rounded-pill px-3 py-1">New</span>
                                <?php elseif($enquiry->status === 'in_progress'): ?>
                                    <span class="badge bg-warning-subtle text-warning rounded-pill px-3 py-1">In Progress</span>
                                <?php else: ?>
                                    <span class="badge bg-success-subtle text-success rounded-pill px-3 py-1">Resolved</span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small class="text-muted" title="<?php echo e($enquiry->created_at->format('M d, Y h:i A')); ?>">
                                    <?php echo e($enquiry->created_at->diffForHumans()); ?>

                                </small>
                            </td>
                            <td class="text-end">
                                <div class="btn-group">
                                    <a href="<?php echo e(route('admin.enquiries.show', $enquiry->id)); ?>" class="btn btn-light btn-sm" title="View Enquiry Details">
                                        <i class="bi bi-eye"></i>
                                    </a>
                                    <button type="button" class="btn btn-light text-danger btn-sm" data-bs-toggle="modal" data-bs-target="#deleteConfirmModal" data-action="<?php echo e(route('admin.enquiries.destroy', $enquiry->id)); ?>" data-message="Delete enquiry from '<?php echo e($enquiry->name); ?>'?" title="Delete Enquiry">
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>

            <?php if($enquiries->hasPages()): ?>
                <div class="p-3 border-top d-flex justify-content-end">
                    <?php echo e($enquiries->links()); ?>

                </div>
            <?php endif; ?>
        <?php else: ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-inbox fs-1 d-block mb-2 text-secondary"></i>
                <h5>No enquiries match your criteria</h5>
                <p class="mb-0">When visitors submit the contact form on your website, submissions will appear here.</p>
            </div>
        <?php endif; ?>
    </div>

</div>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('admin.layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\admin\enquiries\index.blade.php ENDPATH**/ ?>