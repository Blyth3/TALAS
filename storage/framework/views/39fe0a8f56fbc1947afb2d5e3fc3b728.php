

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-stopwatch text-primary me-2"></i>Reading Assessment: <?php echo e($library->title); ?>

        </h2>
        <div class="d-flex align-items-center">
            <div class="me-3">
                <span class="badge bg-warning fs-6" id="timeDisplay">
                    <i class="fas fa-clock me-1"></i>
                    <span id="timer"><?php echo e($library->time_limit_minutes); ?>:00</span>
                </span>
            </div>
            <a href="<?php echo e(route('teacher.material.show', $library)); ?>" class="btn btn-secondary btn-custom">
                <i class="fas fa-arrow-left me-2"></i>Back
            </a>
        </div>
    </div>

    <!-- Assessment Info -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Material</h6>
                            <p class="mb-0"><strong><?php echo e($library->title); ?></strong></p>
                            <small class="text-muted"><?php echo e(ucfirst($library->test_type)); ?> - <?php echo e(ucfirst($library->category)); ?></small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Class</h6>
                            <p class="mb-0"><strong><?php echo e($classRoom->name); ?></strong></p>
                            <small class="text-muted">Grade <?php echo e($classRoom->grade_level); ?> - <?php echo e($classRoom->section); ?></small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Student</h6>
                            <p class="mb-0"><strong><?php echo e($student->full_name); ?></strong></p>
                            <small class="text-muted">ID: <?php echo e($student->student_id); ?></small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Time Limit</h6>
                            <p class="mb-0"><strong><?php echo e($library->time_limit_minutes); ?> minutes</strong></p>
                            <small class="text-muted"><?php echo e($library->questions->count()); ?> questions</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="assessmentForm" method="POST" action="<?php echo e(route('teacher.assessment.submit', $library)); ?>">
        <?php echo csrf_field(); ?>
        <input type="hidden" name="class_room_id" value="<?php echo e($classRoom->id); ?>">
        <input type="hidden" name="student_id" value="<?php echo e($student->id); ?>">
        
        <div class="row">
            <div class="col-lg-8">
                <!-- Assessment Information -->
                <div class="table-container mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-info-circle me-2"></i>Assessment Information
                    </h5>
                    <div class="alert alert-info">
                        <i class="fas fa-user-graduate me-2"></i>
                        <strong>Student:</strong> <?php echo e($student->full_name); ?> (<?php echo e($student->student_id); ?>)<br>
                        <i class="fas fa-chalkboard-teacher me-2"></i>
                        <strong>Class:</strong> <?php echo e($classRoom->name); ?> - Grade <?php echo e($classRoom->grade_level); ?><br>
                        <i class="fas fa-book me-2"></i>
                        <strong>Material:</strong> <?php echo e($library->title); ?> (<?php echo e(ucfirst($library->test_type)); ?>)
                    </div>
                </div>

                <!-- Reading Passage -->
                <?php if($library->reading_passage): ?>
                <div class="table-container mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-book-reader me-2"></i>Reading Passage
                    </h5>
                    <div class="bg-light p-4 rounded" style="max-height: 400px; overflow-y: auto; font-size: 1.1em; line-height: 1.6;">
                        <p class="mb-0"><?php echo e($library->reading_passage); ?></p>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Questions -->
                <div class="table-container">
                    <h5 class="mb-3">
                        <i class="fas fa-question-circle me-2"></i>Assessment Questions
                    </h5>
                    <?php $__currentLoopData = $library->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="question-item mb-4 p-3 border rounded">
                        <h6 class="mb-3">
                            <span class="badge bg-primary me-2"><?php echo e($index + 1); ?></span>
                            <?php echo e($question->question); ?>

                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[<?php echo e($question->id); ?>]" 
                                           id="q<?php echo e($question->id); ?>_a" value="A">
                                    <label class="form-check-label" for="q<?php echo e($question->id); ?>_a">
                                        <strong>A.</strong> <?php echo e($question->option_a); ?>

                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[<?php echo e($question->id); ?>]" 
                                           id="q<?php echo e($question->id); ?>_b" value="B">
                                    <label class="form-check-label" for="q<?php echo e($question->id); ?>_b">
                                        <strong>B.</strong> <?php echo e($question->option_b); ?>

                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[<?php echo e($question->id); ?>]" 
                                           id="q<?php echo e($question->id); ?>_c" value="C">
                                    <label class="form-check-label" for="q<?php echo e($question->id); ?>_c">
                                        <strong>C.</strong> <?php echo e($question->option_c); ?>

                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[<?php echo e($question->id); ?>]" 
                                           id="q<?php echo e($question->id); ?>_d" value="D">
                                    <label class="form-check-label" for="q<?php echo e($question->id); ?>_d">
                                        <strong>D.</strong> <?php echo e($question->option_d); ?>

                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="table-container">
                    <h5 class="mb-3">
                        <i class="fas fa-info-circle text-info me-2"></i>Assessment Info
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong><i class="fas fa-book me-2 text-primary"></i>Material:</strong>
                            <span class="ms-2"><?php echo e($library->title); ?></span>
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
                            <strong><i class="fas fa-graduation-cap me-2 text-primary"></i>Grade Level:</strong>
                            <span class="ms-2">Grade <?php echo e($library->grade_level); ?></span>
                        </li>
                    </ul>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-lightbulb me-2"></i>
                        <strong>Instructions:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Read the passage carefully</li>
                            <li>Answer all questions</li>
                            <li>You have <?php echo e($library->time_limit_minutes); ?> minutes</li>
                            <li>Submit when finished or time expires</li>
                        </ul>
                    </div>
                    
                    <div class="d-grid">
                        <button type="submit" class="btn btn-success btn-lg" id="submitBtn">
                            <i class="fas fa-check me-2"></i>Submit Assessment
                        </button>
                    </div>
                </div>
            </div>
        </div>
        
        <input type="hidden" name="time_taken" id="timeTaken" value="0">
    </form>
</div>

<script>
let timeLimit = <?php echo e($library->time_limit_minutes); ?> * 60; // Convert to seconds
let timeLeft = timeLimit;
let startTime = Date.now();
let timerInterval;

function updateTimer() {
    const minutes = Math.floor(timeLeft / 60);
    const seconds = timeLeft % 60;
    const display = `${minutes}:${seconds.toString().padStart(2, '0')}`;
    
    document.getElementById('timer').textContent = display;
    
    if (timeLeft <= 0) {
        clearInterval(timerInterval);
        document.getElementById('timeDisplay').className = 'badge bg-danger fs-6';
        document.getElementById('timer').textContent = 'Time Up!';
        
        // Auto-submit when time expires
        document.getElementById('timeTaken').value = Math.floor((Date.now() - startTime) / 1000 / 60);
        document.getElementById('assessmentForm').submit();
    } else if (timeLeft <= 60) {
        // Warning when less than 1 minute left
        document.getElementById('timeDisplay').className = 'badge bg-warning fs-6';
    }
    
    timeLeft--;
}

// Start timer
timerInterval = setInterval(updateTimer, 1000);

// Update time taken when form is submitted
document.getElementById('assessmentForm').addEventListener('submit', function() {
    const timeTaken = Math.floor((Date.now() - startTime) / 1000 / 60);
    document.getElementById('timeTaken').value = timeTaken;
});

// Validate form submission
document.getElementById('assessmentForm').addEventListener('submit', function(e) {
    // Check if any questions are answered
    const questions = document.querySelectorAll('input[type="radio"]:checked');
    
    if (questions.length === 0) {
        if (!confirm('You have not answered any questions. Are you sure you want to submit?')) {
            e.preventDefault();
            return false;
        }
    } else if (questions.length < <?php echo e($library->questions->count()); ?>) {
        if (!confirm(`You have answered ${questions.length} out of <?php echo e($library->questions->count()); ?> questions. Are you sure you want to submit?`)) {
            e.preventDefault();
            return false;
        }
    }
    
    // Disable submit button to prevent double submission
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
});
</script>

<style>
.question-item {
    background-color: #f8f9fa;
    border-left: 4px solid #0d6efd !important;
}

.form-check-input:checked + .form-check-label {
    font-weight: bold;
    color: #0d6efd;
}

#timeDisplay {
    animation: pulse 2s infinite;
}

@keyframes pulse {
    0% { transform: scale(1); }
    50% { transform: scale(1.05); }
    100% { transform: scale(1); }
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/assessment.blade.php ENDPATH**/ ?>