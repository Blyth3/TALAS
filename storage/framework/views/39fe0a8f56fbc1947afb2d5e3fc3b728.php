

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book-reader text-primary me-2"></i>Reading Comprehension Assessment: <?php echo e($library->title); ?>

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
            <div class="card border">
                <div class="card-header bg-light">
                    <h5 class="mb-0">Assessment Information</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Material</h6>
                            <p class="mb-0 fw-semibold text-dark"><?php echo e($library->title); ?></p>
                            <small class="text-muted"><?php echo e(ucfirst($library->test_type)); ?> - Reading Comprehension</small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Class</h6>
                            <p class="mb-0 fw-semibold text-dark"><?php echo e($classRoom ? $classRoom->name : 'Unknown Class'); ?></p>
                            <small class="text-muted">Grade <?php echo e($classRoom ? $classRoom->grade_level : 'N/A'); ?> - <?php echo e($classRoom ? $classRoom->section : 'N/A'); ?></small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Student</h6>
                            <p class="mb-0 fw-semibold text-dark"><?php echo e($student ? $student->full_name : 'Unknown Student'); ?></p>
                            <small class="text-muted">ID: <?php echo e($student ? $student->student_id : 'N/A'); ?></small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Questions</h6>
                            <p class="mb-0 fw-semibold text-dark"><?php echo e($library->questions->count()); ?> questions</p>
                            <small class="text-muted">answer at your own pace</small>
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
                <div class="card border mb-4">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Assessment Information
                        </h5>
                    </div>
                    <div class="card-body">
                        <div class="alert alert-light border">
                            <div class="row">
                                <div class="col-md-4">
                                    <i class="fas fa-user-graduate me-2 text-muted"></i>
                                    <strong>Student:</strong> <?php echo e($student ? $student->full_name : 'Unknown Student'); ?> (<?php echo e($student ? $student->student_id : 'N/A'); ?>)
                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-chalkboard-teacher me-2 text-muted"></i>
                                    <strong>Class:</strong> <?php echo e($classRoom ? $classRoom->name : 'Unknown Class'); ?> - Grade <?php echo e($classRoom ? $classRoom->grade_level : 'N/A'); ?>

                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-book me-2 text-muted"></i>
                                    <strong>Material:</strong> <?php echo e($library->title); ?> (<?php echo e(ucfirst($library->test_type)); ?> - Reading Comprehension)
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Reading Passage Button -->
                <?php if($library->reading_passage): ?>
                <div class="card border mb-4" id="readingPassageButton">
                    <div class="card-body text-center">
                        <h5 class="mb-3">
                            <i class="fas fa-book-reader me-2"></i>Reading Passage Available
                        </h5>
                        <p class="text-muted mb-4">Read the passage carefully before answering the questions. Focus on understanding the content.</p>
                        <a href="<?php echo e(route('teacher.assessment.reading-phase', $library)); ?>?class_room_id=<?php echo e($classRoom->id); ?>&student_id=<?php echo e($student->id); ?>" class="btn btn-primary btn-lg">
                            <i class="fas fa-book-open me-2"></i>Read Passage
                        </a>
                    </div>
                </div>
                <?php endif; ?>

                <!-- Questions -->
                <div class="card border" id="questionsSection" style="display: none;">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-question-circle me-2"></i>Reading Comprehension Questions
                        </h5>
                    </div>
                    <div class="card-body">
                        <?php $__currentLoopData = $library->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <div class="question-item mb-4 p-3 border rounded bg-light">
                            <h6 class="mb-3 text-dark">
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
            </div>
            
            <div class="col-lg-4">
                <div class="card border">
                    <div class="card-header bg-light">
                        <h5 class="mb-0">
                            <i class="fas fa-info-circle me-2"></i>Assessment Info
                        </h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-unstyled mb-4">
                            <li class="mb-3">
                                <strong><i class="fas fa-book me-2 text-muted"></i>Material:</strong>
                                <span class="ms-2 text-dark"><?php echo e($library->title); ?></span>
                            </li>
                            <li class="mb-3">
                                <strong><i class="fas fa-question-circle me-2 text-muted"></i>Questions:</strong>
                                <span class="ms-2 text-dark"><?php echo e($library->questions->count()); ?> questions</span>
                            </li>
                            <li class="mb-3">
                                <strong><i class="fas fa-graduation-cap me-2 text-muted"></i>Grade Level:</strong>
                                <span class="ms-2 text-dark">Grade <?php echo e($library->grade_level); ?></span>
                            </li>
                        </ul>
                        
                        <div class="alert alert-light border">
                            <i class="fas fa-lightbulb me-2 text-muted"></i>
                            <strong>Instructions:</strong>
                            <ul class="mb-0 mt-2">
                                <li>Click "Read Passage" to start the assessment</li>
                                <li>Read the passage carefully</li>
                                <li>Follow the reading level evaluation process</li>
                                <li>Complete the assessment based on your reading level</li>
                            </ul>
                        </div>
                        
                    </div>
                </div>
            </div>
        </div>
        
    </form>
</div>

<!-- Reading Passage Modal -->
<?php if($library->reading_passage): ?>
<div class="modal fade" id="readingModal" tabindex="-1" aria-labelledby="readingModalLabel" aria-hidden="true" data-bs-backdrop="static" data-bs-keyboard="false">
    <div class="modal-dialog modal-xl modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="readingModalLabel">
                    <i class="fas fa-book-reader me-2"></i>Reading Passage
                </h5>
                <div class="d-flex align-items-center">
                    <div class="reading-controls me-3">
                        <button type="button" class="btn btn-sm btn-light me-2" onclick="toggleFontSize()" title="Adjust font size">
                            <i class="fas fa-text-height"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-light" onclick="toggleHighContrast()" title="High contrast mode">
                            <i class="fas fa-adjust"></i>
                        </button>
                    </div>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
            </div>
            <div class="modal-body p-0">
                <div class="reading-passage-modal" id="readingPassageModal">
                    <div class="passage-content-modal" id="passageContent">
                        <?php echo nl2br(e($library->reading_passage)); ?>

                    </div>
                </div>
            </div>
            <div class="modal-footer bg-light">
                <div class="d-flex justify-content-between align-items-center w-100">
                    <div class="reading-progress">
                        <small class="text-muted">Reading Progress: <span id="readingProgress">0%</span></small>
                        <div class="progress mt-1" style="width: 200px; height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" id="progressBar" style="width: 0%"></div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-success btn-lg" id="proceedToQuestions">
                        <i class="fas fa-arrow-right me-2"></i>Proceed to Questions
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
<?php endif; ?>

<script>

// No timer functionality - assessment has no time limit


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

// Reading Enhancement Features
let currentFontSize = 1.1;
let isHighContrast = false;
let isReadingPhase = false;

function toggleFontSize() {
    const passage = document.getElementById('readingPassageModal');
    if (!passage) return;
    
    const sizes = [0.9, 1.0, 1.1, 1.2, 1.3, 1.4];
    const currentIndex = sizes.indexOf(currentFontSize);
    const nextIndex = (currentIndex + 1) % sizes.length;
    currentFontSize = sizes[nextIndex];
    passage.style.fontSize = currentFontSize + 'em';
    
    // Show feedback
    showNotification(`Font size: ${Math.round(currentFontSize * 100)}%`);
}

function toggleHighContrast() {
    const passage = document.getElementById('readingPassageModal');
    if (!passage) return;
    
    const content = document.getElementById('passageContent');
    if (!content) return;
    
    isHighContrast = !isHighContrast;
    
    if (isHighContrast) {
        passage.style.background = '#000000';
        content.style.color = '#ffffff';
        content.style.backgroundColor = '#000000';
    } else {
        passage.style.background = '#fafafa';
        content.style.color = '#2c3e50';
        content.style.backgroundColor = 'transparent';
    }
    
    showNotification(`High contrast: ${isHighContrast ? 'ON' : 'OFF'}`);
}

// Reading Progress Tracking
function updateReadingProgress() {
    const passage = document.getElementById('readingPassageModal');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('readingProgress');
    
    if (!passage || !progressBar || !progressText) return;
    
    const scrollTop = passage.scrollTop;
    const scrollHeight = passage.scrollHeight - passage.clientHeight;
    const progress = scrollHeight > 0 ? Math.round((scrollTop / scrollHeight) * 100) : 0;
    
    progressBar.style.width = progress + '%';
    progressText.textContent = progress + '%';
}

// Modal event handlers
document.addEventListener('DOMContentLoaded', function() {
    const readingModal = document.getElementById('readingModal');
    const proceedBtn = document.getElementById('proceedToQuestions');
    const passage = document.getElementById('readingPassageModal');
    
    if (readingModal) {
        readingModal.addEventListener('show.bs.modal', function() {
            isReadingPhase = true;
        });
        
        readingModal.addEventListener('hidden.bs.modal', function() {
            isReadingPhase = false;
        });
    }
    
    if (proceedBtn) {
        proceedBtn.addEventListener('click', function() {
            // Close modal and proceed to questions
            const modal = bootstrap.Modal.getInstance(readingModal);
            if (modal) {
                modal.hide();
            }
            
            // Hide reading passage button and show questions
            const readingButton = document.getElementById('readingPassageButton');
            const questionsSection = document.getElementById('questionsSection');
            
            if (readingButton) {
                readingButton.style.opacity = '0';
                readingButton.style.transform = 'translateY(-20px)';
                setTimeout(() => {
                    readingButton.style.display = 'none';
                }, 300);
            }
            
            if (questionsSection) {
                questionsSection.style.display = 'block';
                // Add show class for smooth animation
                setTimeout(() => {
                    questionsSection.classList.add('show');
                }, 10);
                // Smooth scroll to questions
                setTimeout(() => {
                    questionsSection.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }, 300);
            }
        });
    }
    
    if (passage) {
        passage.addEventListener('scroll', updateReadingProgress);
    }
});

function showNotification(message) {
    // Remove existing notification
    const existing = document.querySelector('.notification');
    if (existing) {
        existing.remove();
    }
    
    // Create new notification
    const notification = document.createElement('div');
    notification.className = 'notification';
    notification.textContent = message;
    document.body.appendChild(notification);
    
    // Auto-remove after 3 seconds
    setTimeout(() => {
        if (notification.parentNode) {
            notification.parentNode.removeChild(notification);
        }
    }, 3000);
}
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


.table-container {
    background: #fff;
    border: 1px solid #dee2e6;
    border-radius: 0.375rem;
    padding: 1.5rem;
}

.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid #dee2e6;
}

.card-header {
    border-bottom: 1px solid #dee2e6;
    background-color: #f8f9fa;
}

/* Enhanced Reading Passage Styles */
.reading-passage {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    background: #fafafa;
    padding: 2rem;
    font-size: 1.1em;
    line-height: 1.7;
    max-height: 400px;
    overflow-y: auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    position: relative;
}

/* Modal Reading Passage Styles */
.reading-passage-modal {
    height: 70vh;
    overflow-y: auto;
    padding: 2rem;
    background: #fafafa;
    font-size: 1.1em;
    line-height: 1.7;
    transition: all 0.3s ease;
    position: relative;
    border-radius: 0 0 8px 8px;
}

.reading-passage-modal:hover {
    box-shadow: inset 0 2px 4px rgba(0, 0, 0, 0.1);
}

.passage-content-modal {
    font-family: 'Georgia', 'Times New Roman', serif;
    color: #2c3e50;
    text-align: justify;
    word-spacing: 0.1em;
    letter-spacing: 0.02em;
    hyphens: auto;
    -webkit-hyphens: auto;
    -ms-hyphens: auto;
    max-width: 100%;
}

.reading-passage:hover {
    box-shadow: 0 6px 12px rgba(0, 0, 0, 0.15);
}

.reading-passage::-webkit-scrollbar {
    width: 10px;
}

.reading-passage::-webkit-scrollbar-track {
    background: #f1f3f4;
    border-radius: 6px;
}

.reading-passage::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #6c757d, #495057);
    border-radius: 6px;
    border: 2px solid #f1f3f4;
}

.reading-passage::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #5a6268, #343a40);
}

/* Modal scrollbar styles */
.reading-passage-modal::-webkit-scrollbar {
    width: 12px;
}

.reading-passage-modal::-webkit-scrollbar-track {
    background: #f1f3f4;
    border-radius: 6px;
}

.reading-passage-modal::-webkit-scrollbar-thumb {
    background: linear-gradient(180deg, #6c757d, #495057);
    border-radius: 6px;
    border: 2px solid #f1f3f4;
}

.reading-passage-modal::-webkit-scrollbar-thumb:hover {
    background: linear-gradient(180deg, #5a6268, #343a40);
}

/* Passage Content Typography */
.passage-content {
    font-family: 'Georgia', 'Times New Roman', serif;
    color: #2c3e50;
    text-align: justify;
    word-spacing: 0.1em;
    letter-spacing: 0.02em;
    hyphens: auto;
    -webkit-hyphens: auto;
    -ms-hyphens: auto;
}

/* Reading Controls */
.reading-controls {
    display: flex;
    gap: 0.5rem;
}

.reading-controls .btn {
    border-radius: 6px;
    transition: all 0.2s ease;
}

.reading-controls .btn:hover {
    transform: translateY(-1px);
    box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
}

/* Mobile Responsiveness */
@media (max-width: 768px) {
    .reading-passage {
        padding: 1.5rem;
        font-size: 1.05em;
        line-height: 1.6;
        max-height: 350px;
    }
    
    .passage-content {
        text-align: left;
        word-spacing: normal;
        letter-spacing: normal;
    }
    
    .reading-controls {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .reading-controls .btn {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
    }
}

@media (max-width: 576px) {
    .reading-passage {
        padding: 1rem;
        font-size: 1em;
        line-height: 1.5;
        max-height: 300px;
    }
    
    .reading-passage-modal {
        height: 60vh;
        padding: 1rem;
        font-size: 1em;
        line-height: 1.5;
    }
    
    .passage-content-modal {
        text-align: left;
        word-spacing: normal;
        letter-spacing: normal;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 1rem;
    }
    
    .modal-dialog {
        margin: 0.5rem;
    }
    
    .reading-controls {
        flex-direction: column;
        gap: 0.25rem;
    }
    
    .reading-controls .btn {
        font-size: 0.875rem;
        padding: 0.375rem 0.75rem;
    }
}

/* High Contrast Mode */
.reading-passage.high-contrast {
    background: #000000 !important;
    border-color: #ffffff !important;
    color: #ffffff !important;
}

.reading-passage.high-contrast .passage-content {
    color: #ffffff !important;
    background: #000000 !important;
}

/* Text Selection Enhancement */
::selection {
    background: #fff3cd;
    color: #856404;
}

::-moz-selection {
    background: #fff3cd;
    color: #856404;
}

/* Focus States for Accessibility */
.reading-passage:focus-within {
    outline: 2px solid #007bff;
    outline-offset: 2px;
}

/* Notification Styles */
.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: #28a745;
    color: white;
    padding: 12px 20px;
    border-radius: 6px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    z-index: 1050;
    animation: slideIn 0.3s ease;
}

@keyframes slideIn {
    from {
        transform: translateX(100%);
        opacity: 0;
    }
    to {
        transform: translateX(0);
        opacity: 1;
    }
}

/* Modal Enhancements */
.modal-backdrop {
    background-color: rgba(0, 0, 0, 0.6);
}

.modal-content {
    border: none;
    box-shadow: 0 10px 30px rgba(0, 0, 0, 0.3);
}

.modal-header {
    border-bottom: 2px solid #dee2e6;
}

.modal-footer {
    border-top: 2px solid #dee2e6;
}

/* Reading Progress Animation */
.progress-bar {
    transition: width 0.5s ease-in-out;
}

/* Reading Passage Modal Animation */
.reading-passage-modal {
    transition: all 0.3s ease;
}

/* Questions Section Animation */
#questionsSection {
    transition: all 0.5s ease-in-out;
    opacity: 0;
    transform: translateY(20px);
}

#questionsSection.show {
    opacity: 1;
    transform: translateY(0);
}

/* Reading Passage Button Animation */
#readingPassageButton {
    transition: all 0.3s ease-in-out;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/assessment.blade.php ENDPATH**/ ?>