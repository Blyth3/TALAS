@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book text-primary me-2"></i>{{ $library->title }}
        </h2>
        <div class="d-flex gap-2">
            <a href="{{ route('libraries.index') }}" class="btn btn-secondary btn-custom">
                <i class="fas fa-arrow-left me-2"></i>Back to Library
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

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
                                <i class="fas fa-book text-primary fa-4x"></i>
                            </div>
                            <div>
                                <h4 class="mb-1">{{ $library->title }}</h4>
                                <div class="mb-2">
                                    <span class="badge bg-secondary">Grade {{ $library->grade_level }}</span>
                                </div>
                                <small class="text-muted">
                                    <i class="fas fa-user me-1"></i>
                                    Uploaded by: {{ $library->uploader->name }}
                                </small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-end">
                            <div class="mb-2">
                                <span class="badge bg-primary fs-6">
                                    <i class="fas fa-question-circle me-1"></i>
                                    {{ $library->questions->count() }} Questions
                                </span>
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-calendar me-1"></i>
                                {{ $library->created_at->format('M d, Y') }}
                            </small>
                        </div>
                    </div>
                </div>

                @if($library->description)
                <div class="mb-3">
                    <h6><i class="fas fa-align-left me-2"></i>Description</h6>
                    <p class="text-muted">{{ $library->description }}</p>
                </div>
                @endif

                @if($library->reading_passage)
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6><i class="fas fa-book-reader me-2"></i>Reading Passage</h6>
                        <div class="d-flex align-items-center gap-2">
                            <small class="text-muted">
                                <i class="fas fa-info-circle me-1"></i>
                                Word count: {{ str_word_count($library->reading_passage) }}
                            </small>
                            <button type="button" class="btn btn-sm btn-outline-primary" onclick="openPassageModal()">
                                <i class="fas fa-search-plus me-1"></i>Zoom
                            </button>
                        </div>
                    </div>
                    
                    <!-- Read-only Display -->
                    <div class="bg-light p-3 rounded passage-container" style="max-height: 300px; overflow-y: auto; cursor: pointer;" onclick="openPassageModal()">
                        <p class="mb-0 passage-text">{{ $library->reading_passage }}</p>
                    </div>
                </div>
                @else
                <div class="mb-3">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6><i class="fas fa-book-reader me-2"></i>Reading Passage</h6>
                    </div>
                    <div class="text-center py-4 bg-light rounded">
                        <i class="fas fa-book fa-3x text-muted mb-3"></i>
                        <h6 class="text-muted">No Reading Passage Available</h6>
                        <p class="text-muted small">This material does not have a reading passage.</p>
                    </div>
                </div>
                @endif
            </div>

            <!-- Questions Section -->
            <div class="table-container">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="mb-0">
                        <i class="fas fa-question-circle me-2"></i>Assessment Questions
                    </h5>
                </div>

                @if($library->questions->count() > 0)
                    @foreach($library->questions as $index => $question)
                    <div class="question-item mb-3 p-3 border rounded">
                        <div class="d-flex justify-content-between align-items-start mb-2">
                            <h6 class="mb-0">
                                <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                                {{ $question->question }}
                            </h6>
                            <small class="text-muted">Order: {{ $question->question_order }}</small>
                        </div>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <strong>A.</strong> {{ $question->option_a }}
                                    @if($question->correct_answer === 'A')
                                        <i class="fas fa-check text-success ms-2"></i>
                                    @endif
                                </div>
                                <div class="mb-1">
                                    <strong>B.</strong> {{ $question->option_b }}
                                    @if($question->correct_answer === 'B')
                                        <i class="fas fa-check text-success ms-2"></i>
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-1">
                                    <strong>C.</strong> {{ $question->option_c }}
                                    @if($question->correct_answer === 'C')
                                        <i class="fas fa-check text-success ms-2"></i>
                                    @endif
                                </div>
                                <div class="mb-1">
                                    <strong>D.</strong> {{ $question->option_d }}
                                    @if($question->correct_answer === 'D')
                                        <i class="fas fa-check text-success ms-2"></i>
                                    @endif
                                </div>
                            </div>
                        </div>
                        @if($question->explanation)
                        <div class="mt-2">
                            <small class="text-muted">
                                <strong>Explanation:</strong> {{ $question->explanation }}
                            </small>
                        </div>
                        @endif
                    </div>
                    @endforeach
                @else
                    <div class="text-center py-4">
                        <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                        <h5 class="text-muted">No Questions Available</h5>
                        <p class="text-muted">This material does not have any assessment questions.</p>
                    </div>
                @endif
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="table-container">
                <h5 class="mb-3">
                    <i class="fas fa-chart-bar text-info me-2"></i>Material Statistics
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong><i class="fas fa-weight me-2 text-primary"></i>File Size:</strong>
                        <span class="ms-2">{{ number_format($library->file_size / 1024, 1) }} KB</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-question-circle me-2 text-primary"></i>Questions:</strong>
                        <span class="ms-2">{{ $library->questions->count() }} questions</span>
                    </li>
                </ul>
                
                @if($library->questions->count() > 0)
                <div class="alert alert-success">
                    <i class="fas fa-check-circle me-2"></i>
                    <strong>Ready for Assessment!</strong><br>
                    This material has {{ $library->questions->count() }} questions and is ready for student assessment.
                </div>
                @else
                <div class="alert alert-warning">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>Add Questions</strong><br>
                    This material needs questions to be ready for assessment.
                </div>
                @endif
            </div>
        </div>
    </div>
</div>

<!-- Reading Passage Zoom Modal -->
<div class="modal fade" id="passageModal" tabindex="-1" aria-labelledby="passageModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="passageModalLabel">
                    <i class="fas fa-book-reader me-2"></i>Reading Passage - {{ $library->title }}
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
                        Word count: {{ str_word_count($library->reading_passage) }}
                    </small>
                </div>
                <div class="passage-zoom-container" style="max-height: 70vh; overflow-y: auto; border: 1px solid #dee2e6; border-radius: 0.375rem; padding: 1.5rem; background-color: #f8f9fa;">
                    <div id="zoomedPassage" class="passage-content" style="font-size: 16px; line-height: 1.6; white-space: pre-wrap;">{{ $library->reading_passage }}</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<script>
let currentFontSize = 16;

function openPassageModal() {
    const modal = new bootstrap.Modal(document.getElementById('passageModal'));
    modal.show();
}

function increaseFontSize() {
    currentFontSize += 2;
    if (currentFontSize > 24) currentFontSize = 24;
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
    
    passageElement.style.fontSize = currentFontSize + 'px';
    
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

// Add hover effect to passage container
document.addEventListener('DOMContentLoaded', function() {
    const passageContainer = document.querySelector('.passage-container');
    if (passageContainer) {
        passageContainer.addEventListener('mouseenter', function() {
            this.style.backgroundColor = '#e9ecef';
            this.style.borderColor = '#0d6efd';
        });
        
        passageContainer.addEventListener('mouseleave', function() {
            this.style.backgroundColor = '#f8f9fa';
            this.style.borderColor = '#dee2e6';
        });
    }
});
</script>

<style>
.question-item {
    background-color: #f8f9fa;
    border-left: 4px solid #0d6efd !important;
}

.passage-container {
    transition: all 0.3s ease;
    border: 1px solid #dee2e6;
}

.passage-container:hover {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
}

.passage-content {
    font-family: 'Georgia', 'Times New Roman', serif;
    text-align: justify;
}

.passage-zoom-container {
    background: linear-gradient(135deg, #f8f9fa 0%, #e9ecef 100%);
}
</style>
@endsection
