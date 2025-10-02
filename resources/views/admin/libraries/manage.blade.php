@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">
                <i class="fas fa-book-reader text-primary me-2"></i>Manage Material
            </h2>
            <p class="text-muted mb-0">{{ $library->title }} - Grade {{ $library->grade_level }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('libraries.index') }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Library
            </a>
            <a href="{{ route('libraries.edit', $library) }}" class="btn btn-warning">
                <i class="fas fa-edit me-2"></i>Edit Material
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

    <div class="row">
        <!-- Left Column - Passage Management -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-book me-2"></i>Reading Passage
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('libraries.update', $library) }}">
                        @csrf
                        @method('PATCH')
                        
                        <div class="mb-3">
                            <label for="reading_passage" class="form-label">Passage Content</label>
                            <textarea class="form-control" id="reading_passage" name="reading_passage" rows="15" 
                                    placeholder="Enter the reading passage content here...">{{ old('reading_passage', $library->reading_passage) }}</textarea>
                            @error('reading_passage')
                                <div class="text-danger small">{{ $message }}</div>
                            @enderror
                        </div>


                        <div class="d-flex justify-content-between">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Save Passage
                            </button>
                            <div class="text-muted small">
                                <i class="fas fa-info-circle me-1"></i>
                                Word count: <span id="wordCount">0</span>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column - Questions Management -->
        <div class="col-lg-6">
            <div class="card h-100">
                <div class="card-header" style="background-color: #e8f5e8; border-bottom: 1px solid #d4edda;">
                    <div class="d-flex justify-content-between align-items-center">
                        <h5 class="mb-0 text-success">
                            <i class="fas fa-question-circle me-2"></i>Assessment Questions
                        </h5>
                        <span class="badge bg-success text-white">{{ $library->questions->count() }} Questions</span>
                    </div>
                </div>
                <div class="card-body">
                    @if($library->questions->count() > 0)
                        <div class="questions-list" style="max-height: 400px; overflow-y: auto;">
                            @foreach($library->questions as $index => $question)
                            <div class="question-item mb-3 p-3 border rounded bg-light">
                                <div class="d-flex justify-content-between align-items-start mb-2">
                                    <h6 class="mb-0">
                                        <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                                        {{ Str::limit($question->question, 100) }}
                                    </h6>
                                    <div class="btn-group btn-group-sm">
                                        <button class="btn btn-outline-primary btn-sm" onclick="editQuestion({{ $question->id }})">
                                            <i class="fas fa-edit"></i>
                                        </button>
                                        <form method="POST" action="{{ route('libraries.questions.destroy', $question) }}" class="d-inline" 
                                              onsubmit="return confirm('Delete this question?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </div>
                                <div class="row">
                                    <div class="col-6">
                                        <small class="text-muted">
                                            <strong>A.</strong> {{ Str::limit($question->option_a, 30) }}<br>
                                            <strong>B.</strong> {{ Str::limit($question->option_b, 30) }}
                                        </small>
                                    </div>
                                    <div class="col-6">
                                        <small class="text-muted">
                                            <strong>C.</strong> {{ Str::limit($question->option_c, 30) }}<br>
                                            <strong>D.</strong> {{ Str::limit($question->option_d, 30) }}
                                        </small>
                                    </div>
                                </div>
                                <div class="mt-2">
                                    <span class="badge bg-success">Correct: {{ $question->correct_answer }}</span>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-question-circle fa-3x text-muted mb-3"></i>
                            <h6 class="text-muted">No Questions Added Yet</h6>
                            <p class="text-muted small">Add questions to create a complete assessment.</p>
                        </div>
                    @endif

                    <!-- Add Question Button -->
                    <div class="mt-3">
                        <button type="button" class="btn w-100" style="background-color: #e8f5e8; border: 1px solid #d4edda; color: #155724;" data-bs-toggle="modal" data-bs-target="#addQuestionModal">
                            <i class="fas fa-plus me-2"></i>Add New Question
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>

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
                        <label for="question" class="form-label">Question</label>
                        <textarea class="form-control" id="question" name="questions[0][question]" rows="3" required></textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="option_a" class="form-label">Option A</label>
                                <input type="text" class="form-control" id="option_a" name="questions[0][option_a]" required>
                            </div>
                            <div class="mb-3">
                                <label for="option_b" class="form-label">Option B</label>
                                <input type="text" class="form-control" id="option_b" name="questions[0][option_b]" required>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="option_c" class="form-label">Option C</label>
                                <input type="text" class="form-control" id="option_c" name="questions[0][option_c]" required>
                            </div>
                            <div class="mb-3">
                                <label for="option_d" class="form-label">Option D</label>
                                <input type="text" class="form-control" id="option_d" name="questions[0][option_d]" required>
                            </div>
                        </div>
                    </div>
                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="correct_answer" class="form-label">Correct Answer</label>
                                <select class="form-select" id="correct_answer" name="questions[0][correct_answer]" required>
                                    <option value="">Select Answer</option>
                                    <option value="A">A</option>
                                    <option value="B">B</option>
                                    <option value="C">C</option>
                                    <option value="D">D</option>
                                </select>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="explanation" class="form-label">Explanation (Optional)</label>
                                <textarea class="form-control" id="explanation" name="questions[0][explanation]" rows="2"></textarea>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn" style="background-color: #e8f5e8; border: 1px solid #d4edda; color: #155724;">
                        <i class="fas fa-save me-2"></i>Add Question
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const passageTextarea = document.getElementById('reading_passage');
    const wordCountSpan = document.getElementById('wordCount');
    
    function updateWordCount() {
        const text = passageTextarea.value;
        const wordCount = text.trim().split(/\s+/).filter(word => word.length > 0).length;
        wordCountSpan.textContent = wordCount;
    }
    
    passageTextarea.addEventListener('input', updateWordCount);
    updateWordCount(); // Initial count
});

function editQuestion(questionId) {
    try {
        // Redirect to edit question page
        const editUrl = '{{ route("libraries.questions.edit", ":id") }}'.replace(':id', questionId);
        console.log('Redirecting to:', editUrl); // Debug log
        
        // Validate the URL before redirecting
        if (editUrl && editUrl.includes('/libraries/questions/') && editUrl.includes('/edit')) {
            window.location.href = editUrl;
        } else {
            console.error('Invalid edit URL generated:', editUrl);
            alert('Error: Unable to generate edit URL. Please try again.');
        }
    } catch (error) {
        console.error('Error in editQuestion function:', error);
        alert('Error: Unable to edit question. Please try again.');
    }
}

</script>
@endsection
