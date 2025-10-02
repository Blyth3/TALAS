

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chart-bar text-primary me-2"></i>Reading Comprehension Assessment Results
        </h2>
        <a href="<?php echo e(route('teacher.materials')); ?>" class="btn btn-outline-primary btn-custom">
            <i class="fas fa-book-open me-2"></i>View Materials
        </a>
    </div>

    <!-- Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <form method="GET" action="<?php echo e(route('teacher.results')); ?>" class="row g-3 align-items-end">
                <div class="col-md-4">
                    <label for="test_type" class="form-label fw-semibold">
                        <i class="fas fa-filter text-primary me-2"></i>Filter by Test Type
                    </label>
                    <select name="test_type" id="test_type" class="form-select" onchange="this.form.submit()">
                        <option value="all" <?php echo e($testType === 'all' ? 'selected' : ''); ?>>All Tests</option>
                        <option value="pre-test" <?php echo e($testType === 'pre-test' ? 'selected' : ''); ?>>Pre-Test Only</option>
                        <option value="post-test" <?php echo e($testType === 'post-test' ? 'selected' : ''); ?>>Post-Test Only</option>
                    </select>
                </div>
                <div class="col-md-8">
                    <div class="d-flex gap-2">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Apply Filter
                        </button>
                        <a href="<?php echo e(route('teacher.results')); ?>" class="btn btn-outline-secondary">
                            <i class="fas fa-times me-2"></i>Clear Filter
                        </a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <?php if($assessments->count() > 0): ?>
        <!-- Summary Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card border">
                    <div class="card-body text-center">
                        <i class="fas fa-clipboard-list fa-2x mb-2 text-muted"></i>
                        <h4 class="text-dark"><?php echo e($assessments->total()); ?></h4>
                        <p class="mb-0 text-muted">
                            <?php if($testType === 'all'): ?>
                                Total Assessments
                            <?php elseif($testType === 'pre-test'): ?>
                                Pre-Test Assessments
                            <?php elseif($testType === 'post-test'): ?>
                                Post-Test Assessments
                            <?php else: ?>
                                Total Assessments
                            <?php endif; ?>
                        </p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border">
                    <div class="card-body text-center">
                        <i class="fas fa-star fa-2x mb-2 text-success"></i>
                        <h4 class="text-dark"><?php echo e($assessments->where('assessment_level', 'Independent')->count()); ?></h4>
                        <p class="mb-0 text-muted">Independent Level</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border">
                    <div class="card-body text-center">
                        <i class="fas fa-chart-line fa-2x mb-2 text-warning"></i>
                        <h4 class="text-dark"><?php echo e($assessments->where('assessment_level', 'Instructional')->count()); ?></h4>
                        <p class="mb-0 text-muted">Instructional Level</p>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card border">
                    <div class="card-body text-center">
                        <i class="fas fa-exclamation-triangle fa-2x mb-2 text-danger"></i>
                        <h4 class="text-dark"><?php echo e($assessments->where('assessment_level', 'Frustration')->count()); ?></h4>
                        <p class="mb-0 text-muted">Frustration Level</p>
                    </div>
                </div>
            </div>
        </div>

        <!-- Results Table -->
        <div class="card">
            <div class="card-header bg-light">
                <h5 class="mb-0">Assessment Results</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="border-0">Student</th>
                                <th class="border-0">Grade</th>
                                <th class="border-0">Test Type</th>
                                <th class="border-0">Score</th>
                                <th class="border-0">Percentage</th>
                                <th class="border-0">Reading Level</th>
                                <th class="border-0">Reading Comprehension Level</th>
                                <th class="border-0">Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php $__currentLoopData = $assessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assessment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <tr>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 32px; height: 32px;">
                                            <span class="fw-semibold text-dark"><?php echo e(strtoupper(substr($assessment->student_name, 0, 1))); ?></span>
                                        </div>
                                        <span class="fw-medium text-dark"><?php echo e($assessment->student_name); ?></span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border">Grade <?php echo e($assessment->grade_level); ?></span>
                                </td>
                                <td>
                                    <?php if($assessment->test_type === 'pre-test'): ?>
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary">
                                            <i class="fas fa-play me-1"></i>Pre-Test
                                        </span>
                                    <?php elseif($assessment->test_type === 'post-test'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                            <i class="fas fa-check me-1"></i>Post-Test
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-secondary bg-opacity-10 text-secondary border border-secondary">
                                            <?php echo e(ucfirst($assessment->test_type)); ?>

                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <span class="fw-semibold text-dark"><?php echo e($assessment->score); ?>/<?php echo e($assessment->max_score); ?></span>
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
                                        <span class="fw-semibold text-dark"><?php echo e(number_format($assessment->percentage, 1)); ?>%</span>
                                    </div>
                                </td>
                                <td>
                                    <span class="badge bg-info bg-opacity-10 text-info border border-info">
                                        <?php echo e(ucfirst($assessment->level)); ?>

                                    </span>
                                </td>
                                <td>
                                    <?php if($assessment->assessment_level === 'Independent'): ?>
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success">
                                            Independent
                                        </span>
                                    <?php elseif($assessment->assessment_level === 'Instructional'): ?>
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning">
                                            Instructional
                                        </span>
                                    <?php else: ?>
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger">
                                            Frustration
                                        </span>
                                    <?php endif; ?>
                                </td>
                                <td>
                                    <div class="text-muted">
                                        <div><?php echo e($assessment->assessment_date ? $assessment->assessment_date->format('M d, Y') : 'N/A'); ?></div>
                                        <small><?php echo e($assessment->assessment_date ? $assessment->assessment_date->format('h:i A') : 'N/A'); ?></small>
                                    </div>
                                </td>
                            </tr>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </tbody>
                    </table>
                </div>
            </div>
            
            
            <?php echo e($assessments->appends(request()->query())->links()); ?>

        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <i class="fas fa-chart-bar fa-4x text-muted mb-3"></i>
            <h4 class="text-muted">No Assessment Results Found</h4>
            <p class="text-muted">Reading comprehension assessment results will appear here once students complete assessments.</p>
            <a href="<?php echo e(route('teacher.materials')); ?>" class="btn btn-primary btn-custom">
                <i class="fas fa-book-open me-2"></i>View Reading Materials
            </a>
        </div>
    <?php endif; ?>
</div>

<style>
.table-container {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1.5rem;
}

.progress {
    border-radius: 10px;
    overflow: hidden;
}

.progress-bar {
    transition: width 0.6s ease;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid #dee2e6;
}

.card-header {
    border-bottom: 1px solid #dee2e6;
    background-color: #f8f9fa;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/results.blade.php ENDPATH**/ ?>