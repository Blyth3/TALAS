

<?php $__env->startSection('title', 'TALAS - Log In'); ?>

<?php $__env->startSection('content'); ?>
<script>
// Immediately redirect if user is already authenticated
<?php if(auth()->guard()->check()): ?>
window.location.replace('<?php echo e(route("dashboard")); ?>');
<?php else: ?>
// Prevent back navigation for guests
if (window.history && window.history.pushState) {
    window.history.pushState(null, null, window.location.href);
    window.onpopstate = function(event) {
        window.history.pushState(null, null, window.location.href);
    };
}

// Clear any cached data
if ('caches' in window) {
    caches.keys().then(function(names) {
        for (let name of names) {
            caches.delete(name);
        }
    });
}
<?php endif; ?>
</script>

<div class="row justify-content-center min-vh-100 align-items-center">
    <div class="col-md-8 col-lg-6 col-xl-5">
        <div class="content-card">
            <!-- Header Section -->
            <div class="text-center mb-5">
                <div class="mb-4">
                    <div class="bg-primary bg-opacity-10 rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 80px; height: 80px;">
                        <i class="fas fa-graduation-cap fa-2x text-primary"></i>
                    </div>
                </div>
                <h1 class="fw-bold text-primary mb-2">Welcome to TALAS</h1>
                <h4 class="fw-semibold text-secondary mb-3">Reading Assessment System</h4>
                <p class="text-muted mb-0">Please log in to access your dashboard and manage reading assessments</p>
                <div class="alert alert-info mt-3 mb-0">
                    <i class="fas fa-info-circle me-2"></i>
                    <small>By logging in, you agree to our <a href="<?php echo e(route('terms')); ?>" target="_blank" class="text-primary fw-medium">Terms of Service and End-User Agreement</a>.</small>
                </div>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger mb-4">
                    <div class="d-flex align-items-start">
                        <i class="fas fa-exclamation-triangle me-2 mt-1"></i>
                        <div>
                            <h6 class="alert-heading mb-2">Log In Failed</h6>
                            <ul class="mb-0">
                                <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <li><?php echo e($error); ?></li>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </ul>
                        </div>
                    </div>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('login')); ?>" class="needs-validation" novalidate>
                <?php echo csrf_field(); ?>
                
                <div class="mb-4">
                    <label for="email" class="form-label fw-semibold">
                        <i class="fas fa-envelope me-2 text-primary"></i>Email Address
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-envelope text-muted"></i>
                        </span>
                        <input type="email" 
                               class="form-control border-start-0 <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="email" 
                               name="email" 
                               value="<?php echo e(old('email')); ?>" 
                               required 
                               autofocus
                               placeholder="Enter your email address">
                    </div>
                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mb-4">
                    <label for="password" class="form-label fw-semibold">
                        <i class="fas fa-lock me-2 text-primary"></i>Password
                    </label>
                    <div class="input-group">
                        <span class="input-group-text bg-light border-end-0">
                            <i class="fas fa-lock text-muted"></i>
                        </span>
                        <input type="password" 
                               class="form-control border-start-0 <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               id="password" 
                               name="password" 
                               required
                               placeholder="Enter your password">
                        <button class="btn btn-outline-secondary border-start-0" type="button" id="togglePassword">
                            <i class="fas fa-eye"></i>
                        </button>
                    </div>
                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="mb-4">
                    <div class="d-flex justify-content-end">
                        <a href="<?php echo e(route('password.request')); ?>" class="text-decoration-none text-primary fw-medium">
                            <i class="fas fa-key me-1"></i>Forgot Password?
                        </a>
                    </div>
                </div>

                <!-- Terms and Agreement Checkbox -->
                <div class="mb-4">
                    <div class="form-check">
                        <input class="form-check-input <?php $__errorArgs = ['terms_accepted'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                               type="checkbox" 
                               id="terms_accepted" 
                               name="terms_accepted" 
                               value="1" 
                               required>
                        <label class="form-check-label" for="terms_accepted">
                            I have read and agree to the 
                            <a href="<?php echo e(route('terms')); ?>" target="_blank" class="text-primary fw-medium text-decoration-none">
                                Terms of Service and End-User Agreement
                                <i class="fas fa-external-link-alt ms-1" style="font-size: 0.75rem;"></i>
                            </a>
                        </label>
                    </div>
                    <?php $__errorArgs = ['terms_accepted'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                        <div class="invalid-feedback d-block"><?php echo e($message); ?></div>
                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                </div>

                <div class="d-grid mb-4">
                    <button type="submit" class="btn btn-primary btn-custom btn-lg" id="loginButton" disabled>
                        <i class="fas fa-sign-in-alt me-2"></i>Log In to Dashboard
                    </button>
                </div>
            </form>

        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
// Password toggle functionality
document.getElementById('togglePassword').addEventListener('click', function() {
    const passwordField = document.getElementById('password');
    const icon = this.querySelector('i');
    
    if (passwordField.type === 'password') {
        passwordField.type = 'text';
        icon.classList.remove('fa-eye');
        icon.classList.add('fa-eye-slash');
    } else {
        passwordField.type = 'password';
        icon.classList.remove('fa-eye-slash');
        icon.classList.add('fa-eye');
    }
});

// Terms acceptance checkbox functionality
document.addEventListener('DOMContentLoaded', function() {
    const termsCheckbox = document.getElementById('terms_accepted');
    const loginButton = document.getElementById('loginButton');
    
    // Check if terms were previously accepted in session storage
    const termsAccepted = sessionStorage.getItem('termsAccepted');
    if (termsAccepted === 'true') {
        termsCheckbox.checked = true;
        loginButton.disabled = false;
    }
    
    // Handle checkbox change
    termsCheckbox.addEventListener('change', function() {
        if (this.checked) {
            loginButton.disabled = false;
            sessionStorage.setItem('termsAccepted', 'true');
        } else {
            loginButton.disabled = true;
            sessionStorage.removeItem('termsAccepted');
        }
    });
    
    // Handle form submission
    const form = document.querySelector('form');
    form.addEventListener('submit', function(event) {
        if (!termsCheckbox.checked) {
            event.preventDefault();
            alert('Please accept the Terms of Service and End-User Agreement to continue.');
            return false;
        }
    });
});

// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();


</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/auth/login.blade.php ENDPATH**/ ?>