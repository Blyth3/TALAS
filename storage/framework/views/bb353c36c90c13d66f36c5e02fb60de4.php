

<?php $__env->startSection('title', 'TALAS - Reading Assessment Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-book-reader text-primary me-2"></i>Reading Assessment Dashboard
                </h2>
            </div>

            <!-- Reading Assessment Statistics Cards -->
            <div class="row mb-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-clipboard-list fa-2x mb-2"></i>
                            <h4><?php echo e($totalAssessments); ?></h4>
                            <p class="mb-0">Total Assessments</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-day fa-2x mb-2"></i>
                            <h4><?php echo e($todayAssessments); ?></h4>
                            <p class="mb-0">Today's Assessments</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-info text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-calendar-week fa-2x mb-2"></i>
                            <h4><?php echo e($thisWeekAssessments); ?></h4>
                            <p class="mb-0">This Week</p>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-white">
                        <div class="card-body text-center">
                            <i class="fas fa-chart-line fa-2x mb-2"></i>
                            <h4><?php echo e(number_format($averageScore, 1)); ?>%</h4>
                            <p class="mb-0">Average Score</p>
                        </div>
                    </div>
                </div>
            </div>


            <!-- Recent Assessments Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-history me-2"></i>Recent Reading Assessments
                    </h5>
                </div>
                <div class="card-body">
                    <?php if($recentAssessments->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Student</th>
                                        <th>Grade</th>
                                        <th>Assessment Type</th>
                                        <th>Score</th>
                                        <th>Level</th>
                                        <th>Date</th>
                                        <th>Assessor</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentAssessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assessment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="avatar-circle me-2">
                                                    <?php echo e(strtoupper(substr($assessment->student_name, 0, 1))); ?>

                                                </div>
                                                <?php echo e($assessment->student_name); ?>

                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo e($assessment->grade_level); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary"><?php echo e(ucfirst($assessment->assessment_type)); ?></span>
                                        </td>
                                        <td>
                                            <strong><?php echo e($assessment->score); ?>/<?php echo e($assessment->max_score); ?></strong>
                                            <br>
                                            <small class="text-muted"><?php echo e(number_format($assessment->percentage, 1)); ?>%</small>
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
                                        <td><?php echo e($assessment->assessment_date->format('M d, Y')); ?></td>
                                        <td>
                                            <small><?php echo e($assessment->user->name); ?></small>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No assessments found</h5>
                            <p class="text-muted">Reading assessments will appear here once they are added to the system.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>

        </div>
    </div>
</div>

<style>
.avatar-circle {
    width: 32px;
    height: 32px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/admin/dashboard.blade.php ENDPATH**/ ?>