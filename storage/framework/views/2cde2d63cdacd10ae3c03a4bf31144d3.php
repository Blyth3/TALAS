

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chart-bar text-primary me-2"></i>Assessment Results
        </h2>
        <a href="<?php echo e(route('teacher.materials')); ?>" class="btn btn-outline-primary btn-custom">
            <i class="fas fa-book-open me-2"></i>View Materials
        </a>
    </div>

    <?php if($assessments->count() > 0): ?>
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                        <h4><?php echo e($assessments->total()); ?></h4>
                        <p class="mb-0">Total Assessments</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-2x mb-2"></i>
                        <h4><?php echo e($assessments->where('level', 'advanced')->count()); ?></h4>
                        <p class="mb-0">Advanced Level</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-2x mb-2"></i>
                        <h4><?php echo e($assessments->where('level', 'intermediate')->count()); ?></h4>
                        <p class="mb-0">Intermediate Level</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body text-center">
                        <i class="fas fa-seedling fa-2x mb-2"></i>
                        <h4><?php echo e($assessments->where('level', 'beginner')->count()); ?></h4>
                        <p class="mb-0">Beginner Level</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="table-container">
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Student</th>
                            <th>Grade</th>
                            <th>Assessment Type</th>
                            <th>Score</th>
                            <th>Percentage</th>
                            <th>Level</th>
                            <th>Date</th>
                            <th>Notes</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $assessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assessment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="avatar-circle me-2">
                                        <?php echo e(strtoupper(substr($assessment->student_name, 0, 1))); ?>

                                    </div>
                                    <strong><?php echo e($assessment->student_name); ?></strong>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info">Grade <?php echo e($assessment->grade_level); ?></span>
                            </td>
                            <td>
                                <span class="badge bg-secondary"><?php echo e(ucfirst($assessment->assessment_type)); ?></span>
                            </td>
                            <td>
                                <strong><?php echo e($assessment->score); ?>/<?php echo e($assessment->max_score); ?></strong>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="progress me-2" style="width: 60px; height: 20px;">
                                        <div class="progress-bar 
                                            <?php if($assessment->percentage >= 80): ?> bg-success
                                            <?php elseif($assessment->percentage >= 60): ?> bg-warning
                                            <?php else: ?> bg-danger
                                            <?php endif; ?>" 
                                            style="width: <?php echo e($assessment->percentage); ?>%">
                                        </div>
                                    </div>
                                    <span class="fw-bold"><?php echo e(number_format($assessment->percentage, 1)); ?>%</span>
                                </div>
                            </td>
                            <td>
                                <?php if($assessment->level === 'advanced'): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-star me-1"></i>Advanced
                                    </span>
                                <?php elseif($assessment->level === 'intermediate'): ?>
                                    <span class="badge bg-warning">
                                        <i class="fas fa-chart-line me-1"></i>Intermediate
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-info">
                                        <i class="fas fa-seedling me-1"></i>Beginner
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <small><?php echo e($assessment->assessment_date->format('M d, Y')); ?></small>
                                <br>
                                <small class="text-muted"><?php echo e($assessment->assessment_date->format('h:i A')); ?></small>
                            </td>
                            <td>
                                <?php if($assessment->notes): ?>
                                    <small class="text-muted"><?php echo e($assessment->notes); ?></small>
                                <?php else: ?>
                                    <small class="text-muted">-</small>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                <?php echo e($assessments->links()); ?>

            </div>
        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No Assessment Results Found</h4>
            <p class="text-muted">Assessment results will appear here once students complete reading assessments.</p>
            <a href="<?php echo e(route('teacher.materials')); ?>" class="btn btn-primary btn-custom">
                <i class="fas fa-book-open me-2"></i>View Reading Materials
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
.avatar-circle {
    width: 35px;
    height: 35px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    display: flex;
    align-items: center;
    justify-content: center;
    color: white;
    font-weight: bold;
    font-size: 14px;
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    transition: width 0.6s ease;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/results.blade.php ENDPATH**/ ?>