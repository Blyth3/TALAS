

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book-open text-primary me-2"></i><?php echo e($library->title); ?>

        </h2>
        <a href="<?php echo e(route('teacher.materials')); ?>" class="btn btn-secondary btn-custom">
            <i class="fas fa-arrow-left me-2"></i>Back to Materials
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="table-container">
                <div class="row mb-4">
                    <div class="col-md-6">
                        <div class="d-flex align-items-center mb-3">
                            <div class="me-3">
                                <?php if($library->file_type === 'application/pdf'): ?>
                                    <i class="fas fa-file-pdf text-danger fa-4x"></i>
                                <?php elseif(str_contains($library->file_type, 'word')): ?>
                                    <i class="fas fa-file-word text-primary fa-4x"></i>
                                <?php else: ?>
                                    <i class="fas fa-file-alt text-secondary fa-4x"></i>
                                <?php endif; ?>
                            </div>
                            <div>
                                <h4 class="mb-1"><?php echo e($library->title); ?></h4>
                                <div class="mb-2">
                                    <span class="badge bg-info me-2"><?php echo e(ucfirst($library->category)); ?></span>
                                    <span class="badge bg-secondary">Grade <?php echo e($library->grade_level); ?></span>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>
                                    Uploaded by: <?php echo e($library->uploader->name); ?>

                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end">
                            <div class="mb-2">
                                <span class="badge bg-warning fs-6">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo e($library->time_limit_minutes); ?> minutes
                                </span>
                            </div>
                            <div class="mb-2">
                                <?php if($library->questions->count() > 0): ?>
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-question-circle me-1"></i>
                                        <?php echo e($library->questions->count()); ?> Questions
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-exclamation-triangle me-1"></i>
                                        No Questions
                                    </span>
                                <?php endif; ?>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?php echo e($library->created_at->format('M d, Y')); ?>

                            </small>
                        </div>
                    </div>
                </div>

                <?php if($library->description): ?>
                <div class="mb-4">
                    <h5><i class="fas fa-info-circle me-2"></i>Description</h5>
                    <p class="text-muted"><?php echo e($library->description); ?></p>
                </div>
                <?php endif; ?>

                <?php if($library->reading_passage): ?>
                <div class="mb-4">
                    <h5><i class="fas fa-book-reader me-2"></i>Reading Passage</h5>
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        <strong>Reading passage will be shown during the assessment.</strong>
                        <br>
                        <small>The passage is available for the timed reading assessment and will be displayed when you start the test.</small>
                    </div>
                </div>
                <?php endif; ?>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <a href="<?php echo e(route('teacher.material.download', $library)); ?>" class="btn btn-success btn-lg me-2">
                <i class="fas fa-download me-2"></i>Download Material
            </a>
            <?php if($library->questions->count() > 0): ?>
                <a href="<?php echo e(route('teacher.material.select', $library)); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-play me-2"></i>Start Reading Assessment
                </a>
            <?php else: ?>
                <button class="btn btn-secondary btn-lg" disabled>
                    <i class="fas fa-ban me-2"></i>No Questions Available
                </button>
            <?php endif; ?>
        </div>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="table-container">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle text-info me-2"></i>Assessment Details
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong><i class="fas fa-book me-2 text-primary"></i>Category:</strong>
                        <span class="badge bg-info ms-2"><?php echo e(ucfirst($library->category)); ?></span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-graduation-cap me-2 text-primary"></i>Grade Level:</strong>
                        <span class="badge bg-secondary ms-2">Grade <?php echo e($library->grade_level); ?></span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-clock me-2 text-primary"></i>Time Limit:</strong>
                        <span class="ms-2"><?php echo e($library->time_limit_minutes); ?> minutes</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-question-circle me-2 text-primary"></i>Questions:</strong>
                        <span class="ms-2"><?php echo e($library->questions->count()); ?> questions</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-file me-2 text-primary"></i>File Type:</strong>
                        <span class="ms-2"><?php echo e($library->file_type); ?></span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-weight me-2 text-primary"></i>File Size:</strong>
                        <span class="ms-2"><?php echo e(number_format($library->file_size / 1024, 1)); ?> KB</span>
                    </li>
                </ul>
                
                <?php if($library->questions->count() > 0): ?>
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Ready for Assessment!</strong><br>
                    This material has <?php echo e($library->questions->count()); ?> questions and is ready for student assessment.
                </div>
                <?php else: ?>
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>No Questions Available</strong><br>
                    This material doesn't have any assessment questions yet.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/material-detail.blade.php ENDPATH**/ ?>