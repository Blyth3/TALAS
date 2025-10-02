@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-edit text-primary me-2"></i>Edit Material: {{ $library->title }}
        </h2>
        <a href="{{ route('libraries.index') }}" class="btn btn-secondary btn-custom">
            <i class="fas fa-arrow-left me-2"></i>Back to Library
        </a>
    </div>

    <div class="row">
        <div class="col-lg-8">
            <div class="table-container">
                <form method="POST" action="{{ route('libraries.update', $library) }}" enctype="multipart/form-data">
                    @csrf
                    @method('PUT')
                    
                    <div class="row">
                        <div class="col-md-12">
                            <div class="mb-3">
                                <label for="title" class="form-label">Title <span class="text-danger">*</span></label>
                                <input type="text" class="form-control @error('title') is-invalid @enderror" 
                                       id="title" name="title" value="{{ old('title', $library->title) }}" required>
                                @error('title')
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
                                    <option value="11" {{ old('grade_level', $library->grade_level) == '11' ? 'selected' : '' }}>Grade 11</option>
                                    <option value="12" {{ old('grade_level', $library->grade_level) == '12' ? 'selected' : '' }}>Grade 12</option>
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
                                  id="description" name="description" rows="3">{{ old('description', $library->description) }}</textarea>
                        @error('description')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>

                    <div class="mb-3">
                        <label for="file" class="form-label">File (Optional - Leave empty to keep current file)</label>
                        <input type="file" class="form-control @error('file') is-invalid @enderror" 
                               id="file" name="file" accept=".pdf,.doc,.docx,.txt">
                        <div class="form-text">Current file: {{ $library->file_name }} ({{ number_format($library->file_size / 1024, 1) }} KB)</div>
                        @error('file')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>


                    <div class="mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" id="is_active" name="is_active" value="1" 
                                   {{ old('is_active', $library->is_active) ? 'checked' : '' }}>
                            <label class="form-check-label" for="is_active">
                                Active (Material is available for teachers and students)
                            </label>
                        </div>
                    </div>

                    <div class="d-flex justify-content-end">
                        <a href="{{ route('libraries.index') }}" class="btn btn-secondary me-2">Cancel</a>
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save me-2"></i>Update Material
                        </button>
                    </div>
                </form>
            </div>
        </div>
        
        <div class="col-lg-4">
            <div class="table-container">
                <h5 class="mb-3">
                    <i class="fas fa-info-circle text-info me-2"></i>Current Material Info
                </h5>
                <ul class="list-unstyled">
                    <li class="mb-3">
                        <strong><i class="fas fa-file me-2 text-primary"></i>Current File:</strong>
                        <span class="ms-2">{{ $library->file_name }}</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-weight me-2 text-primary"></i>File Size:</strong>
                        <span class="ms-2">{{ number_format($library->file_size / 1024, 1) }} KB</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-question-circle me-2 text-primary"></i>Questions:</strong>
                        <span class="ms-2">{{ $library->questions->count() }} questions</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-user me-2 text-primary"></i>Uploaded by:</strong>
                        <span class="ms-2">{{ $library->uploader->name }}</span>
                    </li>
                    <li class="mb-3">
                        <strong><i class="fas fa-calendar me-2 text-primary"></i>Created:</strong>
                        <span class="ms-2">{{ $library->created_at->format('M d, Y') }}</span>
                    </li>
                </ul>
                
                <div class="alert alert-info">
                    <i class="fas fa-lightbulb me-2"></i>
                    <strong>Note:</strong> Leave the file field empty to keep the current file. Only upload a new file if you want to replace the existing one.
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
