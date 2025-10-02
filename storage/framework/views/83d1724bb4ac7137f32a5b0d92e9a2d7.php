<?php $__env->startSection('title', 'CLMD Reading Coordinator Dashboard'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">
                <i class="fas fa-tachometer-alt text-secondary me-2"></i>CLMD Reading Coordinator Dashboard
            </h2>
            <p class="text-muted mb-0">Welcome back, <?php echo e(Auth::user()->name); ?>! - Region I (Ilocos Region) Overview</p>
        </div>
        <div class="text-end">
            <span class="badge bg-secondary fs-6">
                <i class="fas fa-globe me-1"></i>Region I (Ilocos Region)
            </span>
        </div>
    </div>

    <!-- Filter Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body">
                    <form method="GET" action="<?php echo e(request()->url()); ?>" class="row g-3 align-items-end">
                        <div class="col-md-2">
                            <label for="division_id" class="form-label">
                                <i class="fas fa-building me-1"></i>Division
                            </label>
                            <select class="form-select" id="division_id" name="division_id" onchange="loadDistricts(this.value)">
                                <option value="">All Divisions</option>
                                <?php $__currentLoopData = $divisions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <option value="<?php echo e($division->id); ?>" <?php echo e($selectedDivisionId == $division->id ? 'selected' : ''); ?>>
                                        <?php echo e($division->name); ?>

                                    </option>
                                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="district_id" class="form-label">
                                <i class="fas fa-map-marker-alt me-1"></i>District
                            </label>
                            <select class="form-select" id="district_id" name="district_id" onchange="loadSchools(this.value)">
                                <option value="">All Districts</option>
                                <?php if($selectedDivisionId): ?>
                                    <?php $__currentLoopData = $districts->where('division_id', $selectedDivisionId); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $district): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($district->id); ?>" <?php echo e($selectedDistrictId == $district->id ? 'selected' : ''); ?>>
                                            <?php echo e($district->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="school_id" class="form-label">
                                <i class="fas fa-school me-1"></i>School
                            </label>
                            <select class="form-select" id="school_id" name="school_id">
                                <option value="">All Schools</option>
                                <?php if($selectedDistrictId): ?>
                                    <?php $__currentLoopData = $schools->where('district_id', $selectedDistrictId); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $school): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($school->id); ?>" <?php echo e($selectedSchoolId == $school->id ? 'selected' : ''); ?>>
                                            <?php echo e($school->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                <?php endif; ?>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <div class="d-flex gap-3">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-filter me-1"></i>Apply Filter
                                </button>
                                <?php if($selectedDivisionId || $selectedDistrictId || $selectedSchoolId): ?>
                                <a href="<?php echo e(request()->url()); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times me-1"></i>Clear Filter
                                </a>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-clipboard-check fa-2x text-primary"></i>
                        </div>
                    </div>
                    <h3 class="mb-1 text-primary"><?php echo e($totalAssessments); ?></h3>
                    <p class="text-muted mb-0">Total Assessments</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-success bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-users fa-2x text-success"></i>
                        </div>
                    </div>
                    <h3 class="mb-1 text-success"><?php echo e($totalStudents); ?></h3>
                    <p class="text-muted mb-0">Total Students</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-info bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-chalkboard-teacher fa-2x text-info"></i>
                        </div>
                    </div>
                    <h3 class="mb-1 text-info"><?php echo e($totalClasses); ?></h3>
                    <p class="text-muted mb-0">Classes</p>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="d-flex align-items-center justify-content-center mb-3">
                        <div class="bg-warning bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center" style="width: 60px; height: 60px;">
                            <i class="fas fa-star fa-2x text-warning"></i>
                        </div>
                    </div>
                    <h3 class="mb-1 text-warning"><?php echo e($independentCount); ?></h3>
                    <p class="text-muted mb-0">Independent Level</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row mb-4">
        <!-- Comprehension Results Chart -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-bar text-primary me-2"></i>Comprehension Results
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="comprehensionChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Reading Level Chart -->
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">
                        <i class="fas fa-book-reader text-info me-2"></i>Reading Level Distribution
                    </h5>
                </div>
                <div class="card-body">
                    <canvas id="readingLevelChart" height="300"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Predictive Analysis Row -->
    <div class="row mb-4">
        <!-- Score Trends Over Time -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-line text-success me-2"></i>Score Patterns & Trends
                    </h5>
                    <small class="text-muted">Monthly average scores to identify performance patterns</small>
                </div>
                <div class="card-body">
                    <canvas id="scoreTrendsChart" height="300"></canvas>
                </div>
            </div>
        </div>

        <!-- Performance Insights -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">
                        <i class="fas fa-lightbulb text-warning me-2"></i>Performance Insights
                    </h5>
                </div>
                <div class="card-body">
                    <?php if(count($monthlyData['averages']) > 0): ?>
                        <?php
                            $latestScore = end($monthlyData['averages']);
                            $previousScore = count($monthlyData['averages']) > 1 ? $monthlyData['averages'][count($monthlyData['averages']) - 2] : $latestScore;
                            $trend = $latestScore > $previousScore ? 'improving' : ($latestScore < $previousScore ? 'declining' : 'stable');
                        ?>
                        
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-chart-line text-<?php echo e($trend === 'improving' ? 'success' : ($trend === 'declining' ? 'danger' : 'info')); ?> me-2"></i>
                                <span class="fw-semibold">Overall Trend</span>
                            </div>
                            <span class="badge bg-<?php echo e($trend === 'improving' ? 'success' : ($trend === 'declining' ? 'danger' : 'info')); ?>">
                                <?php echo e(ucfirst($trend)); ?>

                            </span>
                        </div>

                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-percentage text-primary me-2"></i>
                                <span class="fw-semibold">Latest Average</span>
                            </div>
                            <h4 class="text-primary mb-0"><?php echo e($latestScore); ?>%</h4>
                        </div>

                        <?php if(count($monthlyData['averages']) > 1): ?>
                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-arrow-<?php echo e($trend === 'improving' ? 'up' : ($trend === 'declining' ? 'down' : 'right')); ?> text-<?php echo e($trend === 'improving' ? 'success' : ($trend === 'declining' ? 'danger' : 'info')); ?> me-2"></i>
                                <span class="fw-semibold">Change</span>
                            </div>
                            <span class="text-<?php echo e($trend === 'improving' ? 'success' : ($trend === 'declining' ? 'danger' : 'info')); ?>">
                                <?php echo e($trend === 'improving' ? '+' : ($trend === 'declining' ? '-' : '')); ?><?php echo e(abs($latestScore - $previousScore)); ?>%
                            </span>
                        </div>
                        <?php endif; ?>

                        <div class="mb-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-calendar text-secondary me-2"></i>
                                <span class="fw-semibold">Data Points</span>
                            </div>
                            <span class="text-muted"><?php echo e(count($monthlyData['averages'])); ?> months</span>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-3">
                            <i class="fas fa-chart-line fa-2x text-muted mb-2"></i>
                            <p class="text-muted mb-0">No trend data available yet</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>

    <!-- Reading Level Performance Analysis -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">
                        <i class="fas fa-analytics text-info me-2"></i>Reading Level Performance Analysis
                    </h5>
                    <small class="text-muted">Average scores and trends by reading level</small>
                </div>
                <div class="card-body">
                    <div class="row">
                        <?php $__currentLoopData = $readingLevelTrends; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $level => $data): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="col-md-3 mb-3">
                            <div class="text-center p-3 border rounded">
                                <h6 class="text-capitalize mb-2"><?php echo e($level); ?> Level</h6>
                                <h4 class="text-primary mb-1"><?php echo e($data['average']); ?>%</h4>
                                <div class="d-flex justify-content-center align-items-center mb-2">
                                    <?php if($data['trend'] === 'improving'): ?>
                                        <i class="fas fa-arrow-up text-success me-1"></i>
                                        <span class="badge bg-success">Improving</span>
                                    <?php elseif($data['trend'] === 'declining'): ?>
                                        <i class="fas fa-arrow-down text-danger me-1"></i>
                                        <span class="badge bg-danger">Declining</span>
                                    <?php else: ?>
                                        <i class="fas fa-minus text-info me-1"></i>
                                        <span class="badge bg-info">Stable</span>
                                    <?php endif; ?>
                                </div>
                                <small class="text-muted"><?php echo e($data['count']); ?> assessments</small>
                            </div>
                        </div>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Prescriptive Analysis - Pre-Test and Post-Test Pie Charts -->
    <div class="row mb-4 prescriptive-analysis">
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie text-primary me-2"></i>Pre-Test Performance Distribution
                    </h5>
                    <small class="text-muted">Initial assessment results breakdown</small>
                </div>
                <div class="card-body">
                    <canvas id="preTestPieChart" height="200"></canvas>
                </div>
            </div>
        </div>
        <div class="col-lg-6">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-0">
                        <i class="fas fa-chart-pie text-success me-2"></i>Post-Test Performance Distribution
                    </h5>
                    <small class="text-muted">Final assessment results breakdown</small>
                </div>
                <div class="card-body">
                    <canvas id="postTestPieChart" height="200"></canvas>
                </div>
            </div>
        </div>
    </div>

    <!-- Grade 11 & 12 Score Improvement (Consolidated) -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-1 fw-semibold text-dark">Grade 11 & 12 Score Improvement (Consolidated)</h5>
                    <small class="text-muted">Comparison of Pre-Test vs Post-Test average scores by grade level</small>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-bordered table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th class="text-center">Grade Level</th>
                                    <th class="text-center">Pre-Test Avg</th>
                                    <th class="text-center">Post-Test Avg</th>
                                    <th class="text-center">Improvement</th>
                                </tr>
                            </thead>
                            <tbody>
                                <tr>
                                    <td class="text-center fw-semibold">Grade 11</td>
                                    <td class="text-center text-primary fw-semibold"><?php echo e($grade11Data['preTestAvg']); ?></td>
                                    <td class="text-center text-success fw-semibold"><?php echo e($grade11Data['postTestAvg']); ?></td>
                                    <td class="text-center <?php echo e($grade11Data['improvement'] >= 0 ? 'text-success' : 'text-danger'); ?> fw-semibold">
                                        <?php echo e($grade11Data['improvement'] >= 0 ? '+' : ''); ?><?php echo e($grade11Data['improvement']); ?>%
                                    </td>
                                </tr>
                                <tr>
                                    <td class="text-center fw-semibold">Grade 12</td>
                                    <td class="text-center text-primary fw-semibold"><?php echo e($grade12Data['preTestAvg']); ?></td>
                                    <td class="text-center text-success fw-semibold"><?php echo e($grade12Data['postTestAvg']); ?></td>
                                    <td class="text-center <?php echo e($grade12Data['improvement'] >= 0 ? 'text-success' : 'text-danger'); ?> fw-semibold">
                                        <?php echo e($grade12Data['improvement'] >= 0 ? '+' : ''); ?><?php echo e($grade12Data['improvement']); ?>%
                                    </td>
                                </tr>
                                <tr class="table-info">
                                    <td class="text-center fw-bold">Overall</td>
                                    <td class="text-center text-primary fw-bold"><?php echo e($overallData['preTestAvg']); ?></td>
                                    <td class="text-center text-success fw-bold"><?php echo e($overallData['postTestAvg']); ?></td>
                                    <td class="text-center <?php echo e($overallData['improvement'] >= 0 ? 'text-success' : 'text-danger'); ?> fw-bold">
                                        <?php echo e($overallData['improvement'] >= 0 ? '+' : ''); ?><?php echo e($overallData['improvement']); ?>%
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                    <div class="mt-4 p-3 bg-light rounded">
                        <h6 class="mb-2 fw-semibold">Improvement Calculation:</h6>
                        <p class="mb-1 small text-muted">
                            <strong>Formula:</strong> Improvement % = ((Post-test Avg – Pre-test Avg) / Pre-test Avg) × 100
                        </p>
                        <p class="mb-0 small text-muted">
                            <strong>Sample Calculation (Overall):</strong> ((<?php echo e($overallData['postTestAvg']); ?> – <?php echo e($overallData['preTestAvg']); ?>) / <?php echo e($overallData['preTestAvg']); ?>) × 100 = <?php echo e($overallData['improvement'] >= 0 ? '+' : ''); ?><?php echo e($overallData['improvement']); ?>%
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Actions Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-lg">
                <div class="card-header bg-white border-0 pb-0">
                    <h5 class="mb-1 fw-semibold text-dark">Recommended Actions</h5>
                    <small class="text-muted">Strategic interventions for each performance level</small>
                </div>
                <div class="card-body p-4">
                    <div class="row g-4">
                        <!-- Independent Level -->
                        <?php if($independentCount > 0): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="h-100 border-0 shadow-sm rounded-3 overflow-hidden" style="background: linear-gradient(135deg, #d4edda 0%, #c3e6cb 100%);">
                                <div class="p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-success rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fas fa-star text-white fa-lg"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 text-success fw-bold">Independent</h5>
                                            <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-semibold">
                                                <?php echo e($independentCount); ?> students
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <span class="badge bg-success text-white px-3 py-2 rounded-pill fw-semibold">
                                            <i class="fas fa-trophy me-1"></i>Score: 8-10 - Grade Ready
                                        </span>
                                    </div>
                                    <div class="action-list">
                                        <div class="d-flex align-items-center mb-2 p-2 rounded" style="background: rgba(40, 167, 69, 0.1);">
                                            <i class="fas fa-check-circle text-success me-3"></i>
                                            <span class="text-dark fw-medium">Continue current approach</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2 p-2 rounded" style="background: rgba(40, 167, 69, 0.1);">
                                            <i class="fas fa-book-open text-success me-3"></i>
                                            <span class="text-dark fw-medium">Advanced materials</span>
                                        </div>
                                        <div class="d-flex align-items-center p-2 rounded" style="background: rgba(40, 167, 69, 0.1);">
                                            <i class="fas fa-user-friends text-success me-3"></i>
                                            <span class="text-dark fw-medium">Peer tutoring</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Instructional Level -->
                        <?php if($instructionalCount > 0): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="h-100 border-0 shadow-sm rounded-3 overflow-hidden" style="background: linear-gradient(135deg, #fff3cd 0%, #ffeaa7 100%);">
                                <div class="p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-warning rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fas fa-exclamation-triangle text-white fa-lg"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 text-warning fw-bold">Instructional</h5>
                                            <span class="badge bg-warning text-white px-3 py-2 rounded-pill fw-semibold">
                                                <?php echo e($instructionalCount); ?> students
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <span class="badge bg-warning text-white px-3 py-2 rounded-pill fw-semibold">
                                            <i class="fas fa-tools me-1"></i>Score: 5-7 - Needs Intervention
                                        </span>
                                    </div>
                                    <div class="action-list">
                                        <div class="d-flex align-items-center mb-2 p-2 rounded" style="background: rgba(255, 193, 7, 0.1);">
                                            <i class="fas fa-users text-warning me-3"></i>
                                            <span class="text-dark fw-medium">Small group instruction</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2 p-2 rounded" style="background: rgba(255, 193, 7, 0.1);">
                                            <i class="fas fa-cogs text-warning me-3"></i>
                                            <span class="text-dark fw-medium">Targeted interventions</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2 p-2 rounded" style="background: rgba(255, 193, 7, 0.1);">
                                            <i class="fas fa-chart-line text-warning me-3"></i>
                                            <span class="text-dark fw-medium">Progress monitoring</span>
                                        </div>
                                        <div class="d-flex align-items-center p-2 rounded" style="background: rgba(255, 193, 7, 0.1);">
                                            <i class="fas fa-dumbbell text-warning me-3"></i>
                                            <span class="text-dark fw-medium">Extra practice</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>

                        <!-- Frustration Level -->
                        <?php if($frustrationCount > 0): ?>
                        <div class="col-lg-4 col-md-6">
                            <div class="h-100 border-0 shadow-sm rounded-3 overflow-hidden" style="background: linear-gradient(135deg, #f8d7da 0%, #f5c6cb 100%);">
                                <div class="p-4">
                                    <div class="d-flex align-items-center mb-3">
                                        <div class="bg-danger rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 50px; height: 50px;">
                                            <i class="fas fa-exclamation-circle text-white fa-lg"></i>
                                        </div>
                                        <div>
                                            <h5 class="mb-1 text-danger fw-bold">Frustration</h5>
                                            <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-semibold">
                                                <?php echo e($frustrationCount); ?> students
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <span class="badge bg-danger text-white px-3 py-2 rounded-pill fw-semibold">
                                            <i class="fas fa-ambulance me-1"></i>Score: 1-4 - Needs Remediation
                                        </span>
                                    </div>
                                    <div class="action-list">
                                        <div class="d-flex align-items-center mb-2 p-2 rounded" style="background: rgba(220, 53, 69, 0.1);">
                                            <i class="fas fa-heart text-danger me-3"></i>
                                            <span class="text-dark fw-medium">Intensive remediation</span>
                                        </div>
                                        <div class="d-flex align-items-center mb-2 p-2 rounded" style="background: rgba(220, 53, 69, 0.1);">
                                            <i class="fas fa-user-graduate text-danger me-3"></i>
                                            <span class="text-dark fw-medium">One-on-one tutoring</span>
                                        </div>
                                        <div class="d-flex align-items-center p-2 rounded" style="background: rgba(220, 53, 69, 0.1);">
                                            <i class="fas fa-user-md text-danger me-3"></i>
                                            <span class="text-dark fw-medium">Specialist referral</span>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Assessments -->
    <div class="row">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-header bg-white border-0 pb-0">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0">
                            <i class="fas fa-history text-secondary me-2"></i>Recent Assessments
                        </h5>
                    </div>
                </div>
                <div class="card-body">
                    <?php if($recentAssessments->count() > 0): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-light">
                                    <tr>
                                        <th>Student</th>
                                        <th>Material</th>
                                        <th>Reading Level</th>
                                        <th>Comprehension Level</th>
                                        <th>Score</th>
                                        <th>Date</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php $__currentLoopData = $recentAssessments; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $assessment): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                                    <span class="text-primary fw-bold"><?php echo e(substr($assessment->student_name, 0, 1)); ?></span>
                                                </div>
                                                <span class="fw-medium"><?php echo e($assessment->student_name); ?></span>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-muted"><?php echo e($assessment->library->title ?? 'N/A'); ?></span>
                                        </td>
                                        <td>
                                            <span class="badge bg-info"><?php echo e(ucfirst($assessment->level)); ?></span>
                                        </td>
                                        <td>
                                            <?php if($assessment->assessment_level === 'Independent'): ?>
                                                <span class="badge bg-success">Independent</span>
                                            <?php elseif($assessment->assessment_level === 'Instructional'): ?>
                                                <span class="badge bg-warning">Instructional</span>
                                            <?php else: ?>
                                                <span class="badge bg-danger">Frustration</span>
                                            <?php endif; ?>
                                        </td>
                                        <td>
                                            <span class="fw-semibold"><?php echo e($assessment->score); ?>/<?php echo e($assessment->max_score); ?></span>
                                            <small class="text-muted">(<?php echo e(number_format($assessment->percentage, 1)); ?>%)</small>
                                        </td>
                                        <td>
                                            <small class="text-muted"><?php echo e($assessment->completed_at ? $assessment->completed_at->format('M d, Y') : 'N/A'); ?></small>
                                        </td>
                                    </tr>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </tbody>
                            </table>
                        </div>
                    <?php else: ?>
                        <div class="text-center py-4">
                            <i class="fas fa-clipboard-list fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">No Assessments Yet</h5>
                            <p class="text-muted">No assessments have been conducted in this region yet.</p>
                        </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Chart.js -->
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
document.addEventListener('DOMContentLoaded', function() {
    // Comprehension Results Chart
    const comprehensionCtx = document.getElementById('comprehensionChart').getContext('2d');
    new Chart(comprehensionCtx, {
        type: 'bar',
        data: {
            labels: ['Independent', 'Instructional', 'Frustration'],
            datasets: [{
                label: 'Number of Students',
                data: [<?php echo e($independentCount); ?>, <?php echo e($instructionalCount); ?>, <?php echo e($frustrationCount); ?>],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(220, 53, 69, 0.8)'
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' students';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: '#6c757d'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                x: {
                    ticks: {
                        color: '#6c757d'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Reading Level Chart
    const readingLevelCtx = document.getElementById('readingLevelChart').getContext('2d');
    new Chart(readingLevelCtx, {
        type: 'bar',
        data: {
            labels: ['Word', 'Phrase', 'Sentence', 'Paragraph'],
            datasets: [{
                label: 'Number of Students',
                data: [<?php echo e($wordLevelCount); ?>, <?php echo e($phraseLevelCount); ?>, <?php echo e($sentenceLevelCount); ?>, <?php echo e($paragraphLevelCount); ?>],
                backgroundColor: [
                    'rgba(220, 53, 69, 0.8)',
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(23, 162, 184, 0.8)',
                    'rgba(40, 167, 69, 0.8)'
                ],
                borderColor: [
                    'rgba(220, 53, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(23, 162, 184, 1)',
                    'rgba(40, 167, 69, 1)'
                ],
                borderWidth: 2,
                borderRadius: 8,
                borderSkipped: false,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return context.parsed.y + ' students';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1,
                        color: '#6c757d'
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                x: {
                    ticks: {
                        color: '#6c757d'
                    },
                    grid: {
                        display: false
                    }
                }
            }
        }
    });

    // Score Trends Chart
    const scoreTrendsCtx = document.getElementById('scoreTrendsChart').getContext('2d');
    new Chart(scoreTrendsCtx, {
        type: 'line',
        data: {
            labels: <?php echo json_encode($monthlyData['labels'], 15, 512) ?>,
            datasets: [{
                label: 'Average Score (%)',
                data: <?php echo json_encode($monthlyData['averages'], 15, 512) ?>,
                borderColor: 'rgba(40, 167, 69, 1)',
                backgroundColor: 'rgba(40, 167, 69, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointBackgroundColor: 'rgba(40, 167, 69, 1)',
                pointBorderColor: '#fff',
                pointBorderWidth: 2,
                pointRadius: 6,
                pointHoverRadius: 8,
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    display: false
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    displayColors: false,
                    callbacks: {
                        label: function(context) {
                            return 'Average Score: ' + context.parsed.y + '%';
                        }
                    }
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    max: 100,
                    ticks: {
                        color: '#6c757d',
                        callback: function(value) {
                            return value + '%';
                        }
                    },
                    grid: {
                        color: 'rgba(0, 0, 0, 0.1)'
                    }
                },
                x: {
                    ticks: {
                        color: '#6c757d'
                    },
                    grid: {
                        display: false
                    }
                }
            },
            elements: {
                point: {
                    hoverBackgroundColor: 'rgba(40, 167, 69, 1)'
                }
            }
        }
    });

    // Pre-Test Pie Chart
    const preTestPieCtx = document.getElementById('preTestPieChart').getContext('2d');
    new Chart(preTestPieCtx, {
        type: 'pie',
        data: {
            labels: ['Independent (Grade Ready)', 'Instructional (Needs Intervention)', 'Frustration (Needs Remediation)'],
            datasets: [{
                data: [<?php echo e($preTestIndependentCount); ?>, <?php echo e($preTestInstructionalCount); ?>, <?php echo e($preTestFrustrationCount); ?>],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(220, 53, 69, 0.8)'
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                            return context.label + ': ' + context.parsed + ' students (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });

    // Post-Test Pie Chart
    const postTestPieCtx = document.getElementById('postTestPieChart').getContext('2d');
    new Chart(postTestPieCtx, {
        type: 'pie',
        data: {
            labels: ['Independent (Grade Ready)', 'Instructional (Needs Intervention)', 'Frustration (Needs Remediation)'],
            datasets: [{
                data: [<?php echo e($postTestIndependentCount); ?>, <?php echo e($postTestInstructionalCount); ?>, <?php echo e($postTestFrustrationCount); ?>],
                backgroundColor: [
                    'rgba(40, 167, 69, 0.8)',
                    'rgba(255, 193, 7, 0.8)',
                    'rgba(220, 53, 69, 0.8)'
                ],
                borderColor: [
                    'rgba(40, 167, 69, 1)',
                    'rgba(255, 193, 7, 1)',
                    'rgba(220, 53, 69, 1)'
                ],
                borderWidth: 2
            }]
        },
        options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
                legend: {
                    position: 'bottom',
                    labels: {
                        padding: 20,
                        usePointStyle: true,
                        font: {
                            size: 12
                        }
                    }
                },
                tooltip: {
                    backgroundColor: 'rgba(0, 0, 0, 0.8)',
                    titleColor: 'white',
                    bodyColor: 'white',
                    borderColor: 'rgba(255, 255, 255, 0.1)',
                    borderWidth: 1,
                    cornerRadius: 8,
                    callbacks: {
                        label: function(context) {
                            const total = context.dataset.data.reduce((a, b) => a + b, 0);
                            const percentage = total > 0 ? ((context.parsed / total) * 100).toFixed(1) : 0;
                            return context.label + ': ' + context.parsed + ' students (' + percentage + '%)';
                        }
                    }
                }
            }
        }
    });
});

function loadDistricts(divisionId) {
    const districtSelect = document.getElementById('district_id');
    const schoolSelect = document.getElementById('school_id');
    
    // Reset dependent dropdowns
    districtSelect.innerHTML = '<option value="">All Districts</option>';
    schoolSelect.innerHTML = '<option value="">All Schools</option>';
    
    if (!divisionId) {
        return;
    }
    
    // Fetch districts for the selected division
    fetch(`/dashboard/location-data?division_id=${divisionId}`)
        .then(response => response.json())
        .then(data => {
            data.districts.forEach(district => {
                const option = document.createElement('option');
                option.value = district.id;
                option.textContent = district.name;
                districtSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error loading districts:', error));
}

function loadSchools(districtId) {
    const schoolSelect = document.getElementById('school_id');
    
    schoolSelect.innerHTML = '<option value="">All Schools</option>';
    
    if (!districtId) {
        return;
    }
    
    // Fetch schools for the selected district
    fetch(`/dashboard/location-data?district_id=${districtId}`)
        .then(response => response.json())
        .then(data => {
            data.schools.forEach(school => {
                const option = document.createElement('option');
                option.value = school.id;
                option.textContent = school.name;
                schoolSelect.appendChild(option);
            });
        })
        .catch(error => console.error('Error loading schools:', error));
}

</script>

<style>
.card {
    transition: transform 0.2s ease-in-out;
}

.card:hover {
    transform: translateY(-2px);
}

.table th {
    border-top: none;
    font-weight: 600;
    color: #495057;
}

.badge {
    font-size: 0.75rem;
    padding: 0.375rem 0.75rem;
}

.bg-opacity-10 {
    background-color: rgba(var(--bs-primary-rgb), 0.1) !important;
}

/* Prescriptive Analysis Card Alignment */
.prescriptive-analysis .card {
    height: 100%;
    display: flex;
    flex-direction: column;
}

.prescriptive-analysis .card-body {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.prescriptive-analysis .action-item {
    flex: 1;
    display: flex;
    flex-direction: column;
}

.prescriptive-analysis .action-item ul {
    flex: 1;
}

/* Ensure cards are aligned */
.prescriptive-analysis .col-lg-6 {
    display: flex;
    flex-direction: column;
}

.prescriptive-analysis .col-lg-6 .card {
    flex: 1;
}

/* Action item styling */
.action-item {
    transition: all 0.2s ease;
}

.action-item:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
}
</style>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/coordinators/clmd-dashboard.blade.php ENDPATH**/ ?>