<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="<?php echo e(csrf_token()); ?>">
    <title>Admin Sign In - Chalkbyte LMS</title>

    <!-- Favicon & Tab Title Logo -->
    <link rel="icon" type="image/svg+xml" href="<?php echo e(asset('images/chalkbyte-favicon.svg')); ?>?v=<?php echo e(time()); ?>">
    <link rel="icon" type="image/png" sizes="32x32" href="<?php echo e(asset('images/favicon-32x32.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="icon" type="image/png" sizes="16x16" href="<?php echo e(asset('images/favicon-16x16.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="apple-touch-icon" sizes="180x180" href="<?php echo e(asset('images/apple-touch-icon.png')); ?>?v=<?php echo e(time()); ?>">
    <link rel="shortcut icon" href="<?php echo e(asset('favicon.ico')); ?>?v=<?php echo e(time()); ?>">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&family=Poppins:wght@600;700&display=swap" rel="stylesheet">

    <!-- Local Self-Contained Stylesheet -->
    <link rel="stylesheet" href="<?php echo e(asset('css/chalkbyte-ui.css')); ?>">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">

    <style>
        :root {
            --primary-blue: #1456A0;
            --secondary-blue: #2475D5;
            --accent-bg: #F4F8FD;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--accent-bg);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 24px;
        }

        .login-card {
            background-color: #FFFFFF;
            border-radius: 20px;
            box-shadow: 0 12px 36px rgba(20, 86, 160, 0.08);
            border: 1px solid #E2E8F0;
            width: 100%;
            max-width: 440px;
            padding: 40px;
        }

        .btn-login {
            background-color: var(--primary-blue);
            color: #FFFFFF;
            font-weight: 600;
            border-radius: 10px;
            padding: 12px;
            transition: all 0.2s ease;
            border: none;
        }
        .btn-login:hover {
            background-color: var(--secondary-blue);
            color: #FFFFFF;
            box-shadow: 0 6px 20px rgba(36, 117, 213, 0.25);
        }

        .form-control {
            border-radius: 10px;
            padding: 12px 16px;
            border: 1.5px solid #CBD5E1;
        }
        .form-control:focus {
            border-color: var(--secondary-blue);
            box-shadow: 0 0 0 4px rgba(36, 117, 213, 0.15);
        }
    </style>
</head>
<body>

    <div class="login-card">
        <!-- Logo -->
        <div class="text-center mb-4">
            <a href="<?php echo e(route('home')); ?>" class="d-inline-block text-decoration-none" aria-label="Chalkbyte Home">
                <img src="<?php echo e(asset('images/chalkbyte-logo.svg')); ?>" alt="Chalkbyte" height="72" style="max-height: 76px; width: auto; object-fit: contain;">
            </a>
            <h4 class="fw-bold mt-3 mb-1" style="font-family: 'Poppins', sans-serif; color: #1456A0;">
                Administrator Portal
            </h4>
            <p class="text-muted small">
                Sign in to manage your LMS website content
            </p>
        </div>

        <!-- Flash Messages -->
        <?php if(session('info')): ?>
            <div class="alert alert-info py-2 small mb-3">
                <i class="bi bi-info-circle me-1"></i> <?php echo e(session('info')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('error')): ?>
            <div class="alert alert-danger py-2 small mb-3">
                <i class="bi bi-exclamation-circle me-1"></i> <?php echo e(session('error')); ?>

            </div>
        <?php endif; ?>

        <?php if(session('warning')): ?>
            <div class="alert alert-warning py-2 small mb-3">
                <i class="bi bi-shield-exclamation me-1"></i> <?php echo e(session('warning')); ?>

            </div>
        <?php endif; ?>

        <!-- Login Form -->
        <form action="<?php echo e(route('admin.authenticate')); ?>" method="POST">
            <?php echo csrf_field(); ?>

            <!-- Email -->
            <div class="mb-3">
                <label for="email" class="form-label fw-semibold small text-secondary">Email Address</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-envelope"></i>
                    </span>
                    <input type="email" name="email" id="email" class="form-control border-start-0 ps-0 <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="admin@chalkbyte.com" value="<?php echo e(old('email', 'admin@chalkbyte.com')); ?>" required autofocus>
                </div>
                <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Password -->
            <div class="mb-3">
                <label for="password" class="form-label fw-semibold small text-secondary">Password</label>
                <div class="input-group">
                    <span class="input-group-text bg-light border-end-0 text-muted">
                        <i class="bi bi-lock"></i>
                    </span>
                    <input type="password" name="password" id="password" class="form-control border-start-0 ps-0 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" placeholder="••••••••" required>
                </div>
                <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                    <div class="text-danger small mt-1"><?php echo e($message); ?></div>
                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
            </div>

            <!-- Remember Me -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div class="form-check">
                    <input class="form-check-input" type="checkbox" name="remember" id="remember" checked>
                    <label class="form-check-label small text-muted" for="remember">
                        Remember session
                    </label>
                </div>
            </div>

            <!-- Submit Button -->
            <button type="submit" class="btn btn-login w-100">
                <i class="bi bi-box-arrow-in-right me-2"></i> Sign In to Dashboard
            </button>
        </form>

        <!-- Demo Credentials Helper -->
        <div class="mt-4 p-3 bg-light rounded-3 text-muted small border">
            <div class="fw-bold text-dark mb-1 d-flex align-items-center gap-1">
                <i class="bi bi-key-fill text-primary"></i> Default Admin Credentials:
            </div>
            <div>Email: <strong class="text-dark">admin@chalkbyte.com</strong></div>
            <div>Password: <strong class="text-dark">password123</strong></div>
        </div>

        <div class="text-center mt-4">
            <a href="<?php echo e(route('home')); ?>" class="text-muted small text-decoration-none">
                <i class="bi bi-arrow-left"></i> Return to Live Website
            </a>
        </div>
    </div>

</body>
</html>

<?php /**PATH D:\OneDrive\Desktop\BoyCharactor3D\WebsiteUpdated\resources\views\admin\auth\login.blade.php ENDPATH**/ ?>