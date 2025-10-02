@extends('layouts.app')

@section('title', 'Question Phase - ' . $library->title)

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-question-circle text-primary me-2"></i>Question Phase: {{ $library->title }}
        </h2>
        <div class="d-flex align-items-center">
            <a href="{{ route('teacher.material.show', $library) }}" class="btn btn-secondary btn-custom">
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
                            <p class="mb-0"><strong>{{ $library->title }}</strong></p>
                            <small class="text-muted">{{ ucfirst($library->test_type) }}</small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Class</h6>
                            <p class="mb-0"><strong>{{ $classRoom ? $classRoom->name : 'Unknown Class' }}</strong></p>
                            <small class="text-muted">Grade {{ $classRoom->grade_level }} - {{ $classRoom->section }}</small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Student</h6>
                            <p class="mb-0"><strong>{{ $student->full_name }}</strong></p>
                            <small class="text-muted">ID: {{ $student->student_id }}</small>
                        </div>
                        <div class="col-md-3">
                            <h6 class="text-muted mb-1">Questions</h6>
                            <p class="mb-0"><strong>{{ $library->questions->count() }} questions</strong></p>
                            <small class="text-muted">Comprehension Assessment</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form id="assessmentForm" method="POST" action="{{ route('teacher.assessment.submit', $library) }}">
        @csrf
        <input type="hidden" name="class_room_id" value="{{ $classRoom->id }}">
        <input type="hidden" name="student_id" value="{{ $student->id }}">
        <input type="hidden" name="reading_level" value="{{ $readingLevel ?? 'paragraph' }}">
        
    <!-- Assessment Level Information -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="alert alert-info">
                <h6><i class="fas fa-info-circle me-2"></i>Comprehension Assessment Levels:</h6>
                <div class="row">
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-success me-2">Independent</span>
                            <span>8-10 score (Grade Ready)</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-warning me-2">Instructional</span>
                            <span>5-7 score (Needs Intervention)</span>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-danger me-2">Frustration</span>
                            <span>1-4 score (Needs Remediation)</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8">
                <!-- Question Instructions -->
                <div class="table-container mb-4">
                    <h5 class="mb-3">
                        <i class="fas fa-info-circle me-2"></i>Question Instructions
                    </h5>
                    <div class="alert alert-info">
                        <h6><i class="fas fa-lightbulb me-2"></i>Answer the questions based on the passage you just read:</h6>
                        <ul class="mb-0">
                            <li><strong>Answer all questions</strong> - Think through each answer carefully</li>
                            <li><strong>Choose the best answer</strong> - Select the most appropriate option for each question</li>
                            <li><strong>No pressure</strong> - Answer at your own pace</li>
                            <li><strong>Submit when done</strong> - Click submit when you've finished all questions</li>
                        </ul>
                    </div>
                </div>

                <!-- Questions -->
                <div class="table-container">
                    <h5 class="mb-3">
                        <i class="fas fa-question-circle me-2"></i>Assessment Questions
                    </h5>
                    @foreach($library->questions as $index => $question)
                    <div class="question-item mb-4 p-3 border rounded">
                        <h6 class="mb-3">
                            <span class="badge bg-primary me-2">{{ $index + 1 }}</span>
                            {{ $question->question }}
                        </h6>
                        <div class="row">
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[{{ $question->id }}]" 
                                           id="q{{ $question->id }}_a" value="A">
                                    <label class="form-check-label" for="q{{ $question->id }}_a">
                                        <strong>A.</strong> {{ $question->option_a }}
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[{{ $question->id }}]" 
                                           id="q{{ $question->id }}_b" value="B">
                                    <label class="form-check-label" for="q{{ $question->id }}_b">
                                        <strong>B.</strong> {{ $question->option_b }}
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[{{ $question->id }}]" 
                                           id="q{{ $question->id }}_c" value="C">
                                    <label class="form-check-label" for="q{{ $question->id }}_c">
                                        <strong>C.</strong> {{ $question->option_c }}
                                    </label>
                                </div>
                                <div class="form-check mb-2">
                                    <input class="form-check-input" type="radio" 
                                           name="answers[{{ $question->id }}]" 
                                           id="q{{ $question->id }}_d" value="D">
                                    <label class="form-check-label" for="q{{ $question->id }}_d">
                                        <strong>D.</strong> {{ $question->option_d }}
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="col-lg-4">
                <div class="table-container">
                    <h5 class="mb-3">
                        <i class="fas fa-info-circle text-info me-2"></i>Question Phase Info
                    </h5>
                    <ul class="list-unstyled">
                        <li class="mb-3">
                            <strong><i class="fas fa-book me-2 text-primary"></i>Material:</strong>
                            <span class="ms-2">{{ $library->title }}</span>
                        </li>
                        <li class="mb-3">
                            <strong><i class="fas fa-question-circle me-2 text-primary"></i>Questions:</strong>
                            <span class="ms-2">{{ $library->questions->count() }} questions</span>
                        </li>
                        <li class="mb-3">
                            <strong><i class="fas fa-graduation-cap me-2 text-primary"></i>Grade Level:</strong>
                            <span class="ms-2">Grade {{ $library->grade_level }}</span>
                        </li>
                    </ul>
                    
                    <div class="alert alert-warning">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Remember:</strong>
                        <ul class="mb-0 mt-2">
                            <li>Answer based on the passage you read</li>
                            <li>Choose the best answer for each question</li>
                            <li>Answer carefully and thoughtfully</li>
                            <li>You cannot go back to reading phase</li>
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
        
    </form>
</div>

<script>


// Validate form submission
document.getElementById('assessmentForm').addEventListener('submit', function(e) {
    // Check if any questions are answered
    const questions = document.querySelectorAll('input[type="radio"]:checked');
    
    if (questions.length === 0) {
        if (!confirm('You have not answered any questions. Are you sure you want to submit?')) {
            e.preventDefault();
            return false;
        }
    } else if (questions.length < {{ $library->questions->count() }}) {
        if (!confirm(`You have answered ${questions.length} out of {{ $library->questions->count() }} questions. Are you sure you want to submit?`)) {
            e.preventDefault();
            return false;
        }
    }
    
    // Disable submit button to prevent double submission
    const submitBtn = document.getElementById('submitBtn');
    submitBtn.disabled = true;
    submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin me-2"></i>Submitting...';
});

// Prevent page refresh/back during question phase
window.addEventListener('beforeunload', function(e) {
    e.preventDefault();
    e.returnValue = 'Are you sure you want to leave? Your answers will be lost.';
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

</style>
@endsection
