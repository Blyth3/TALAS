

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Enhanced Header Section -->
    <div class="row mb-5">
        <div class="col-12">
            <div class="content-card">
                <div class="d-flex justify-content-between align-items-center">
                    <div>
                        <h2 class="mb-2">
                            <i class="fas fa-book-open text-primary me-3"></i>Reading Materials Library
                        </h2>
                        <p class="text-muted mb-0">Access and manage reading assessment materials for your students</p>
                        <div class="alert alert-info mt-3 mb-0">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Grade Level Access:</strong> You can only access materials that match your students' grade levels. Grade 11 materials are only available for Grade 11 students.
                        </div>
                    </div>
                    <div class="d-flex align-items-center gap-3">
                        <div class="text-end">
                            <div class="fs-4 fw-bold text-primary"><?php echo e($materials->total()); ?></div>
                            <small class="text-muted">
                                <?php if($gradeLevel): ?>
                                    Grade <?php echo e($gradeLevel); ?> Materials
                                <?php else: ?>
                                    Materials Available
                                <?php endif; ?>
                            </small>
                        </div>
                        <a href="<?php echo e(route('teacher.results')); ?>" class="btn btn-primary btn-custom">
                            <i class="fas fa-chart-bar me-2"></i>View Assessment Results
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Enhanced Test Type Selection -->
    <div class="row mb-5">
        <div class="col-md-8">
            <div class="content-card">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h5 class="mb-0">
                        <i class="fas fa-filter me-2 text-primary"></i>Filter by Assessment Type
                    </h5>
                    <div class="d-flex gap-2">
                        <a href="<?php echo e(route('teacher.materials', ['test_type' => 'pre-test'])); ?>" 
                           class="btn <?php echo e($testType === 'pre-test' ? 'btn-primary' : 'btn-outline-primary'); ?> btn-custom">
                            <i class="fas fa-play me-2"></i>Pre-Assessment
                        </a>
                        <a href="<?php echo e(route('teacher.materials', ['test_type' => 'post-test'])); ?>" 
                           class="btn <?php echo e($testType === 'post-test' ? 'btn-primary' : 'btn-outline-primary'); ?> btn-custom">
                            <i class="fas fa-flag-checkered me-2"></i>Post-Assessment
                        </a>
                    </div>
                </div>
                
                <?php if($testType === 'pre-test'): ?>
                    <div class="alert alert-info border-0">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-info-circle fa-lg me-3 mt-1"></i>
                            <div>
                                <h6 class="alert-heading mb-2">Pre-Assessment Materials</h6>
                                <p class="mb-0">These materials are designed for initial assessment to measure baseline reading skills before instruction begins. Use these to establish starting points for your students' reading comprehension levels.</p>
                            </div>
                        </div>
                    </div>
                <?php else: ?>
                    <div class="alert alert-success border-0">
                        <div class="d-flex align-items-start">
                            <i class="fas fa-check-circle fa-lg me-3 mt-1"></i>
                            <div>
                                <h6 class="alert-heading mb-2">Post-Assessment Materials</h6>
                                <p class="mb-0">These materials are designed for final assessment to measure reading skills after instruction completion. Use these to evaluate student progress and learning outcomes.</p>
                            </div>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        <div class="col-md-4">
            <div class="content-card h-100">
                <h6 class="mb-3">
                    <i class="fas fa-filter me-2 text-primary"></i>Filter by Grade Level
                </h6>
                <?php if(count($teacherClasses) > 1): ?>
                    <div class="d-grid gap-2">
                        <a href="<?php echo e(route('teacher.materials', ['test_type' => $testType])); ?>" 
                           class="btn <?php echo e(is_null($gradeLevel) ? 'btn-primary' : 'btn-outline-primary'); ?> btn-custom">
                            <i class="fas fa-list me-2"></i>All Grades
                        </a>
                        <?php $__currentLoopData = $teacherClasses; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <a href="<?php echo e(route('teacher.materials', ['test_type' => $testType, 'grade_level' => $grade])); ?>" 
                               class="btn <?php echo e($gradeLevel == $grade ? 'btn-primary' : 'btn-outline-primary'); ?> btn-custom">
                                <i class="fas fa-graduation-cap me-2"></i>Grade <?php echo e($grade); ?>

                            </a>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                <?php elseif(count($teacherClasses) == 1): ?>
                    <div class="text-center p-3 bg-light rounded">
                        <i class="fas fa-graduation-cap fa-2x text-primary mb-2"></i>
                        <div class="fw-bold text-primary">Grade <?php echo e($teacherClasses[0]); ?></div>
                        <small class="text-muted">Only Grade</small>
                    </div>
                <?php else: ?>
                    <div class="text-center p-3 bg-warning rounded">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                        <div class="fw-bold text-warning">No Classes Found</div>
                        <small class="text-muted">Create classes first</small>
                        <div class="mt-2">
                            <a href="<?php echo e(route('teacher.classes')); ?>" class="btn btn-warning btn-sm">
                                <i class="fas fa-plus me-1"></i>Create Class
                            </a>
                        </div>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if($materials->count() > 0): ?>
        <?php if($gradeLevel): ?>
            <div class="row mb-3">
                <div class="col-12">
                    <div class="alert alert-info">
                        <i class="fas fa-filter me-2"></i>
                        <strong>Filtered by:</strong> Grade <?php echo e($gradeLevel); ?> | 
                        <strong>Test Type:</strong> <?php echo e(ucfirst($testType)); ?> |
                        <a href="<?php echo e(route('teacher.materials', ['test_type' => $testType])); ?>" class="text-decoration-none">
                            <i class="fas fa-times me-1"></i>Clear Grade Filter
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
        <div class="row g-4">
            <?php $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $material): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-4 col-md-6">
                <div class="material-card h-100 d-flex flex-column">
                    <!-- Card Header -->
                    <div class="material-header">
                        <div class="d-flex align-items-start">
                            <div class="material-icon me-3">
                                <i class="fas fa-book text-primary"></i>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="material-title mb-2"><?php echo e($material->title); ?></h5>
                                <div class="material-badges mb-2">
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">Grade <?php echo e($material->grade_level); ?></span>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Card Body -->
                    <div class="material-body flex-grow-1 d-flex flex-column">
                        
                        <!-- Material Info -->
                        <div class="material-info">
                            <div class="info-item">
                                <i class="fas fa-question-circle text-primary"></i>
                                <span><?php echo e($material->questions->count()); ?> Questions</span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-user text-success"></i>
                                <span><?php echo e($material->uploader->name); ?></span>
                            </div>
                            <div class="info-item">
                                <i class="fas fa-calendar text-info"></i>
                                <span><?php echo e($material->created_at->format('M d, Y')); ?></span>
                            </div>
                        </div>
                        
                        <!-- Questions Status -->
                        <div class="questions-status mt-auto">
                            <?php if($material->questions_count > 0): ?>
                                <div class="status-badge status-ready">
                                    <i class="fas fa-check-circle me-1"></i>
                                    <?php echo e($material->questions_count); ?> Questions Ready
                                </div>
                            <?php else: ?>
                                <div class="status-badge status-warning">
                                    <i class="fas fa-exclamation-triangle me-1"></i>
                                    No Questions Available
                                </div>
                            <?php endif; ?>
                        </div>
                    </div>
                    
                    <!-- Card Footer -->
                    <div class="material-footer">
                        <div class="d-grid gap-2">
                            <div class="btn-group" role="group">
                                <a href="<?php echo e(route('teacher.material.show', $material)); ?>" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye me-1"></i>View
                                </a>
                                <a href="<?php echo e(route('teacher.material.download', $material)); ?>" class="btn btn-outline-success btn-sm">
                                    <i class="fas fa-download me-1"></i>Download
                                </a>
                            </div>
                            <?php if($material->questions_count > 0): ?>
                                <a href="<?php echo e(route('teacher.material.select', $material)); ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-play me-2"></i>Start Assessment
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>
                                    <i class="fas fa-ban me-2"></i>Assessment Not Available
                                </button>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>
        
        <div class="d-flex justify-content-center mt-4">
            <?php echo e($materials->links()); ?>

        </div>
    <?php else: ?>
        <div class="row justify-content-center">
            <div class="col-md-8 col-lg-6">
                <div class="content-card text-center py-5">
                    <div class="mb-4">
                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 120px; height: 120px;">
                            <i class="fas fa-book fa-3x text-muted"></i>
                        </div>
                    </div>
                    <?php if(empty($teacherClasses)): ?>
                        <h4 class="text-muted mb-3">No Classes Found</h4>
                        <p class="text-muted mb-4">You need to create classes first before you can access reading materials. Create a class to get started with assessments.</p>
                    <?php else: ?>
                        <h4 class="text-muted mb-3">No Reading Materials Available</h4>
                        <p class="text-muted mb-4">There are currently no reading materials available for the selected assessment type. Please check back later or contact your administrator for new materials.</p>
                    <?php endif; ?>
                    <div class="d-flex justify-content-center gap-3">
                        <?php if(empty($teacherClasses)): ?>
                            <a href="<?php echo e(route('teacher.classes')); ?>" class="btn btn-primary btn-custom">
                                <i class="fas fa-plus me-2"></i>Create Your First Class
                            </a>
                        <?php else: ?>
                            <a href="<?php echo e(route('teacher.materials', ['test_type' => $testType === 'pre-test' ? 'post-test' : 'pre-test'])); ?>" class="btn btn-outline-primary btn-custom">
                                <i class="fas fa-exchange-alt me-2"></i>Switch Assessment Type
                            </a>
                            <a href="<?php echo e(route('teacher.results')); ?>" class="btn btn-primary btn-custom">
                                <i class="fas fa-chart-bar me-2"></i>View Results
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    <?php endif; ?>
</div>

<style>
/* Material Card Enhancements */
.material-card {
    background: var(--card-bg);
    border: 1px solid var(--border-color);
    border-radius: 16px;
    box-shadow: var(--shadow-md);
    transition: all 0.3s ease;
    overflow: hidden;
    position: relative;
    min-height: 400px; /* Set minimum height for consistency */
}

.material-card::before {
    content: '';
    position: absolute;
    top: 0;
    left: 0;
    right: 0;
    height: 4px;
    background: linear-gradient(90deg, var(--primary-color), var(--accent-color));
}

.material-card:hover {
    transform: translateY(-8px);
    box-shadow: var(--shadow-xl);
    border-color: var(--primary-light);
}

.material-header {
    padding: 1.5rem 1.5rem 1rem 1.5rem;
    border-bottom: 1px solid var(--border-color);
}

.material-icon {
    width: 60px;
    height: 60px;
    background: var(--light-bg);
    border-radius: 12px;
    display: flex;
    align-items: center;
    justify-content: center;
    font-size: 1.5rem;
}

.material-title {
    font-weight: 600;
    color: var(--text-primary);
    font-size: 1.1rem;
    line-height: 1.4;
}

.material-badges .badge {
    font-size: 0.75rem;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
}

.material-body {
    padding: 1.5rem;
    flex-grow: 1;
    display: flex;
    flex-direction: column;
}


.material-info {
    display: flex;
    flex-direction: column;
    gap: 0.75rem;
    margin-bottom: 1.5rem;
    flex-grow: 1;
}

.info-item {
    display: flex;
    align-items: center;
    gap: 0.75rem;
    font-size: 0.875rem;
    color: var(--text-secondary);
}

.info-item i {
    width: 16px;
    text-align: center;
}

.questions-status {
    margin-bottom: 1rem;
    margin-top: auto; /* Push to bottom */
}

.status-badge {
    display: inline-flex;
    align-items: center;
    padding: 0.5rem 1rem;
    border-radius: 8px;
    font-size: 0.8rem;
    font-weight: 600;
}

.status-ready {
    background: rgba(5, 150, 105, 0.1);
    color: var(--success-color);
    border: 1px solid rgba(5, 150, 105, 0.2);
}

.status-warning {
    background: rgba(217, 119, 6, 0.1);
    color: var(--warning-color);
    border: 1px solid rgba(217, 119, 6, 0.2);
}

.material-footer {
    padding: 1rem 1.5rem 1.5rem 1.5rem;
    border-top: 1px solid var(--border-color);
    background: rgba(248, 250, 252, 0.5);
    margin-top: auto; /* Ensure footer stays at bottom */
}

.material-footer .btn-group .btn {
    border-radius: 8px;
    font-size: 0.8rem;
    padding: 0.5rem 0.75rem;
}

.material-footer .btn:not(.btn-group .btn) {
    border-radius: 10px;
    font-weight: 600;
    padding: 0.75rem 1rem;
}

/* Responsive Design */
@media (max-width: 768px) {
    .material-card {
        margin-bottom: 1.5rem;
    }
    
    .material-header,
    .material-body,
    .material-footer {
        padding: 1rem;
    }
    
    .material-icon {
        width: 50px;
        height: 50px;
        font-size: 1.25rem;
    }
    
    .material-title {
        font-size: 1rem;
    }
    
    .info-item {
        font-size: 0.8rem;
    }
}

/* Enhanced pagination */
.pagination {
    justify-content: center;
    margin-top: 3rem;
}

.pagination .page-link {
    border-radius: 8px;
    margin: 0 0.25rem;
    border: 1px solid var(--border-color);
    color: var(--text-primary);
    font-weight: 500;
}

.pagination .page-link:hover {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
    color: white;
}

.pagination .page-item.active .page-link {
    background-color: var(--primary-color);
    border-color: var(--primary-color);
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/materials.blade.php ENDPATH**/ ?>