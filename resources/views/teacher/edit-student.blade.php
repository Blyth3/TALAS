@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-8 col-lg-6">
            <div class="card shadow">
                <div class="card-header bg-warning text-dark">
                    <h4 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>Edit Student
                    </h4>
                    <p class="mb-0 small">{{ $classRoom ? $classRoom->name : 'Unknown Class' }} - {{ $classRoom ? $classRoom->grade_level : 'N/A' }} - Section {{ $classRoom ? $classRoom->section : 'N/A' }}</p>
                </div>
                <div class="card-body">
                    <form action="{{ route('teacher.student.update', [$classRoom, $student]) }}" method="POST">
                        @csrf
                        @method('PUT')
                        
                        <div class="mb-3">
                            <label for="student_id" class="form-label">
                                <i class="fas fa-id-card me-1"></i>Student ID <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('student_id') is-invalid @enderror" 
                                   id="student_id" 
                                   name="student_id" 
                                   value="{{ old('student_id', $student->student_id) }}" 
                                   required
                                   placeholder="e.g., STU001, 2024-001">
                            <div class="form-text">Unique identifier for the student</div>
                            @error('student_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="first_name" class="form-label">
                                        <i class="fas fa-user me-1"></i>First Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('first_name') is-invalid @enderror" 
                                           id="first_name" 
                                           name="first_name" 
                                           value="{{ old('first_name', $student->first_name) }}" 
                                           required
                                           placeholder="e.g., John">
                                    @error('first_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="last_name" class="form-label">
                                        <i class="fas fa-user me-1"></i>Last Name <span class="text-danger">*</span>
                                    </label>
                                    <input type="text" 
                                           class="form-control @error('last_name') is-invalid @enderror" 
                                           id="last_name" 
                                           name="last_name" 
                                           value="{{ old('last_name', $student->last_name) }}" 
                                           required
                                           placeholder="e.g., Smith">
                                    @error('last_name')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="grade_level" class="form-label">
                                <i class="fas fa-graduation-cap me-1"></i>Grade Level <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('grade_level') is-invalid @enderror" 
                                   id="grade_level" 
                                   name="grade_level" 
                                   value="{{ old('grade_level', $student->grade_level) }}" 
                                   required
                                   placeholder="e.g., Grade 5, 6th Grade">
                            @error('grade_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('teacher.class.students', $classRoom) }}" class="btn btn-outline-secondary">
                                <i class="fas fa-arrow-left me-2"></i>Back to Students
                            </a>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-save me-2"></i>Update Student
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection


