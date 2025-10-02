<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="Cache-Control" content="no-cache, no-store, must-revalidate">
    <meta http-equiv="Pragma" content="no-cache">
    <meta http-equiv="Expires" content="0">
    <title><?php echo $__env->yieldContent('title', 'TALAS'); ?></title>
    
    <!-- Google Fonts - Inter -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* Professional Color Palette */
        :root {
            --primary-color: #1e3a8a;
            --primary-light: #3b82f6;
            --primary-dark: #1e40af;
            --secondary-color: #64748b;
            --accent-color: #0ea5e9;
            --success-color: #059669;
            --warning-color: #d97706;
            --danger-color: #dc2626;
            --light-bg: #f8fafc;
            --card-bg: #ffffff;
            --border-color: #e2e8f0;
            --text-primary: #1e293b;
            --text-secondary: #64748b;
            --text-muted: #94a3b8;
            --shadow-sm: 0 1px 2px 0 rgba(0, 0, 0, 0.05);
            --shadow-md: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
            --shadow-lg: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            --shadow-xl: 0 20px 25px -5px rgba(0, 0, 0, 0.1), 0 10px 10px -5px rgba(0, 0, 0, 0.04);
        }

        /* Body & Background */
        body {
            background: linear-gradient(135deg, var(--light-bg) 0%, #f1f5f9 100%);
            font-family: 'Inter', 'Segoe UI', system-ui, -apple-system, sans-serif;
            font-size: 14px;
            line-height: 1.6;
            color: var(--text-primary);
            min-height: 100vh;
        }

        /* Professional Typography */
        h1, h2, h3, h4, h5, h6 {
            font-weight: 600;
            color: var(--text-primary);
            line-height: 1.3;
        }

        /* Enhanced Navbar */
        .navbar {
            background: var(--primary-color) !important;
            box-shadow: var(--shadow-sm);
            border-bottom: 1px solid rgba(255, 255, 255, 0.1);
            z-index: 1000;
        }
        
        .navbar-brand {
            font-weight: 700;
            font-size: 1.75rem;
            color: #ffffff !important;
            text-shadow: 0 1px 2px rgba(0, 0, 0, 0.1);
        }

        .nav-link {
            color: rgba(255, 255, 255, 0.9) !important;
            font-weight: 500;
            padding: 0.75rem 1rem !important;
            border-radius: 8px;
            margin: 0 0.25rem;
            transition: all 0.3s ease;
            position: relative;
        }

        .nav-link:hover {
            background-color: rgba(255, 255, 255, 0.1);
            color: #ffffff !important;
        }

        .nav-link.active {
            background-color: rgba(255, 255, 255, 0.15);
            color: #ffffff !important;
            font-weight: 600;
        }

        .nav-link i {
            margin-right: 0.5rem;
            width: 16px;
            text-align: center;
        }

        /* Standard dropdown menu styling */
        .dropdown-menu {
            z-index: 9999 !important;
        }

        .navbar-nav .dropdown-menu,
        .dropdown-menu.dropdown-menu-end {
            z-index: 99999 !important;
        }

        /* Enhanced Cards */
        .table-container, .content-card {
            background: var(--card-bg);
            border: 1px solid var(--border-color);
            border-radius: 16px;
            padding: 2rem;
            box-shadow: var(--shadow-md);
            transition: all 0.3s ease;
            position: relative;
            overflow: hidden;
        }

        .table-container::before, .content-card::before {
            content: '';
            position: absolute;
            top: 0;
            left: 0;
            right: 0;
            height: 4px;
            background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
        }

        .table-container:hover, .content-card:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-lg);
        }

        /* Professional Buttons */
        .btn-custom {
            border-radius: 10px;
            padding: 0.75rem 1.5rem;
            font-weight: 600;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            border: none;
            position: relative;
            overflow: hidden;
        }

        .btn-custom::before {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.2), transparent);
            transition: left 0.5s;
        }

        .btn-custom:hover::before {
            left: 100%;
        }

        .btn-custom:hover {
            transform: translateY(-1px);
            box-shadow: var(--shadow-md);
        }

        .btn-primary {
            background: var(--primary-color);
            color: white;
        }

        .btn-primary:hover {
            background: var(--primary-dark);
        }

        /* Enhanced Tables */
        .table {
            border-radius: 12px;
            overflow: hidden;
            box-shadow: var(--shadow-sm);
        }

        .table thead th {
            background: linear-gradient(135deg, #f8fafc, #f1f5f9);
            border: none;
            font-weight: 600;
            color: var(--text-primary);
            padding: 1rem;
            font-size: 0.875rem;
            text-transform: uppercase;
            letter-spacing: 0.05em;
        }

        .table tbody td {
            padding: 1rem;
            border-color: var(--border-color);
            vertical-align: middle;
        }

        .table-hover tbody tr:hover {
            background-color: rgba(59, 130, 246, 0.05);
        }

        /* Professional Form Elements */
        .form-control {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 0.75rem 1rem;
            font-size: 0.875rem;
            transition: all 0.3s ease;
            background-color: var(--card-bg);
        }

        .form-control:focus {
            border-color: var(--primary-light);
            box-shadow: 0 0 0 2px rgba(59, 130, 246, 0.1);
            background-color: #ffffff;
        }

        .form-label {
            font-weight: 500;
            color: var(--text-primary);
            margin-bottom: 0.5rem;
            font-size: 0.875rem;
        }

        /* Enhanced Alerts */
        .alert {
            border: 1px solid var(--border-color);
            border-radius: 8px;
            padding: 1rem 1.5rem;
            font-weight: 400;
        }

        .alert-success {
            background: #f0f9ff;
            color: var(--success-color);
            border-color: var(--success-color);
        }

        .alert-danger {
            background: #fef2f2;
            color: var(--danger-color);
            border-color: var(--danger-color);
        }

        .alert-warning {
            background: #fffbeb;
            color: var(--warning-color);
            border-color: var(--warning-color);
        }

        /* Professional Badges */
        .badge {
            font-weight: 500;
            padding: 0.375rem 0.75rem;
            border-radius: 6px;
            font-size: 0.75rem;
        }

        /* Enhanced Search */
        .search-box {
            max-width: 300px;
            position: relative;
        }

        .search-box .form-control {
            padding-left: 2.5rem;
        }

        .search-box::before {
            content: '\f002';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            left: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--text-muted);
            z-index: 10;
        }

        /* Loading States */
        .loading {
            position: relative;
            overflow: hidden;
        }

        .loading::after {
            content: '';
            position: absolute;
            top: 0;
            left: -100%;
            width: 100%;
            height: 100%;
            background: linear-gradient(90deg, transparent, rgba(255, 255, 255, 0.4), transparent);
            animation: loading 1.5s infinite;
        }

        @keyframes loading {
            0% { left: -100%; }
            100% { left: 100%; }
        }

        /* Responsive Improvements */
        @media (max-width: 768px) {
            .table-container, .content-card {
                padding: 1.5rem;
                margin: 0 -0.5rem;
            }
            
            .navbar-brand {
                font-size: 1.5rem;
            }
            
            .nav-link {
                padding: 0.5rem 0.75rem !important;
                margin: 0.125rem 0;
            }
        }

        /* Professional Animations */
        .fade-in {
            animation: fadeIn 0.5s ease-in;
        }

        @keyframes fadeIn {
            from { opacity: 0; transform: translateY(20px); }
            to { opacity: 1; transform: translateY(0); }
        }

        .slide-in {
            animation: slideIn 0.3s ease-out;
        }

        @keyframes slideIn {
            from { transform: translateX(-20px); opacity: 0; }
            to { transform: translateX(0); opacity: 1; }
        }
    </style>
</head>
<body>
    <!-- Enhanced Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="<?php echo e(url('/')); ?>">
                <div class="me-2">
                    <i class="fas fa-graduation-cap fa-lg"></i>
                </div>
                <div>
                    <div class="fw-bold">TALAS</div>
                    <small class="opacity-75" style="font-size: 0.7rem;">Reading Assessment System</small>
                </div>
            </a>
            <button class="navbar-toggler border-0" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if(auth()->guard()->check()): ?>
                    <?php if(auth()->user()->role === 'clmd_coordinator'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-book-reader"></i> Regional Dashboard
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('users*') ? 'active' : ''); ?>" href="<?php echo e(route('users.index')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-users"></i> User Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('libraries*') ? 'active' : ''); ?>" href="<?php echo e(route('libraries.index')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-book"></i> Library Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('activity-logs*') ? 'active' : ''); ?>" href="<?php echo e(route('activity-logs.index')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-history"></i> Activity Logs
                        </a>
                    </li>
                    <?php elseif(in_array(auth()->user()->role, ['school_coordinator', 'district_coordinator', 'division_coordinator'])): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-book-reader"></i> Reading Dashboard
                        </a>
                    </li>
                    <?php elseif(auth()->user()->role === 'teacher'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-book-reader"></i> Reading Dashboard
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php if(auth()->user()->role === 'teacher'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('teacher/materials*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.materials')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-book-open"></i> Reading Materials
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('teacher/classes*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.classes')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-chalkboard-teacher"></i> My Classes
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('teacher/results*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.results')); ?>" onclick="closeDropdown()">
                            <i class="fa fa-chart-bar"></i> Assessment Results
                        </a>
                    </li>
                    <?php endif; ?>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle d-flex align-items-center" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <div class="me-3 d-flex align-items-center">
                                <?php if(Auth::user()->profile_picture): ?>
                                    <img src="<?php echo e(Storage::url(Auth::user()->profile_picture)); ?>" 
                                         alt="Profile Picture" 
                                         class="rounded-circle border border-white" 
                                         style="width: 32px; height: 32px; object-fit: cover; object-position: center; aspect-ratio: 1 / 1;">
                                <?php else: ?>
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 32px; height: 32px;">
                                        <i class="fas fa-user text-primary" style="font-size: 0.875rem; margin: 0; padding: 0; display: flex; align-items: center; justify-content: center;"></i>
                                    </div>
                                <?php endif; ?>
                            </div>
                            <div class="d-none d-lg-block flex-grow-1">
                                <div class="fw-semibold text-white"><?php echo e(Auth::user()->name); ?></div>
                                <small class="text-white-50" style="font-size: 0.75rem;"><?php echo e(ucfirst(Auth::user()->role)); ?></small>
                            </div>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" style="min-width: 200px; z-index: 99999 !important;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="d-flex align-items-center">
                                    <?php if(Auth::user()->profile_picture): ?>
                                        <img src="<?php echo e(Storage::url(Auth::user()->profile_picture)); ?>" 
                                             alt="Profile Picture" 
                                             class="rounded-circle me-3" 
                                             style="width: 40px; height: 40px; object-fit: cover; object-position: center; aspect-ratio: 1 / 1;">
                                    <?php else: ?>
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div>
                                        <div class="fw-semibold"><?php echo e(Auth::user()->name); ?></div>
                                        <small class="text-muted"><?php echo e(Auth::user()->email); ?></small>
                                    </div>
                                </div>
                            </li>
                            <li>
                                <a href="<?php echo e(route('profile.edit')); ?>" class="dropdown-item d-flex align-items-center py-2" onclick="closeDropdown()">
                                    <i class="fas fa-user-edit me-2 text-primary"></i>
                                    <span>Edit Profile</span>
                                </a>
                            </li>
                            <li>
                                <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline" onsubmit="return confirmLogout()">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item d-flex align-items-center py-2">
                                        <i class="fas fa-sign-out-alt me-2 text-danger"></i>
                                        <span>Sign Out</span>
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <div class="fade-in">
            <?php echo $__env->yieldContent('content'); ?>
        </div>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Security Scripts -->
    <script>
        // Prevent back navigation for authenticated users
        <?php if(auth()->guard()->check()): ?>
        // Clear the history stack and prevent back navigation
        if (window.history && window.history.pushState) {
            // Replace the current history entry to prevent back navigation
            window.history.replaceState(null, null, window.location.href);
            
            // Override the back button behavior
            window.onpopstate = function(event) {
                // Immediately redirect to dashboard if user tries to go back
                window.location.replace('<?php echo e(route("dashboard")); ?>');
            };
            
            // Add additional history entries to prevent back navigation
            window.history.pushState(null, null, window.location.href);
        }
        <?php endif; ?>

        // Logout confirmation
        function confirmLogout() {
            return confirm('Are you sure you want to logout?');
        }

        // Simple close dropdown function for navigation links
        function closeDropdown() {
            // Let Bootstrap handle dropdown closing naturally
            const openDropdowns = document.querySelectorAll('.dropdown-menu.show');
            openDropdowns.forEach(dropdown => {
                const toggle = dropdown.previousElementSibling;
                if (toggle && toggle.getAttribute('data-bs-toggle') === 'dropdown') {
                    const bsDropdown = bootstrap.Dropdown.getInstance(toggle);
                    if (bsDropdown) {
                        bsDropdown.hide();
                    }
                }
            });
        }

        // Clear sensitive data on page unload
        window.addEventListener('beforeunload', function() {
            // Clear any sensitive data from localStorage/sessionStorage
            if (typeof(Storage) !== "undefined") {
                localStorage.clear();
                sessionStorage.clear();
            }
        });

        // Auto-logout after inactivity (30 minutes)
        <?php if(auth()->guard()->check()): ?>
        let inactivityTimer;
        function resetInactivityTimer() {
            clearTimeout(inactivityTimer);
            inactivityTimer = setTimeout(function() {
                if (confirm('You have been inactive for 30 minutes. Do you want to stay logged in?')) {
                    resetInactivityTimer();
                } else {
                    document.querySelector('form[action="<?php echo e(route("logout")); ?>"]').submit();
                }
            }, 30 * 60 * 1000); // 30 minutes
        }

        // Reset timer on user activity
        ['mousedown', 'mousemove', 'keypress', 'scroll', 'touchstart'].forEach(function(name) {
            document.addEventListener(name, resetInactivityTimer, true);
        });

        // Start the timer
        resetInactivityTimer();
        <?php endif; ?>
    </script>
    
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/layouts/app.blade.php ENDPATH**/ ?>