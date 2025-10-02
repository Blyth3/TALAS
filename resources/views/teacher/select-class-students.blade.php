@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-users text-primary me-2"></i>Select Class & Student
        </h2>
        <a href="{{ route('teacher.materials') }}" class="btn btn-outline-secondary btn-custom">
            <i class="fas fa-arrow-left me-2"></i>Back to Materials
        </a>
    </div>

    <!-- Material Info -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-book me-2"></i>Assessment Material
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Title:</strong> {{ $library->title }}</p>
                            <p><strong>Test Type:</strong> 
                                <span class="badge {{ $library->test_type === 'pre-test' ? 'bg-warning' : 'bg-success' }}">
                                    {{ ucfirst($library->test_type) }}
                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Grade Level:</strong> 
                                <span class="badge bg-secondary">Grade {{ $library->grade_level }}</span>
                                <span class="badge bg-info ms-2">Restricted Access</span>
                            </p>
                            <p><strong>Questions:</strong> 
                                <span class="badge bg-primary">{{ $library->questions->count() }} questions</span>
                            </p>
                        </div>
                    </div>
                    <div class="alert alert-warning mt-3 mb-0">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <strong>Assessment Restriction:</strong> Each student can only take each test type (pre-test or post-test) once per material. Students who have already taken this test will be marked as "Already Taken" and cannot retake it.
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if($classes->isEmpty())
        <div class="row">
            <div class="col-12">
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>No Classes Found for Grade {{ $library->grade_level }}!</strong> 
                    You don't have any classes assigned for Grade {{ $library->grade_level }} students. 
                    This material is restricted to Grade {{ $library->grade_level }} students only.
                    Please contact your administrator to assign Grade {{ $library->grade_level }} classes.
                </div>
            </div>
        </div>
    @else
        <form action="{{ route('teacher.assessment', $library) }}" method="GET" id="selectionForm">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Select Class
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="class_room_id" class="form-label">Choose Class <span class="text-danger">*</span></label>
                                <select class="form-select @error('class_room_id') is-invalid @enderror" 
                                        id="class_room_id" name="class_room_id" required>
                                    <option value="">Select a class...</option>
                                    @foreach($classes as $class)
                                        <option value="{{ $class->id }}" 
                                                data-grade="{{ $class->grade_level }}"
                                                {{ old('class_room_id') == $class->id ? 'selected' : '' }}>
                                            {{ $class->name }} - Grade {{ $class->grade_level }} ({{ $class->section }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('class_room_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-user-graduate me-2"></i>Select Student
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="student_id" class="form-label">Choose Student <span class="text-danger">*</span></label>
                                <select class="form-select @error('student_id') is-invalid @enderror" 
                                        id="student_id" name="student_id" required disabled>
                                    <option value="">First select a class...</option>
                                </select>
                                @error('student_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="{{ route('teacher.materials') }}" class="btn btn-outline-secondary btn-lg me-2">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg" id="startAssessmentBtn" disabled>
                            <i class="fas fa-play me-2"></i>Start Assessment
                        </button>
                    </div>
                </div>
            </div>
        </form>
    @endif
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('class_room_id');
    const studentSelect = document.getElementById('student_id');
    const startBtn = document.getElementById('startAssessmentBtn');
    
    // Store students data with assessment history
    const studentsData = @json($studentsData);

    classSelect.addEventListener('change', function() {
        const classId = this.value;
        studentSelect.innerHTML = '<option value="">Select a student...</option>';
        studentSelect.disabled = true;
        startBtn.disabled = true;

        if (classId && studentsData[classId]) {
            studentsData[classId].forEach(function(student) {
                const option = document.createElement('option');
                option.value = student.id;
                
                // Add visual indicator for students who have already taken the test
                let statusText = '';
                if (student.has_taken_test) {
                    statusText = ' - [TAKEN] Already Taken';
                    option.style.color = '#dc3545'; // Red color for taken
                } else {
                    statusText = ' - [AVAILABLE] Available';
                    option.style.color = '#198754'; // Green color for available
                }
                
                option.textContent = `${student.name} (${student.student_id})${statusText}`;
                studentSelect.appendChild(option);
            });
            studentSelect.disabled = false;
        }
    });

    studentSelect.addEventListener('change', function() {
        const studentId = this.value;
        const classId = classSelect.value;
        
        if (!studentId) {
            startBtn.disabled = true;
            return;
        }
        
        // Check if student has already taken the test
        const selectedStudent = studentsData[classId]?.find(s => s.id == studentId);
        if (selectedStudent && selectedStudent.has_taken_test) {
            startBtn.disabled = true;
            startBtn.innerHTML = '<i class="fas fa-ban me-2"></i>Already Taken';
            startBtn.className = 'btn btn-danger btn-lg';
        } else {
            startBtn.disabled = false;
            startBtn.innerHTML = '<i class="fas fa-play me-2"></i>Start Assessment';
            startBtn.className = 'btn btn-primary btn-lg';
        }
    });

    // Form validation
    document.getElementById('selectionForm').addEventListener('submit', function(e) {
        const classId = classSelect.value;
        const studentId = studentSelect.value;
        
        if (!classId || !studentId) {
            e.preventDefault();
            alert('Please select both a class and a student before starting the assessment.');
            return false;
        }
        
        // Check if student has already taken the test
        const selectedStudent = studentsData[classId]?.find(s => s.id == studentId);
        if (selectedStudent && selectedStudent.has_taken_test) {
            e.preventDefault();
            alert('This student has already taken this test. Each student can only take each test type once per material.');
            return false;
        }
    });
});
</script>
@endsection
