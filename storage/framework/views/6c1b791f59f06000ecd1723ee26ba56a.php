<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo $__env->yieldContent('title', 'TALAS'); ?></title>
    
    <!-- Bootstrap 5 -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- FontAwesome for icons -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">

    <style>
        /* Body & Background */
        body {
            background: linear-gradient(135deg, #e9ecef 0%, #f8f9fa 100%);
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
        }

        /* Navbar */
        .navbar {
            box-shadow: 0 2px 8px rgba(0,0,0,0.1);
        }
        .navbar-brand {
            font-weight: 700;
            font-size: 1.5rem;
        }
        .nav-link.active {
            font-weight: 600;
            color: #fff !important;
            background-color: #0d6efd;
            border-radius: 8px;
            transition: background 0.3s;
        }
        .nav-link:hover {
            background-color: rgba(13, 110, 253, 0.75);
            border-radius: 8px;
            color: #fff !important;
        }

        /* Container & Cards */
        .table-container, .content-card {
            background: #fff;
            border-radius: 12px;
            padding: 25px;
            box-shadow: 0 6px 18px rgba(0,0,0,0.08);
            transition: transform 0.2s;
        }
        .table-container:hover, .content-card:hover {
            transform: translateY(-3px);
        }

        /* Buttons */
        .btn-custom {
            border-radius: 8px;
            padding: 8px 18px;
            font-weight: 500;
            transition: all 0.2s;
        }
        .btn-custom:hover {
            transform: translateY(-1px);
        }

        /* Table Styling */
        table th, table td {
            vertical-align: middle !important;
        }
        .table-hover tbody tr:hover {
            background-color: rgba(13, 110, 253, 0.05);
        }

        /* Search Box */
        .search-box {
            max-width: 300px;
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="<?php echo e(url('/')); ?>">TALAS</a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav" 
                aria-controls="navbarNav" aria-expanded="false" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>
            
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav me-auto">
                    <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('dashboard') ? 'active' : ''); ?>" href="<?php echo e(route('dashboard')); ?>">
                            <i class="fa fa-book-reader"></i> Reading Dashboard
                        </a>
                    </li>
                    <?php if(auth()->user()->role === 'admin'): ?>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('users*') ? 'active' : ''); ?>" href="<?php echo e(route('users.index')); ?>">
                            <i class="fa fa-users"></i> User Management
                        </a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link <?php echo e(request()->is('libraries*') ? 'active' : ''); ?>" href="<?php echo e(route('libraries.index')); ?>">
                            <i class="fa fa-book"></i> Library Management
                        </a>
                    </li>
                    <?php endif; ?>
            <?php if(auth()->user()->role === 'teacher'): ?>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->is('teacher/materials*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.materials')); ?>">
                    <i class="fa fa-book-open"></i> Reading Materials
                </a>
            </li>
            <li class="nav-item">
                <a class="nav-link <?php echo e(request()->is('teacher/results*') ? 'active' : ''); ?>" href="<?php echo e(route('teacher.results')); ?>">
                    <i class="fa fa-chart-bar"></i> Assessment Results
                </a>
            </li>
            <?php endif; ?>
                    <?php endif; ?>
                </ul>
                
                <ul class="navbar-nav">
                    <?php if(auth()->guard()->check()): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
                            <i class="fa fa-user"></i> <?php echo e(Auth::user()->name); ?>

                        </a>
                        <ul class="dropdown-menu">
                            <li>
                                <form method="POST" action="<?php echo e(route('logout')); ?>" class="d-inline">
                                    <?php echo csrf_field(); ?>
                                    <button type="submit" class="dropdown-item">
                                        <i class="fa fa-sign-out-alt"></i> Logout
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </li>
                    <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="<?php echo e(route('login')); ?>">
                            <i class="fa fa-sign-in-alt"></i> Login
                        </a>
                    </li>
                    <?php endif; ?>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container py-5">
        <?php echo $__env->yieldContent('content'); ?>
    </div>

    <!-- Bootstrap JS Bundle -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <?php echo $__env->yieldPushContent('scripts'); ?>
</body>
</html>
<?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/layouts/app.blade.php ENDPATH**/ ?>