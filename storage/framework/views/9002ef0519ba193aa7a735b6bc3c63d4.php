

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book-open text-primary me-2"></i>Reading Materials
        </h2>
        <div class="d-flex align-items-center">
            <span class="badge bg-info me-3"><?php echo e($materials->total()); ?> Materials Available</span>
            <a href="<?php echo e(route('teacher.results')); ?>" class="btn btn-outline-primary btn-custom">
                <i class="fas fa-chart-bar me-2"></i>View Results
            </a>
        </div>
    </div>

    <!-- Test Type Selection -->
    <div class="row mb-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-filter me-2"></i>Filter by Test Type
                    </h5>
                    <div class="btn-group" role="group">
                        <a href="<?php echo e(route('teacher.materials', ['test_type' => 'pre-test'])); ?>" 
                           class="btn <?php echo e($testType === 'pre-test' ? 'btn-primary' : 'btn-outline-primary'); ?>">
                            <i class="fas fa-play me-2"></i>Pre-Test
                        </a>
                        <a href="<?php echo e(route('teacher.materials', ['test_type' => 'post-test'])); ?>" 
                           class="btn <?php echo e($testType === 'post-test' ? 'btn-primary' : 'btn-outline-primary'); ?>">
                            <i class="fas fa-flag-checkered me-2"></i>Post-Test
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-6">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-info-circle me-2"></i>Test Type Info
                    </h5>
                    <?php if($testType === 'pre-test'): ?>
                        <p class="mb-0 text-muted">
                            <strong>Pre-Test:</strong> Initial assessment to measure baseline reading skills before instruction.
                        </p>
                    <?php else: ?>
                        <p class="mb-0 text-muted">
                            <strong>Post-Test:</strong> Final assessment to measure reading skills after instruction completion.
                        </p>
                    <?php endif; ?>
                </div>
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
        <div class="row">
            <?php $__currentLoopData = $materials; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $material): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <div class="card-body">
                        <div class="d-flex align-items-start mb-3">
                            <div class="me-3">
                                <?php if($material->file_type === 'application/pdf'): ?>
                                    <i class="fas fa-file-pdf text-danger fa-3x"></i>
                                <?php elseif(str_contains($material->file_type, 'word')): ?>
                                    <i class="fas fa-file-word text-primary fa-3x"></i>
                                <?php else: ?>
                                    <i class="fas fa-file-alt text-secondary fa-3x"></i>
                                <?php endif; ?>
                            </div>
                            <div class="flex-grow-1">
                                <h5 class="card-title mb-1"><?php echo e($material->title); ?></h5>
                                <div class="mb-2">
                                    <span class="badge bg-info me-1"><?php echo e(ucfirst($material->category)); ?></span>
                                    <span class="badge bg-secondary">Grade <?php echo e($material->grade_level); ?></span>
                                </div>
                                <?php if($material->description): ?>
                                    <p class="card-text text-muted small"><?php echo e(Str::limit($material->description, 100)); ?></p>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>
                                Time Limit: <?php echo e($material->time_limit_minutes); ?> minutes
                            </small>
                        </div>
                        
                        <div class="mb-3">
                            <small class="text-muted">
                                <i class="fas fa-user me-1"></i>
                                Uploaded by: <?php echo e($material->uploader->name); ?>

                            </small>
                        </div>
                        
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?php echo e($material->created_at->format('M d, Y')); ?>

                            </small>
                            <div>
                                <?php if($material->questions_count > 0): ?>
                                    <span class="badge bg-success me-1">
                                        <i class="fas fa-question-circle me-1"></i>
                                        <?php echo e($material->questions_count); ?> Questions
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-warning">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        No Questions
                                    </span>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="card-footer bg-transparent">
                        <div class="d-grid gap-2">
                            <a href="<?php echo e(route('teacher.material.show', $material)); ?>" class="btn btn-outline-primary btn-sm">
                                <i class="fas fa-eye me-2"></i>View Details
                            </a>
                            <a href="<?php echo e(route('teacher.material.download', $material)); ?>" class="btn btn-outline-success btn-sm">
                                <i class="fas fa-download me-2"></i>Download
                            </a>
                            <?php if($material->questions_count > 0): ?>
                                <a href="<?php echo e(route('teacher.material.select', $material)); ?>" class="btn btn-primary btn-sm">
                                    <i class="fas fa-play me-2"></i>Start Assessment
                                </a>
                            <?php else: ?>
                                <button class="btn btn-secondary btn-sm" disabled>
                                    <i class="fas fa-ban me-2"></i>No Questions Available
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
        <div class="text-center py-5">
            <i class="fas fa-book fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No Reading Materials Available</h4>
            <p class="text-muted">Check back later for new reading materials uploaded by administrators.</p>
        </div>
    <?php endif; ?>
</div>

<style>
.card {
    transition: transform 0.2s, box-shadow 0.2s;
    border: none;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.card-footer {
    border-top: 1px solid rgba(0,0,0,0.125);
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/materials.blade.php ENDPATH**/ ?>