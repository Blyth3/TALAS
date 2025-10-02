

<?php $__env->startSection('title', 'Reading Level Evaluation - ' . $library->title); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chart-line text-primary me-2"></i>Reading Level Evaluation: <?php echo e($library->title); ?>

        </h2>
        <div class="d-flex align-items-center">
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
                            <small class="text-muted"><?php echo e(ucfirst($library->test_type)); ?></small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Class</h6>
                            <p class="mb-0"><strong><?php echo e($classRoom ? $classRoom->name : 'Unknown Class'); ?></strong></p>
                            <small class="text-muted">Grade <?php echo e($classRoom->grade_level); ?> - <?php echo e($classRoom->section); ?></small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Student</h6>
                            <p class="mb-0"><strong><?php echo e($student->full_name); ?></strong></p>
                            <small class="text-muted">ID: <?php echo e($student->student_id); ?></small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Evaluation</h6>
                            <p class="mb-0"><strong>Reading Level Assessment</strong></p>
                            <small class="text-muted">Evaluate student's reading ability</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Reading Level Evaluation Instructions -->
            <div class="table-container mb-4">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle me-2"></i>Reading Level Evaluation Instructions
                </h5>
                <div class="alert alert-info">
                    <h6><i class="fas fa-lightbulb me-2"></i>Evaluation Guidelines:</h6>
                    <ul class="mb-0">
                        <li><strong>Observe the student's reading</strong> - Watch how they read the passage</li>
                        <li><strong>Assess their fluency</strong> - Note their reading speed, accuracy, and expression</li>
                        <li><strong>Evaluate comprehension</strong> - Check if they understand what they read</li>
                        <li><strong>Select the appropriate level</strong> - Choose the highest level they can read independently</li>
                    </ul>
                </div>
            </div>

            <!-- Reading Level Options -->
            <div class="table-container">
                <h5 class="mb-3">
                    <i class="fas fa-chart-bar me-2"></i>Select Student's Reading Level
                </h5>
                
                <form id="readingLevelForm" method="POST" action="<?php echo e(route('teacher.assessment.reading-level', $library)); ?>">
                    <?php echo csrf_field(); ?>
                    <input type="hidden" name="class_room_id" value="<?php echo e($classRoom->id); ?>">
                    <input type="hidden" name="student_id" value="<?php echo e($student->id); ?>">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3 reading-level-card" data-level="word">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-font fa-3x text-warning"></i>
                                    </div>
                                    <h5 class="card-title">Word Level</h5>
                                    <p class="card-text">Student can read individual words but struggles with phrases and sentences.</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="reading_level" id="word_level" value="word" required>
                                        <label class="form-check-label" for="word_level">
                                            <strong>Word Level</strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3 reading-level-card" data-level="phrase">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-quote-left fa-3x text-info"></i>
                                    </div>
                                    <h5 class="card-title">Phrase Level</h5>
                                    <p class="card-text">Student can read short phrases but struggles with complete sentences.</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="reading_level" id="phrase_level" value="phrase" required>
                                        <label class="form-check-label" for="phrase_level">
                                            <strong>Phrase Level</strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <div class="row">
                        <div class="col-md-6">
                            <div class="card mb-3 reading-level-card" data-level="sentence">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-align-left fa-3x text-primary"></i>
                                    </div>
                                    <h5 class="card-title">Sentence Level</h5>
                                    <p class="card-text">Student can read complete sentences but struggles with paragraph comprehension.</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="reading_level" id="sentence_level" value="sentence" required>
                                        <label class="form-check-label" for="sentence_level">
                                            <strong>Sentence Level</strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-md-6">
                            <div class="card mb-3 reading-level-card" data-level="paragraph">
                                <div class="card-body text-center">
                                    <div class="mb-3">
                                        <i class="fas fa-paragraph fa-3x text-success"></i>
                                    </div>
                                    <h5 class="card-title">Paragraph Level</h5>
                                    <p class="card-text">Student can read and comprehend complete paragraphs independently.</p>
                                    <div class="form-check">
                                        <input class="form-check-input" type="radio" name="reading_level" id="paragraph_level" value="paragraph" required>
                                        <label class="form-check-label" for="paragraph_level">
                                            <strong>Paragraph Level</strong>
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    <!-- Additional Notes -->
                    <div class="mb-3">
                        <label for="evaluation_notes" class="form-label">Evaluation Notes (Optional)</label>
                        <textarea class="form-control" id="evaluation_notes" name="evaluation_notes" rows="3" 
                                  placeholder="Add any observations about the student's reading performance..."></textarea>
                    </div>
                    
                    <div class="d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary btn-lg" id="submitEvaluation">
                            <i class="fas fa-check me-2"></i>Submit Evaluation
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="table-container">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle text-info me-2"></i>Reading Level Guidelines
                </h5>
                
                <div class="alert alert-warning">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Important:</h6>
                    <ul class="mb-0">
                        <li><strong>Word/Phrase/Sentence Level:</strong> Student will be marked as <span class="badge bg-danger">Frustration</span></li>
                        <li><strong>Paragraph Level:</strong> Student can proceed to comprehension questions</li>
                        <li>Choose the <strong>highest level</strong> the student can read independently</li>
                    </ul>
                </div>
                
                <div class="alert alert-info">
                    <h6><i class="fas fa-chart-line me-2"></i>Comprehension Assessment Levels:</h6>
                    <ul class="mb-0">
                        <li><span class="badge bg-success">Independent:</span> 8-10 score (Grade Ready)</li>
                        <li><span class="badge bg-warning">Instructional:</span> 5-7 (Needs Intervention)</li>
                        <li><span class="badge bg-danger">Frustration:</span> 1-4 (Needs Remediation)</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Handle reading level card selection
document.querySelectorAll('.reading-level-card').forEach(card => {
    card.addEventListener('click', function() {
        // Remove active class from all cards
        document.querySelectorAll('.reading-level-card').forEach(c => c.classList.remove('active'));
        
        // Add active class to clicked card
        this.classList.add('active');
        
        // Check the radio button
        const radio = this.querySelector('input[type="radio"]');
        radio.checked = true;
    });
});

// Handle form submission
document.getElementById('readingLevelForm').addEventListener('submit', function(e) {
    const selectedLevel = document.querySelector('input[name="reading_level"]:checked');
    
    if (!selectedLevel) {
        e.preventDefault();
        alert('Please select a reading level before submitting.');
        return;
    }
    
    // Show loading state
    const submitBtn = document.getElementById('submitEvaluation');
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Processing...';
    submitBtn.disabled = true;
});
</script>

<style>
.reading-level-card {
    cursor: pointer;
    transition: all 0.3s ease;
    border: 2px solid #e9ecef;
}

.reading-level-card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
    border-color: #007bff;
}

.reading-level-card.active {
    border-color: #007bff;
    background-color: #f8f9fa;
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.2);
}

.reading-level-card .form-check {
    margin-top: 1rem;
}

.reading-level-card .form-check-input {
    margin-top: 0.25rem;
}

.reading-level-card .form-check-label {
    font-weight: 600;
    cursor: pointer;
}

/* Card specific colors */
.reading-level-card[data-level="word"]:hover {
    border-color: #ffc107;
}

.reading-level-card[data-level="word"].active {
    border-color: #ffc107;
    background-color: #fff8e1;
}

.reading-level-card[data-level="phrase"]:hover {
    border-color: #17a2b8;
}

.reading-level-card[data-level="phrase"].active {
    border-color: #17a2b8;
    background-color: #e1f7fa;
}

.reading-level-card[data-level="sentence"]:hover {
    border-color: #007bff;
}

.reading-level-card[data-level="sentence"].active {
    border-color: #007bff;
    background-color: #e3f2fd;
}

.reading-level-card[data-level="paragraph"]:hover {
    border-color: #28a745;
}

.reading-level-card[data-level="paragraph"].active {
    border-color: #28a745;
    background-color: #e8f5e8;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/reading-level-evaluation.blade.php ENDPATH**/ ?>