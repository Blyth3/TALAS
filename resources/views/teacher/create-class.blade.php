@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">
                        <i class="fas fa-plus me-2"></i>Create New Class
                    </h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('teacher.class.store') }}" method="POST">
                        @csrf
                        
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-chalkboard me-1"></i>Class Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name') }}" 
                                   required
                                   placeholder="e.g., Grade 5 Mathematics">
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="grade_level" class="form-label">
                                        <i class="fas fa-graduation-cap me-1"></i>Grade Level <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('grade_level') is-invalid @enderror" 
                                           id="grade_level" 
                                           name="grade_level" 
                                           value="{{ old('grade_level') }}" 
                                           required
                                           placeholder="e.g., Grade 5, 6th Grade">
                                    @error('grade_level')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="section" class="form-label">
                                        <i class="fas fa-layer-group me-1"></i>Section <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('section') is-invalid @enderror" 
                                           id="section" 
                                           name="section" 
                                           value="{{ old('section') }}" 
                                           required
                                           placeholder="e.g., A, B, Alpha, Beta">
                                    @error('section')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="description" class="form-label">
                                <i class="fas fa-info-circle me-1"></i>Description (Optional)
                            </label>
                            <textarea class="form-control @error('description') is-invalid @enderror" 
                                      id="description" 
                                      name="description" 
                                      rows="3" 
                                      placeholder="Brief description of the class...">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('teacher.classes') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Classes
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save me-2"></i>Create Class
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


