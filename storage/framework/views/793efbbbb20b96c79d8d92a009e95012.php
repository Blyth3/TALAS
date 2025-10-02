

<?php $__env->startSection('title', 'Reading Phase - ' . $library->title); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book-reader text-primary me-2"></i>Reading Phase: <?php echo e($library->title); ?>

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
                            <h6 class="text-muted mb-1">Questions</h6>
                            <p class="mb-0"><strong><?php echo e($library->questions->count()); ?> questions</strong></p>
                            <small class="text-muted">to follow after reading</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <!-- Reading Instructions -->
            <div class="table-container mb-4">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle me-2"></i>Reading Instructions
                </h5>
                <div class="alert alert-info">
                    <h6><i class="fas fa-lightbulb me-2"></i>Important Instructions:</h6>
                    <ul class="mb-0">
                        <li><strong>Read the passage carefully</strong> - Focus on understanding the content</li>
                        <li><strong>Proceed when ready</strong> - You can move to questions anytime by clicking the button below</li>
                        <li><strong>Focus on comprehension</strong> - Try to understand the main ideas, details, and context</li>
                        <li><strong>No pressure</strong> - Read at your own pace</li>
                    </ul>
                </div>
            </div>

            <!-- Reading Passage -->
            <?php if($library->reading_passage): ?>
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-book-reader me-2"></i>Reading Passage
                    </h5>
                    <div class="reading-controls">
                        <button type="button" class="btn btn-sm btn-outline-primary me-2" onclick="openPassageModal()" title="Zoom passage">
                            <i class="fas fa-search-plus"></i> Zoom
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary me-2" onclick="toggleFontSize()" title="Adjust font size">
                            <i class="fas fa-text-height"></i>
                        </button>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="toggleHighContrast()" title="High contrast mode">
                            <i class="fas fa-adjust"></i>
                        </button>
                    </div>
                </div>
                
                <div class="reading-passage-container">
                    <div class="reading-passage" id="readingPassage" style="font-size: 1.1em; line-height: 1.7; max-height: 500px; overflow-y: auto; padding: 2rem; background: #fafafa; border: 1px solid #e9ecef; border-radius: 8px; box-shadow: 0 2px 4px rgba(0,0,0,0.1); cursor: pointer; position: relative;" onclick="openPassageModal()" title="Click to zoom">
                        <div class="passage-content" style="font-family: 'Georgia', 'Times New Roman', serif; color: #2c3e50; text-align: justify; word-spacing: 0.1em; letter-spacing: 0.02em;">
                            <?php echo nl2br(e($library->reading_passage)); ?>

                        </div>
                        <div class="zoom-indicator" style="position: absolute; top: 10px; right: 10px; background: rgba(0, 123, 255, 0.1); color: #007bff; padding: 4px 8px; border-radius: 4px; font-size: 0.8em; opacity: 0.7;">
                            <i class="fas fa-search-plus me-1"></i>Click to zoom
                        </div>
                    </div>
                    
                    <!-- Reading Progress Indicator -->
                    <div class="mt-3">
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">Reading Progress</small>
                            <small class="text-muted" id="readingProgress">0%</small>
                        </div>
                        <div class="progress" style="height: 4px;">
                            <div class="progress-bar bg-primary" role="progressbar" id="progressBar" style="width: 0%"></div>
                        </div>
                    </div>
                </div>
            </div>
            <?php else: ?>
            <div class="table-container">
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>No reading passage available</strong> - Please contact the administrator.
                </div>
            </div>
            <?php endif; ?>
        </div>
        
        <div class="col-lg-4">
            <div class="table-container">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle text-info me-2"></i>Reading Phase Info
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong><i class="fas fa-book me-2 text-primary"></i>Material:</strong>
                        <span class="ms-2"><?php echo e($library->title); ?></span>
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
                
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Remember:</strong>
                    <ul class="mb-0 mt-2">
                        <li>Read carefully and thoroughly</li>
                        <li>Focus on understanding the content</li>
                        <li>Proceed to questions when you're ready</li>
                        <li>You cannot go back to reading once questions start</li>
                    </ul>
                </div>
                
                <div class="d-grid">
                    <button type="button" class="btn btn-success btn-lg" id="proceedBtn">
                        <i class="fas fa-chart-line me-2"></i>Evaluate Reading Level
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Reading Passage Zoom Modal -->
<div class="modal fade" id="passageZoomModal" tabindex="-1" aria-labelledby="passageZoomModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passageZoomModalLabel">
                    <i class="fas fa-book-reader me-2"></i>Reading Passage - <?php echo e($library->title); ?>

                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <div class="d-flex align-items-center gap-3">
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="decreaseFontSize()">
                            <i class="fas fa-minus"></i> Smaller
                        </button>
                        <span class="badge bg-primary" id="fontSizeDisplay">Normal</span>
                        <button type="button" class="btn btn-sm btn-outline-secondary" onclick="increaseFontSize()">
                            <i class="fas fa-plus"></i> Larger
                        </button>
                    </div>
                    <small class="text-muted">
                        <i class="fas fa-info-circle me-1"></i>
                        Word count: <?php echo e(str_word_count($library->reading_passage)); ?>

                    </small>
                </div>
                <div class="passage-zoom-container" style="max-height: 70vh; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 1.5rem; background-color: #f8f9fa;">
                    <div id="zoomedPassage" class="passage-content" style="font-size: 18px; line-height: 1.6; white-space: pre-wrap; font-family: 'Georgia', 'Times New Roman', serif; color: #2c3e50; text-align: justify;"><?php echo e($library->reading_passage); ?></div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal" onclick="closePassageModal()">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
// Initialize variables
let currentFontSize = 18;

console.log('Script loaded, defining functions...');

// Define all functions
console.log('Defining openPassageModal...');
function openPassageModal() {
    console.log('Opening passage modal...');
    const modalElement = document.getElementById('passageZoomModal');
    if (modalElement) {
        try {
            // Try Bootstrap 5 modal
            if (typeof bootstrap !== 'undefined' && bootstrap.Modal) {
                const modal = new bootstrap.Modal(modalElement);
                modal.show();
                console.log('Bootstrap modal opened successfully');
            } else {
                // Fallback: show modal manually
                modalElement.classList.add('show');
                modalElement.style.display = 'block';
                modalElement.setAttribute('aria-hidden', 'false');
                document.body.classList.add('modal-open');
                console.log('Modal opened with fallback method');
            }
        } catch (error) {
            console.error('Error opening modal:', error);
            // Fallback: show modal manually
            modalElement.classList.add('show');
            modalElement.style.display = 'block';
            modalElement.setAttribute('aria-hidden', 'false');
            document.body.classList.add('modal-open');
        }
    } else {
        console.error('Modal element not found');
    }
}
console.log('openPassageModal defined');

function increaseFontSize() {
    currentFontSize += 2;
    if (currentFontSize > 28) currentFontSize = 28;
    updateFontSize();
}

function decreaseFontSize() {
    currentFontSize -= 2;
    if (currentFontSize < 12) currentFontSize = 12;
    updateFontSize();
}

function updateFontSize() {
    const passageElement = document.getElementById('zoomedPassage');
    const displayElement = document.getElementById('fontSizeDisplay');
    
    if (passageElement) {
        passageElement.style.fontSize = currentFontSize + 'px';
    }
    
    if (displayElement) {
        // Update display
        if (currentFontSize <= 14) {
            displayElement.textContent = 'Small';
            displayElement.className = 'badge bg-secondary';
        } else if (currentFontSize <= 18) {
            displayElement.textContent = 'Normal';
            displayElement.className = 'badge bg-primary';
        } else if (currentFontSize <= 22) {
            displayElement.textContent = 'Large';
            displayElement.className = 'badge bg-warning';
        } else {
            displayElement.textContent = 'Extra Large';
            displayElement.className = 'badge bg-danger';
        }
    }
}

function closePassageModal() {
    const modalElement = document.getElementById('passageZoomModal');
    if (modalElement) {
        modalElement.classList.remove('show');
        modalElement.style.display = 'none';
        modalElement.setAttribute('aria-hidden', 'true');
        document.body.classList.remove('modal-open');
    }
}

// Handle proceed button click
document.getElementById('proceedBtn').addEventListener('click', function() {
    // Redirect to reading level evaluation
    const url = new URL('<?php echo e(route("teacher.assessment.reading-level", ["library" => $library->id])); ?>');
    url.searchParams.append('class_room_id', '<?php echo e($classRoom->id); ?>');
    url.searchParams.append('student_id', '<?php echo e($student->id); ?>');
    
    window.location.href = url.toString();
});

// Reading Enhancement Features
let mainPassageFontSize = 1.1;
let isHighContrast = false;

function toggleFontSize() {
    const passage = document.getElementById('readingPassage');
    const sizes = [0.9, 1.0, 1.1, 1.2, 1.3, 1.4];
    const currentIndex = sizes.indexOf(mainPassageFontSize);
    const nextIndex = (currentIndex + 1) % sizes.length;
    mainPassageFontSize = sizes[nextIndex];
    passage.style.fontSize = mainPassageFontSize + 'em';
    
    // Show feedback
    showNotification(`Font size: ${Math.round(mainPassageFontSize * 100)}%`);
}
console.log('toggleFontSize defined');

function toggleHighContrast() {
    const passage = document.getElementById('readingPassage');
    const content = passage.querySelector('.passage-content');
    
    isHighContrast = !isHighContrast;
    
    if (isHighContrast) {
        passage.style.background = '#000000';
        passage.style.borderColor = '#ffffff';
        content.style.color = '#ffffff';
        content.style.backgroundColor = '#000000';
    } else {
        passage.style.background = '#fafafa';
        passage.style.borderColor = '#e9ecef';
        content.style.color = '#2c3e50';
        content.style.backgroundColor = 'transparent';
    }
    
    showNotification(`High contrast: ${isHighContrast ? 'ON' : 'OFF'}`);
}

// Reading Progress Tracking
function updateReadingProgress() {
    const passage = document.getElementById('readingPassage');
    const content = passage.querySelector('.passage-content');
    const progressBar = document.getElementById('progressBar');
    const progressText = document.getElementById('readingProgress');
    
    if (!passage || !content) return;
    
    const scrollTop = passage.scrollTop;
    const scrollHeight = passage.scrollHeight - passage.clientHeight;
    const progress = scrollHeight > 0 ? Math.round((scrollTop / scrollHeight) * 100) : 0;
    
    progressBar.style.width = progress + '%';
    progressText.textContent = progress + '%';
}

// Add scroll listener for progress tracking
document.addEventListener('DOMContentLoaded', function() {
    const passage = document.getElementById('readingPassage');
    if (passage) {
        passage.addEventListener('scroll', updateReadingProgress);
    }
});

// Text selection enhancement
document.addEventListener('DOMContentLoaded', function() {
    const content = document.querySelector('.passage-content');
    if (content) {
        content.addEventListener('mouseup', function() {
            const selection = window.getSelection();
            if (selection.toString().trim()) {
                // Add highlight effect to selected text
                const range = selection.getRangeAt(0);
                const span = document.createElement('span');
                span.style.backgroundColor = '#fff3cd';
                span.style.padding = '2px 4px';
                span.style.borderRadius = '3px';
                
                try {
                    range.surroundContents(span);
                } catch (e) {
                    // Handle cases where selection spans multiple elements
                    console.log('Selection spans multiple elements');
                }
            }
        });
    }
});

// Confirm all functions are defined
console.log('openPassageModal function defined:', typeof openPassageModal);
console.log('toggleFontSize function defined:', typeof toggleFontSize);
console.log('toggleHighContrast function defined:', typeof toggleHighContrast);
</script>

<style>
/* Enhanced Reading Passage Styles */
.reading-passage {
    border: 2px solid #e9ecef;
    border-radius: 12px;
    background: #fafafa;
    padding: 2rem;
    font-size: 1.1em;
    line-height: 1.7;
    max-height: 500px;
    overflow-y: auto;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
    transition: all 0.3s ease;
    position: relative;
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

/* Progress Bar Enhancement */
.progress {
    border-radius: 2px;
    overflow: hidden;
}

.progress-bar {
    transition: width 0.3s ease;
    background: linear-gradient(90deg, #007bff, #0056b3);
}


/* Mobile Responsiveness */
@media (max-width: 768px) {
    .reading-passage {
        padding: 1.5rem;
        font-size: 1.05em;
        line-height: 1.6;
        max-height: 400px;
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
        max-height: 350px;
    }
    
    .d-flex.justify-content-between {
        flex-direction: column;
        align-items: flex-start !important;
        gap: 1rem;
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

/* Hover effect for clickable passage */
.reading-passage:hover {
    background-color: #f0f8ff !important;
    border-color: #007bff !important;
    transform: translateY(-1px);
    box-shadow: 0 4px 8px rgba(0, 123, 255, 0.15) !important;
    transition: all 0.3s ease;
}

.reading-passage:hover .zoom-indicator {
    opacity: 1 !important;
    background: rgba(0, 123, 255, 0.2) !important;
    transition: all 0.3s ease;
}

/* Smooth Transitions */
.reading-passage-container {
    transition: all 0.3s ease;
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
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/reading-phase.blade.php ENDPATH**/ ?>