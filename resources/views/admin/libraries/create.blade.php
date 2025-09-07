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
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title') }}" required>
                                @error('title')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="category" class="form-label">Category <span class="text-danger">*</span></label>
                                <select class="form-select @error('category') is-invalid @enderror" 
                                        id="category" name="category" required>
                                    <option value="">Select Category</option>
                                    <option value="reading" {{ old('category') == 'reading' ? 'selected' : '' }}>Reading</option>
                                    <option value="comprehension" {{ old('category') == 'comprehension' ? 'selected' : '' }}>Comprehension</option>
                                    <option value="fluency" {{ old('category') == 'fluency' ? 'selected' : '' }}>Fluency</option>
                                    <option value="vocabulary" {{ old('category') == 'vocabulary' ? 'selected' : '' }}>Vocabulary</option>
                                </select>
                                @error('category')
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
                                    <option value="K" {{ old('grade_level') == 'K' ? 'selected' : '' }}>Kindergarten</option>
                                    @for($i = 1; $i <= 12; $i++)
                                        <option value="{{ $i }}" {{ old('grade_level') == $i ? 'selected' : '' }}>Grade {{ $i }}</option>
                                    @endfor
                                </select>
                                @error('grade_level')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="mb-3">
                                <label for="time_limit_minutes" class="form-label">Time Limit (minutes)</label>
                                <input type="number" class="form-control @error('time_limit_minutes') is-invalid @enderror" 
                                       id="time_limit_minutes" name="time_limit_minutes" 
                                       value="{{ old('time_limit_minutes', 10) }}" min="1" max="60">
                                @error('time_limit_minutes')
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
                        <label for="reading_passage" class="form-label">Reading Passage (Optional)</label>
                        <textarea class="form-control @error('reading_passage') is-invalid @enderror" 
                                  id="reading_passage" name="reading_passage" rows="8" 
                                  placeholder="Enter the reading passage text here...">{{ old('reading_passage') }}</textarea>
                        <div class="form-text">This text will be displayed to students during the assessment.</div>
                        @error('reading_passage')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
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
                        <strong>Reading Passage:</strong> Optional text for timed assessment
                    </li>
                    <li class="mb-2">
                        <i class="fas fa-check text-success me-2"></i>
                        <strong>Questions:</strong> Add after uploading the material
                    </li>
                </ul>
                
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Tip:</strong> After uploading, you can add multiple choice questions to create a complete reading assessment.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
