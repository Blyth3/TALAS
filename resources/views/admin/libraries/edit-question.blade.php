@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <!-- Header Section -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">
                <i class="fas fa-edit text-primary me-2"></i>Edit Question
            </h2>
            <p class="text-muted mb-0">{{ $library->title }} - Grade {{ $library->grade_level }}</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('libraries.manage', $library) }}" class="btn btn-outline-secondary">
                <i class="fas fa-arrow-left me-2"></i>Back to Manage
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

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header" style="background-color: #e8f5e8; border-bottom: 1px solid #d4edda;">
                    <h5 class="mb-0 text-success">
                        <i class="fas fa-question-circle me-2"></i>Edit Question
                    </h5>
                </div>
                <div class="card-body">
                    <form method="POST" action="{{ route('libraries.questions.update', $question) }}">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-4">
                            <label for="question" class="form-label">Question</label>
                            <textarea class="form-control @error('question') is-invalid @enderror" 
                                      id="question" name="question" rows="4" required>{{ old('question', $question->question) }}</textarea>
                            @error('question')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="option_a" class="form-label">Option A</label>
                                    <input type="text" class="form-control @error('option_a') is-invalid @enderror" 
                                           id="option_a" name="option_a" value="{{ old('option_a', $question->option_a) }}" required>
                                    @error('option_a')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="option_b" class="form-label">Option B</label>
                                    <input type="text" class="form-control @error('option_b') is-invalid @enderror" 
                                           id="option_b" name="option_b" value="{{ old('option_b', $question->option_b) }}" required>
                                    @error('option_b')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="option_c" class="form-label">Option C</label>
                                    <input type="text" class="form-control @error('option_c') is-invalid @enderror" 
                                           id="option_c" name="option_c" value="{{ old('option_c', $question->option_c) }}" required>
                                    @error('option_c')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                                <div class="mb-3">
                                    <label for="option_d" class="form-label">Option D</label>
                                    <input type="text" class="form-control @error('option_d') is-invalid @enderror" 
                                           id="option_d" name="option_d" value="{{ old('option_d', $question->option_d) }}" required>
                                    @error('option_d')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="correct_answer" class="form-label">Correct Answer</label>
                                    <select class="form-select @error('correct_answer') is-invalid @enderror" 
                                            id="correct_answer" name="correct_answer" required>
                                        <option value="">Select Answer</option>
                                        <option value="A" {{ old('correct_answer', $question->correct_answer) == 'A' ? 'selected' : '' }}>A</option>
                                        <option value="B" {{ old('correct_answer', $question->correct_answer) == 'B' ? 'selected' : '' }}>B</option>
                                        <option value="C" {{ old('correct_answer', $question->correct_answer) == 'C' ? 'selected' : '' }}>C</option>
                                        <option value="D" {{ old('correct_answer', $question->correct_answer) == 'D' ? 'selected' : '' }}>D</option>
                                    </select>
                                    @error('correct_answer')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="explanation" class="form-label">Explanation (Optional)</label>
                                    <textarea class="form-control @error('explanation') is-invalid @enderror" 
                                              id="explanation" name="explanation" rows="3">{{ old('explanation', $question->explanation) }}</textarea>
                                    @error('explanation')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="d-flex justify-content-end gap-2">
                            <a href="{{ route('libraries.manage', $library) }}" class="btn btn-secondary">
                                <i class="fas fa-times me-2"></i>Cancel
                            </a>
                            <button type="submit" class="btn" style="background-color: #e8f5e8; border: 1px solid #d4edda; color: #155724;">
                                <i class="fas fa-save me-2"></i>Update Question
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.card {
    box-shadow: 0 0.125rem 0.25rem rgba(0, 0, 0, 0.075);
    border: 1px solid #dee2e6;
}

.card-header {
    border-bottom: 1px solid #dee2e6;
}

.form-control:focus, .form-select:focus {
    border-color: #d4edda;
    box-shadow: 0 0 0 0.2rem rgba(212, 237, 218, 0.25);
}
</style>
@endsection
