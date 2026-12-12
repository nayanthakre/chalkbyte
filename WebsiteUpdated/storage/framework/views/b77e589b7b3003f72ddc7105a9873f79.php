<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title><?php echo $__env->yieldContent('title', 'Admin Dashboard'); ?> - Chalkbyte Academy</title>

    <!-- Favicon & Tab Title Logo -->
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/chalkbyte-favicon.svg')); ?>?v=<?php echo e(time()); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('images/favicon-32x32.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('images/favicon-16x16.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('images/apple-touch-icon.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>?v=<?php echo e(time()); ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@500;600;700;800&family=Inter:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #0866F5;
            --secondary-blue: #1479FF;
            --accent-bg: #EFF6FF;
            --sidebar-width: 260px;
            --topbar-height: 68px;
            --text-dark: #0B1745;
            --border-color: #DFEAFF;
        }

        body {
            font-family: 'Plus Jakarta Sans', 'Inter', -apple-system, BlinkMacSystemFont, sans-serif;
            background-color: #F8FAFC;
            color: var(--text-dark);
            min-height: 100vh;
            display: flex;
        }

        /* Sidebar */
        .admin-sidebar {
            width: var(--sidebar-width);
            background-color: #FFFFFF;
            border-right: 1px solid var(--border-color);
            position: fixed;
            top: 0;
            bottom: 0;
            left: 0;
            z-index: 1040;
            display: flex;
            flex-direction: column;
            overflow-y: auto;
            transition: transform 0.3s ease;
        }
        .admin-sidebar-brand {
            height: var(--topbar-height);
            padding: 0 24px;
            display: flex;
            align-items: center;
            border-bottom: 1px solid var(--border-color);
            text-decoration: none;
        }
        .sidebar-menu {
            padding: 20px 14px;
            flex-grow: 1;
        }
        .sidebar-heading {
            font-size: 0.72rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 1px;
            color: #94A3B8;
            padding: 12px 14px 6px;
        }
        .sidebar-link {
            display: flex;
            align-items: center;
            gap: 12px;
            padding: 10px 14px;
            color: #475467;
            text-decoration: none;
            font-size: 0.92rem;
            font-weight: 500;
            border-radius: 10px;
            transition: all 0.2s ease;
            margin-bottom: 4px;
        }
        .sidebar-link i {
            font-size: 1.15rem;
            width: 22px;
            color: #64748B;
            transition: all 0.2s ease;
        }
        .sidebar-link:hover {
            color: var(--primary-blue);
            background-color: #F1F5F9;
        }
        .sidebar-link:hover i {
            color: var(--primary-blue);
        }
        .sidebar-link.active {
            background-color: #EBF3FC;
            color: var(--primary-blue);
            font-weight: 600;
        }
        .sidebar-link.active i {
            color: var(--primary-blue);
        }

        /* Main Wrapper */
        .admin-main {
            margin-left: var(--sidebar-width);
            flex-grow: 1;
            display: flex;
            flex-direction: column;
            min-height: 100vh;
            width: calc(100% - var(--sidebar-width));
        }

        /* Topbar */
        .admin-topbar {
            height: var(--topbar-height);
            background-color: #FFFFFF;
            border-bottom: 1px solid var(--border-color);
            padding: 0 32px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            position: sticky;
            top: 0;
            z-index: 1020;
        }

        /* Page Content */
        .admin-content {
            padding: 32px;
            flex-grow: 1;
        }

        /* Modern Dashboard Cards */
        .admin-card {
            background: #FFFFFF;
            border: 1px solid var(--border-color);
            border-radius: 14px;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.04);
            padding: 24px;
            transition: all 0.2s ease;
        }
        .admin-card:hover {
            box-shadow: 0 4px 12px rgba(20, 86, 160, 0.06);
        }

        /* Buttons */
        .btn-chalk-primary {
            background-color: var(--primary-blue);
            color: #FFFFFF;
            border: none;
            border-radius: 8px;
            font-weight: 500;
            padding: 8px 18px;
            transition: all 0.2s ease;
        }
        .btn-chalk-primary:hover {
            background-color: var(--secondary-blue);
            color: #FFFFFF;
        }

        /* Forms */
        .form-label {
            font-weight: 600;
            font-size: 0.9rem;
            color: #334155;
            margin-bottom: 6px;
        }
        .form-control, .form-select {
            border: 1px solid #CBD5E1;
            border-radius: 8px;
            padding: 9px 14px;
            font-size: 0.92rem;
        }
        .form-control:focus, .form-select:focus {
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 3px rgba(36, 117, 213, 0.15);
        }

        /* Tables */
        .table-custom {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }
        .table-custom th {
            background-color: #F8FAFC;
            color: #475467;
            font-size: 0.8rem;
            font-weight: 700;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            padding: 14px 16px;
            border-bottom: 1px solid var(--border-color);
        }
        .table-custom td {
            padding: 16px;
            vertical-align: middle;
            border-bottom: 1px solid #F1F5F9;
            font-size: 0.9rem;
        }
        .table-custom tr:hover td {
            background-color: #F8FAFC;
        }

        /* Responsive Mobile Toggle */
        @media (max-width: 991px) {
            .admin-sidebar {
                transform: translateX(-100%);
            }
            .admin-sidebar.show {
                transform: translateX(0);
            }
            .admin-main {
                margin-left: 0;
                width: 100%;
            }
        }
    </style>
</head>
<body>

    <!-- Sidebar Navigation -->
    <aside class="admin-sidebar" id="adminSidebar">
        <!-- Logo -->
        <a href="<?php echo e(route('admin.dashboard')); ?>" class="admin-sidebar-brand">
            <img src="<?php echo e(asset('images/chalkbyte-logo.svg')); ?>" alt="Chalkbyte Admin" height="48" style="max-height: 52px; width: auto; object-fit: contain;">
        </a>

        <!-- Menu Links -->
        <div class="sidebar-menu">
            <div class="sidebar-heading">Analytics & Overview</div>
            <a href="<?php echo e(route('admin.dashboard')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.dashboard') ? 'active' : ''); ?>">
                <i class="bi bi-grid-1x2"></i>
                <span>Dashboard</span>
            </a>

            <div class="sidebar-heading">Content Management</div>
            <a href="<?php echo e(route('admin.hero.edit')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.hero.*') ? 'active' : ''); ?>">
                <i class="bi bi-image"></i>
                <span>Hero Banner</span>
            </a>
            <a href="<?php echo e(route('admin.about.edit')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.about.*') ? 'active' : ''); ?>">
                <i class="bi bi-info-circle"></i>
                <span>About Us</span>
            </a>
            <a href="<?php echo e(route('admin.features.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.features.*') ? 'active' : ''); ?>">
                <i class="bi bi-award"></i>
                <span>Why Chalkbyte</span>
            </a>
            <a href="<?php echo e(route('admin.vision-mission.edit')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.vision-mission.*') ? 'active' : ''); ?>">
                <i class="bi bi-compass"></i>
                <span>Vision & Mission</span>
            </a>
            <a href="<?php echo e(route('admin.testimonials.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.testimonials.*') ? 'active' : ''); ?>">
                <i class="bi bi-chat-quote"></i>
                <span>Student Reviews</span>
            </a>
            <a href="<?php echo e(route('admin.faqs.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.faqs.*') ? 'active' : ''); ?>">
                <i class="bi bi-question-circle"></i>
                <span>FAQ Manager</span>
            </a>

            <div class="sidebar-heading">Communications & Settings</div>
            <?php
                $unreadEnquiriesCount = \App\Models\ContactEnquiry::where('is_read', false)->count();
            ?>
            <a href="<?php echo e(route('admin.enquiries.index')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.enquiries.*') ? 'active' : ''); ?>">
                <i class="bi bi-envelope"></i>
                <span>Contact Enquiries</span>
                <?php if($unreadEnquiriesCount > 0): ?>
                    <span class="badge rounded-pill bg-danger ms-auto"><?php echo e($unreadEnquiriesCount); ?></span>
                <?php endif; ?>
            </a>
            <a href="<?php echo e(route('admin.settings.edit')); ?>" class="sidebar-link <?php echo e(request()->routeIs('admin.settings.*') ? 'active' : ''); ?>">
                <i class="bi bi-sliders"></i>
                <span>Website Settings</span>
            </a>

            <div class="sidebar-heading">Quick Actions</div>
            <a href="<?php echo e(route('home')); ?>" target="_blank" class="sidebar-link">
                <i class="bi bi-box-arrow-up-right"></i>
                <span>Live Website</span>
            </a>
        </div>
    </aside>

    <!-- Main Container -->
    <div class="admin-main">
        <!-- Topbar -->
        <header class="admin-topbar">
            <div class="d-flex align-items-center gap-3">
                <button class="btn btn-sm btn-light d-lg-none" id="sidebarToggle" aria-label="Toggle Navigation">
                    <i class="bi bi-list fs-4"></i>
                </button>
                <div class="d-none d-md-block">
                    <h5 class="mb-0 fw-bold fs-6"><?php echo $__env->yieldContent('page_title', 'Chalkbyte Administration'); ?></h5>
                    <small class="text-muted">Single-Page LMS Content Management</small>
                </div>
            </div>

            <!-- Topbar Right Profile & Actions -->
            <div class="d-flex align-items-center gap-3">
                <a href="<?php echo e(route('home')); ?>" target="_blank" class="btn btn-outline-primary btn-sm rounded-pill px-3 d-none d-sm-inline-flex align-items-center gap-2">
                    <i class="bi bi-eye"></i>
                    <span>Preview Site</span>
                </a>

                <!-- Profile Dropdown -->
                <div class="dropdown">
                    <button class="btn btn-light rounded-pill d-flex align-items-center gap-2 p-1 pe-3 border" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="rounded-circle bg-primary text-white fw-bold d-flex align-items-center justify-content-center" style="width: 32px; height: 32px; font-size: 0.85rem;">
                            <?php echo e(strtoupper(substr(Auth::user()->name ?? 'A', 0, 1))); ?>

                        </div>
                        <span class="fw-semibold small d-none d-sm-inline"><?php echo e(Auth::user()->name ?? 'Administrator'); ?></span>
                        <i class="bi bi-chevron-down text-muted" style="font-size: 0.75rem;"></i>
                    </button>
                    <ul class="dropdown-menu dropdown-menu-end shadow-sm border-0 mt-2">
                        <li class="px-3 py-2 border-bottom">
                            <div class="fw-bold"><?php echo e(Auth::user()->name ?? 'Admin'); ?></div>
                            <div class="small text-muted"><?php echo e(Auth::user()->email ?? 'admin@chalkbyte.com'); ?></div>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="<?php echo e(route('admin.profile.edit')); ?>">
                                <i class="bi bi-person me-2"></i> Admin Profile
                            </a>
                        </li>
                        <li>
                            <a class="dropdown-item py-2" href="<?php echo e(route('admin.settings.edit')); ?>">
                                <i class="bi bi-gear me-2"></i> Settings
                            </a>
                        </li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="<?php echo e(route('admin.logout')); ?>" method="POST">
                                <?php echo csrf_field(); ?>
                                <button type="submit" class="dropdown-item text-danger py-2">
                                    <i class="bi bi-box-arrow-right me-2"></i> Log Out
                                </button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        <!-- Main Content Area -->
        <main class="admin-content">
            <!-- Flash Alerts -->
            <?php if(session('success')): ?>
                <div class="alert alert-success alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-check-circle-fill fs-5"></i>
                    <div><?php echo e(session('success')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('error')): ?>
                <div class="alert alert-danger alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-octagon-fill fs-5"></i>
                    <div><?php echo e(session('error')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if(session('warning')): ?>
                <div class="alert alert-warning alert-dismissible fade show d-flex align-items-center gap-2 mb-4" role="alert">
                    <i class="bi bi-exclamation-triangle-fill fs-5"></i>
                    <div><?php echo e(session('warning')); ?></div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger alert-dismissible fade show mb-4" role="alert">
                    <div class="fw-bold mb-1"><i class="bi bi-x-circle-fill me-1"></i> Please resolve the following errors:</div>
                    <ul class="mb-0 ps-3">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $err): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($err); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <?php echo $__env->yieldContent('content'); ?>
        </main>
    </div>

    <!-- Universal Delete Confirmation Modal -->
    <div class="modal fade" id="deleteConfirmModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-dialog-centered">
            <div class="modal-content rounded-4 border-0">
                <div class="modal-header border-bottom">
                    <h5 class="modal-title fw-bold text-danger" id="deleteModalLabel">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i> Confirm Deletion
                    </h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body p-4">
                    <p class="mb-0 text-muted" id="deleteModalMessage">
                        Are you sure you want to delete this record? This action cannot be undone.
                    </p>
                </div>
                <div class="modal-footer border-top">
                    <button type="button" class="btn btn-light rounded-pill px-4" data-bs-dismiss="modal">Cancel</button>
                    <form id="deleteForm" method="POST" action="">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('DELETE'); ?>
                        <button type="submit" class="btn btn-danger rounded-pill px-4">Delete Record</button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Scripts -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        document.addEventListener('DOMContentLoaded', function () {
            // Sidebar Mobile Toggle
            const toggle = document.getElementById('sidebarToggle');
            const sidebar = document.getElementById('adminSidebar');
            if (toggle && sidebar) {
                toggle.addEventListener('click', function () {
                    sidebar.classList.toggle('show');
                });
            }

            // Universal Deletion Modal Trigger
            const deleteModal = document.getElementById('deleteConfirmModal');
            if (deleteModal) {
                deleteModal.addEventListener('show.bs.modal', function (event) {
                    const button = event.relatedTarget;
                    const actionUrl = button.getAttribute('data-action');
                    const message = button.getAttribute('data-message');

                    const form = document.getElementById('deleteForm');
                    form.setAttribute('action', actionUrl);

                    if (message) {
                        document.getElementById('deleteModalMessage').textContent = message;
                    }
                });
            }

            // Live Image Preview helper
            document.querySelectorAll('input[type="file"][data-preview]').forEach(input => {
                input.addEventListener('change', function () {
                    const previewId = this.getAttribute('data-preview');
                    const previewEl = document.getElementById(previewId);
                    if (previewEl && this.files && this.files[0]) {
                        const reader = new FileReader();
                        reader.onload = function (e) {
                            previewEl.src = e.target.result;
                            previewEl.classList.remove('d-none');
                        }
                        reader.readAsDataURL(this.files[0]);
                    }
                });
            });
        });

        function previewFile(input, targetId) {
            const previewEl = document.getElementById(targetId);
            if (previewEl && input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    previewEl.src = e.target.result;
                    previewEl.classList.remove('d-none');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
    <?php echo $__env->yieldContent('scripts'); ?>
</body>
</html>

<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views/admin/layouts/app.blade.php ENDPATH**/ ?>