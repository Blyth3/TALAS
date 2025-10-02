@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">
                <i class="fas fa-question-circle text-success me-2"></i>Manage Questions
            </h2>
            <p class="text-muted mb-0">{{ $library->title }} - Grade {{ $library->grade_level }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('libraries.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Library
            </a>
            <a href="{{ route('libraries.manage', $library) }}" class="btn btn-primary">
                <i class="fas fa-book-reader me-2"></i>Manage Passage
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <!-- Questions List -->
    <div class="card">
        <div class="card-header bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">
                    <i class="fas fa-list me-2"></i>Assessment Questions
                </h5>
                <div class="d-flex gap-2">
                    <span class="badge bg-light text-dark">{{ $library->questions->count() }} Questions</span>
                    <button type="button" class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                        <i class="fas fa-plus me-1"></i>Add Question
                    </button>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($library->questions->count() > 0)
                <div class="questions-container">
                    @foreach($library->questions as $index => $question)
                    <div class="question-card mb-4 p-4 border rounded shadow-sm">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <div class="d-flex align-items-center">
                                <span class="badge bg-primary me-3 fs-6">{{ $index + 1 }}</span>
                                <h6 class="mb-0 fw-bold">{{ $question->question }}</h6>
                            </div>
                            <div class="btn-group btn-group-sm">
                                <button class="btn btn-outline-primary" onclick="editQuestion({{ $question->id }})" title="Edit Question">
                                    <i class="fas fa-edit"></i>
                                </button>
                                <button class="btn btn-outline-info" onclick="duplicateQuestion({{ $question->id }})" title="Duplicate Question">
                                    <i class="fas fa-copy"></i>
                                </button>
                                <form method="POST" action="{{ route('libraries.questions.destroy', $question) }}" class="d-inline" 
                                      onsubmit="return confirm('Are you sure you want to delete this question?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-outline-danger" title="Delete Question">
                                        <i class="fas fa-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </div>
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="option-group">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" disabled>
                                        <label class="form-check-label fw-bold text-primary">
                                            A. {{ $question->option_a }}
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" disabled>
                                        <label class="form-check-label fw-bold text-primary">
                                            B. {{ $question->option_b }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="option-group">
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" disabled>
                                        <label class="form-check-label fw-bold text-primary">
                                            C. {{ $question->option_c }}
                                        </label>
                                    </div>
                                    <div class="form-check mb-2">
                                        <input class="form-check-input" type="radio" disabled>
                                        <label class="form-check-label fw-bold text-primary">
                                            D. {{ $question->option_d }}
                                        </label>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="row mt-3">
                            <div class="col-md-6">
                                <div class="d-flex align-items-center">
                                    <span class="badge bg-success me-2">
                                        <i class="fas fa-check me-1"></i>Correct Answer: {{ $question->correct_answer }}
                                    </span>
                                    <span class="badge bg-secondary">Order: {{ $question->question_order }}</span>
                                </div>
                            </div>
                            <div class="col-md-6">
                                @if($question->explanation)
                                    <div class="explanation-box">
                                        <small class="text-muted">
                                            <i class="fas fa-lightbulb me-1"></i>
                                            <strong>Explanation:</strong> {{ $question->explanation }}
                                        </small>
                                    </div>
                                @endif
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-question-circle fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">No Questions Added Yet</h4>
                    <p class="text-muted">Start building your assessment by adding questions.</p>
                    <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                        <i class="fas fa-plus me-2"></i>Add Your First Question
                    </button>
                </div>
            @endif
        </div>
    </div>

    <!-- Bulk Actions -->
    @if($library->questions->count() > 0)
    <div class="card mt-4">
        <div class="card-header bg-light">
            <h6 class="mb-0">
                <i class="fas fa-tasks me-2"></i>Bulk Actions
            </h6>
        </div>
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-3">
                    <button class="btn btn-outline-primary w-100" onclick="reorderQuestions()">
                        <i class="fas fa-sort me-2"></i>Reorder Questions
                    </button>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-success w-100" onclick="exportQuestions()">
                        <i class="fas fa-download me-2"></i>Export Questions
                    </button>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-warning w-100" onclick="importQuestions()">
                        <i class="fas fa-upload me-2"></i>Import Questions
                    </button>
                </div>
                <div class="col-md-3">
                    <button class="btn btn-outline-info w-100" onclick="previewAssessment()">
                        <i class="fas fa-eye me-2"></i>Preview Assessment
                    </button>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>

<!-- Add Question Modal -->
<div class="modal fade" id="addQuestionModal" tabindex="-1" aria-labelledby="addQuestionModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title" id="addQuestionModalLabel">
                    <i class="fas fa-plus me-2"></i>Add New Question
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form method="POST" action="{{ route('libraries.questions.add', $library) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="question" class="form-label">Question <span class="text-danger">*</span></label>
                        <textarea class="form-control" id="question" name="questions[0][question]" rows="3" 
                                  placeholder="Enter your question here..." required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="option_a" class="form-label">Option A <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="option_a" name="questions[0][option_a]" 
                                       placeholder="Enter option A" required>
                            </div>
                            <div class="mb-3">
                                <label for="option_b" class="form-label">Option B <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="option_b" name="questions[0][option_b]" 
                                       placeholder="Enter option B" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="option_c" class="form-label">Option C <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="option_c" name="questions[0][option_c]" 
                                       placeholder="Enter option C" required>
                            </div>
                            <div class="mb-3">
                                <label for="option_d" class="form-label">Option D <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" id="option_d" name="questions[0][option_d]" 
                                       placeholder="Enter option D" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="correct_answer" class="form-label">Correct Answer <span class="text-danger">*</span></label>
                                <select class="form-select" id="correct_answer" name="questions[0][correct_answer]" required>
                                    <option value="">Select correct answer</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="question_order" class="form-label">Question Order</label>
                                <input type="number" class="form-control" id="question_order" name="questions[0][question_order]" 
                                       value="{{ $library->questions->count() + 1 }}" min="1">
                            </div>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label for="explanation" class="form-label">Explanation (Optional)</label>
                        <textarea class="form-control" id="explanation" name="questions[0][explanation]" rows="2" 
                                  placeholder="Provide an explanation for the correct answer..."></textarea>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-success">
                        <i class="fas fa-save me-2"></i>Add Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
function editQuestion(questionId) {
    // This would open an edit modal or redirect to edit page
    alert('Edit question functionality would be implemented here for question ID: ' + questionId);
}

function duplicateQuestion(questionId) {
    if (confirm('Create a copy of this question?')) {
        // This would implement duplication logic
        alert('Duplicate question functionality would be implemented here for question ID: ' + questionId);
    }
}

function reorderQuestions() {
    alert('Question reordering functionality would be implemented here');
}

function exportQuestions() {
    alert('Export questions functionality would be implemented here');
}

function importQuestions() {
    alert('Import questions functionality would be implemented here');
}

function previewAssessment() {
    window.open('{{ route("libraries.show", $library) }}', '_blank');
}
</script>
@endsection
