

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book text-primary me-2"></i><?php echo e($library->title); ?>

        </h2>
        <div class="d-flex gap-2">
            <a href="<?php echo e(route('libraries.download', $library)); ?>" class="btn btn-success btn-custom">
                <i class="fas fa-download me-2"></i>Download
            </a>
            <a href="<?php echo e(route('libraries.edit', $library)); ?>" class="btn btn-warning btn-custom">
                <i class="fas fa-edit me-2"></i>Edit
            </a>
            <a href="<?php echo e(route('libraries.index')); ?>" class="btn btn-secondary btn-custom">
                <i class="fas fa-arrow-left me-2"></i>Back to Library
            </a>
        </div>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row">
        <div class="col-lg-8">
            <!-- Material Details -->
            <div class="table-container mb-4">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle me-2"></i>Material Information
                </h5>
                <div class="row">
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
                                <?php if($library->is_active): ?>
                                    <span class="badge bg-success fs-6">
                                        <i class="fas fa-check me-1"></i>Active
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger fs-6">
                                        <i class="fas fa-times me-1"></i>Inactive
                                    </span>
                                <?php endif; ?>
                            </div>
                            <div class="mb-2">
                                <span class="badge bg-warning fs-6">
                                    <i class="fas fa-clock me-1"></i>
                                    <?php echo e($library->time_limit_minutes); ?> minutes
                                </span>
                            </div>
                            <div class="mb-2">
                                <span class="badge bg-primary fs-6">
                                    <i class="fas fa-question-circle me-1"></i>
                                    <?php echo e($library->questions->count()); ?> Questions
                                </span>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                <?php echo e($library->created_at->format('M d, Y')); ?>

                            </small>
                        </div>
                    </div>
                </div>

                <?php if($library->description): ?>
                <div class="mb-3">
                    <h6><i class="fas fa-align-left me-2"></i>Description</h6>
                    <p class="text-muted"><?php echo e($library->description); ?></p>
                </div>
                <?php endif; ?>

                <?php if($library->reading_passage): ?>
                <div class="mb-3">
                    <h6><i class="fas fa-book-reader me-2"></i>Reading Passage</h6>
                    <div class="bg-light p-3 rounded" style="max-height: 300px; overflow-y: auto;">
                        <p class="mb-0"><?php echo e($library->reading_passage); ?></p>
                    </div>
                </div>
                <?php endif; ?>
            </div>

            <!-- Questions Section -->
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-question-circle me-2"></i>Assessment Questions
                    </h5>
                    <button type="button" class="btn btn-primary btn-sm" data-bs-toggle="modal" data-bs-target="#addQuestionsModal">
                        <i class="fas fa-plus me-2"></i>Add Questions
                    </button>
                </div>

                <?php if($library->questions->count() > 0): ?>
                    <?php $__currentLoopData = $library->questions; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $index => $question): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    <div class="question-item mb-3 p-3 border rounded">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="mb-0">
                                <span class="badge bg-primary me-2"><?php echo e($index + 1); ?></span>
                                <?php echo e($question->question); ?>

                            </h6>
                            <small class="text-muted">Order: <?php echo e($question->question_order); ?></small>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <strong>A.</strong> <?php echo e($question->option_a); ?>

                                    <?php if($question->correct_answer === 'A'): ?>
                                        <i class="fas fa-check text-success ms-2"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-1">
                                    <strong>B.</strong> <?php echo e($question->option_b); ?>

                                    <?php if($question->correct_answer === 'B'): ?>
                                        <i class="fas fa-check text-success ms-2"></i>
                                    <?php endif; ?>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <strong>C.</strong> <?php echo e($question->option_c); ?>

                                    <?php if($question->correct_answer === 'C'): ?>
                                        <i class="fas fa-check text-success ms-2"></i>
                                    <?php endif; ?>
                                </div>
                                <div class="mb-1">
                                    <strong>D.</strong> <?php echo e($question->option_d); ?>

                                    <?php if($question->correct_answer === 'D'): ?>
                                        <i class="fas fa-check text-success ms-2"></i>
                                    <?php endif; ?>
                                </div>
                            </div>
                        </div>
                        <?php if($question->explanation): ?>
                        <div class="mt-2">
                            <small class="text-muted">
                                <strong>Explanation:</strong> <?php echo e($question->explanation); ?>

                            </small>
                        </div>
                        <?php endif; ?>
                    </div>
                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                <?php else: ?>
                    <div class="text-center py-4">
                        <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Questions Added</h5>
                        <p class="text-muted">Add questions to make this material ready for student assessment.</p>
                        <button type="button" class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addQuestionsModal">
                            <i class="fas fa-plus me-2"></i>Add Questions
                        </button>
                    </div>
                <?php endif; ?>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="table-container">
                <h5 class="mb-3">
                    <i class="fas fa-chart-bar text-info me-2"></i>Material Statistics
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong><i class="fas fa-file me-2 text-primary"></i>File Type:</strong>
                        <span class="ms-2"><?php echo e($library->file_type); ?></span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-weight me-2 text-primary"></i>File Size:</strong>
                        <span class="ms-2"><?php echo e(number_format($library->file_size / 1024, 1)); ?> KB</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-question-circle me-2 text-primary"></i>Questions:</strong>
                        <span class="ms-2"><?php echo e($library->questions->count()); ?> questions</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-clock me-2 text-primary"></i>Time Limit:</strong>
                        <span class="ms-2"><?php echo e($library->time_limit_minutes); ?> minutes</span>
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
                    <strong>Add Questions</strong><br>
                    This material needs questions to be ready for assessment.
                </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<!-- Add Questions Modal -->
<div class="modal fade" id="addQuestionsModal" tabindex="-1" aria-labelledby="addQuestionsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addQuestionsModalLabel">
                    <i class="fas fa-plus me-2"></i>Add Questions
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="<?php echo e(route('libraries.questions.add', $library)); ?>">
                <?php echo csrf_field(); ?>
                <div class="modal-body">
                    <div id="questionsContainer">
                        <div class="question-form mb-4 p-3 border rounded">
                            <h6>Question 1</h6>
                            <div class="mb-3">
                                <label class="form-label">Question</label>
                                <textarea class="form-control" name="questions[0][question]" rows="2" required></textarea>
                            </div>
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Option A</label>
                                        <input type="text" class="form-control" name="questions[0][option_a]" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Option B</label>
                                        <input type="text" class="form-control" name="questions[0][option_b]" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label">Option C</label>
                                        <input type="text" class="form-control" name="questions[0][option_c]" required>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label">Option D</label>
                                        <input type="text" class="form-control" name="questions[0][option_d]" required>
                                    </div>
                                </div>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Correct Answer</label>
                                <select class="form-select" name="questions[0][correct_answer]" required>
                                    <option value="">Select Correct Answer</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Explanation (Optional)</label>
                                <textarea class="form-control" name="questions[0][explanation]" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                    <button type="button" class="btn btn-outline-primary" id="addQuestionBtn">
                        <i class="fas fa-plus me-2"></i>Add Another Question
                    </button>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save me-2"></i>Save Questions
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
let questionCount = 1;

document.getElementById('addQuestionBtn').addEventListener('click', function() {
    const container = document.getElementById('questionsContainer');
    const questionForm = document.createElement('div');
    questionForm.className = 'question-form mb-4 p-3 border rounded';
    questionForm.innerHTML = `
        <h6>Question ${questionCount + 1}</h6>
        <div class="mb-3">
            <label class="form-label">Question</label>
            <textarea class="form-control" name="questions[${questionCount}][question]" rows="2" required></textarea>
        </div>
        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Option A</label>
                    <input type="text" class="form-control" name="questions[${questionCount}][option_a]" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Option B</label>
                    <input type="text" class="form-control" name="questions[${questionCount}][option_b]" required>
                </div>
            </div>
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Option C</label>
                    <input type="text" class="form-control" name="questions[${questionCount}][option_c]" required>
                </div>
                <div class="mb-3">
                    <label class="form-label">Option D</label>
                    <input type="text" class="form-control" name="questions[${questionCount}][option_d]" required>
                </div>
            </div>
        </div>
        <div class="mb-3">
            <label class="form-label">Correct Answer</label>
            <select class="form-select" name="questions[${questionCount}][correct_answer]" required>
                <option value="">Select Correct Answer</option>
                <option value="A">A</option>
                <option value="B">B</option>
                <option value="C">C</option>
                <option value="D">D</option>
            </select>
        </div>
        <div class="mb-3">
            <label class="form-label">Explanation (Optional)</label>
            <textarea class="form-control" name="questions[${questionCount}][explanation]" rows="2"></textarea>
        </div>
    `;
    container.appendChild(questionForm);
    questionCount++;
});
</script>

<style>
.question-item {
    background-color: #f8f9fa;
    border-left: 4px solid #0d6efd !important;
}

.question-form {
    background-color: #f8f9fa;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/admin/libraries/show.blade.php ENDPATH**/ ?>