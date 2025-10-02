@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-upload text-primary me-2"></i>Upload New Material
        </h2>
        <a href="{{ route('libraries.index') }}" class="btn btn-secondary btn-custom">
            <i class="fas fa-arrow-left me-2"></i>Back to Library
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="table-container">
                <form method="POST" action="{{ route('libraries.store') }}" enctype="multipart/form-data">
                    @csrf
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="test_type" class="form-label">Test Type <span class="text-danger">*</span></label>
                                <select class="form-select @error('test_type') is-invalid @enderror" 
                                        id="test_type" name="test_type" required>
                                    <option value="">Select Test Type</option>
                                    <option value="pre-test" {{ old('test_type') == 'pre-test' ? 'selected' : '' }}>Pre-Test</option>
                                    <option value="post-test" {{ old('test_type') == 'post-test' ? 'selected' : '' }}>Post-Test</option>
                                </select>
                                @error('test_type')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="grade_level" class="form-label">Grade Level <span class="text-danger">*</span></label>
                                <select class="form-select @error('grade_level') is-invalid @enderror" 
                                        id="grade_level" name="grade_level" required>
                                    <option value="">Select Grade Level</option>
                                    <option value="11" {{ old('grade_level') == '11' ? 'selected' : '' }}>Grade 11</option>
                                    <option value="12" {{ old('grade_level') == '12' ? 'selected' : '' }}>Grade 12</option>
                                </select>
                                @error('grade_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>

                    <div class="mb-3">
                        <label for="description" class="form-label">Description</label>
                        <textarea class="form-control @error('description') is-invalid @enderror" 
                                  id="description" name="description" rows="3">{{ old('description') }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror" 
                               id="file" name="file" accept=".pdf,.doc,.docx,.txt" required>
                        <div class="form-text">Supported formats: PDF, DOC, DOCX, TXT (Max: 10MB)</div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="reading_passage" class="form-label">Reading Passage <span class="text-danger">*</span></label>
                        <textarea class="form-control @error('reading_passage') is-invalid @enderror" 
                                  id="reading_passage" name="reading_passage" rows="8" 
                                  placeholder="Enter the reading passage text here..." required>{{ old('reading_passage') }}</textarea>
                        <div class="form-text">This text will be displayed to students during the assessment.</div>
                        @error('reading_passage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <!-- Questions Section -->
                    <div class="mb-4">
                        <div class="card border-0 bg-light">
                            <div class="card-body">
                                <h6 class="card-title text-primary mb-3">
                                    <i class="fas fa-question-circle me-2"></i>Assessment Questions
                                </h6>
                                <p class="text-muted mb-3">Add multiple choice questions for this reading passage.</p>
                                
                                <div id="questions-container">
                                    <!-- Question 1 -->
                                    <div class="question-item mb-4 p-3 border rounded">
                                        <div class="d-flex justify-content-between align-items-center mb-3">
                                            <h6 class="mb-0">Question 1</h6>
                                            <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeQuestion(this)" style="display: none;">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Question Text <span class="text-danger">*</span></label>
                                            <textarea class="form-control" name="questions[0][question]" rows="2" 
                                                      placeholder="Enter the question text..." required>{{ old('questions.0.question') }}</textarea>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Option A <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="questions[0][option_a]" 
                                                           placeholder="Enter option A" required value="{{ old('questions.0.option_a') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Option B <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="questions[0][option_b]" 
                                                           placeholder="Enter option B" required value="{{ old('questions.0.option_b') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="row">
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Option C <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="questions[0][option_c]" 
                                                           placeholder="Enter option C" required value="{{ old('questions.0.option_c') }}">
                                                </div>
                                            </div>
                                            <div class="col-md-6">
                                                <div class="mb-3">
                                                    <label class="form-label">Option D <span class="text-danger">*</span></label>
                                                    <input type="text" class="form-control" name="questions[0][option_d]" 
                                                           placeholder="Enter option D" required value="{{ old('questions.0.option_d') }}">
                                                </div>
                                            </div>
                                        </div>
                                        
                                        <div class="mb-3">
                                            <label class="form-label">Correct Answer <span class="text-danger">*</span></label>
                                            <select class="form-select" name="questions[0][correct_answer]" required>
                                                <option value="">Select correct answer</option>
                                                <option value="A" {{ old('questions.0.correct_answer') == 'A' ? 'selected' : '' }}>A</option>
                                                <option value="B" {{ old('questions.0.correct_answer') == 'B' ? 'selected' : '' }}>B</option>
                                                <option value="C" {{ old('questions.0.correct_answer') == 'C' ? 'selected' : '' }}>C</option>
                                                <option value="D" {{ old('questions.0.correct_answer') == 'D' ? 'selected' : '' }}>D</option>
                                            </select>
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="d-flex justify-content-between">
                                    <button type="button" class="btn btn-outline-primary" onclick="addQuestion()">
                                        <i class="fas fa-plus me-2"></i>Add Question
                                    </button>
                                    <small class="text-muted">Minimum 1 question required</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('libraries.index') }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-upload me-2"></i>Upload Material
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="table-container">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle text-info me-2"></i>Upload Guidelines
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>File Size:</strong> Maximum 10MB
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Supported Formats:</strong> PDF, DOC, DOCX, TXT
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Reading Passage:</strong> Required text for reading comprehension assessment
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Questions:</strong> Add multiple choice questions during upload
                    </li>
                </ul>
                
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Tip:</strong> You can add multiple questions during upload to create a complete reading assessment in one step.
                </div>
            </div>
        </div>
    </div>
</div>

<script>
let questionCount = 1;

function addQuestion() {
    const container = document.getElementById('questions-container');
    const questionHtml = `
        <div class="question-item mb-4 p-3 border rounded">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h6 class="mb-0">Question ${questionCount + 1}</h6>
                <button type="button" class="btn btn-sm btn-outline-danger" onclick="removeQuestion(this)">
                    <i class="fas fa-trash"></i>
                </button>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Question Text <span class="text-danger">*</span></label>
                <textarea class="form-control" name="questions[${questionCount}][question]" rows="2" 
                          placeholder="Enter the question text..." required></textarea>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Option A <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="questions[${questionCount}][option_a]" 
                               placeholder="Enter option A" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Option B <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="questions[${questionCount}][option_b]" 
                               placeholder="Enter option B" required>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Option C <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="questions[${questionCount}][option_c]" 
                               placeholder="Enter option C" required>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="mb-3">
                        <label class="form-label">Option D <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="questions[${questionCount}][option_d]" 
                               placeholder="Enter option D" required>
                    </div>
                </div>
            </div>
            
            <div class="mb-3">
                <label class="form-label">Correct Answer <span class="text-danger">*</span></label>
                <select class="form-select" name="questions[${questionCount}][correct_answer]" required>
                    <option value="">Select correct answer</option>
                    <option value="A">A</option>
                    <option value="B">B</option>
                    <option value="C">C</option>
                    <option value="D">D</option>
                </select>
            </div>
        </div>
    `;
    
    container.insertAdjacentHTML('beforeend', questionHtml);
    questionCount++;
    
    // Show delete buttons for all questions when there's more than one
    updateDeleteButtons();
}

function removeQuestion(button) {
    const questionItem = button.closest('.question-item');
    questionItem.remove();
    
    // Renumber remaining questions
    renumberQuestions();
    updateDeleteButtons();
}

function renumberQuestions() {
    const questions = document.querySelectorAll('.question-item');
    questions.forEach((question, index) => {
        const questionNumber = question.querySelector('h6');
        questionNumber.textContent = `Question ${index + 1}`;
        
        // Update all input names to use new index
        const inputs = question.querySelectorAll('input, textarea, select');
        inputs.forEach(input => {
            const name = input.getAttribute('name');
            if (name) {
                const newName = name.replace(/questions\[\d+\]/, `questions[${index}]`);
                input.setAttribute('name', newName);
            }
        });
    });
    questionCount = questions.length;
}

function updateDeleteButtons() {
    const questions = document.querySelectorAll('.question-item');
    const deleteButtons = document.querySelectorAll('.question-item .btn-outline-danger');
    
    if (questions.length > 1) {
        deleteButtons.forEach(button => button.style.display = 'block');
    } else {
        deleteButtons.forEach(button => button.style.display = 'none');
    }
}

// Initialize delete button visibility
document.addEventListener('DOMContentLoaded', function() {
    updateDeleteButtons();
});
</script>
@endsection
