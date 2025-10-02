@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">
                <i class="fas fa-users text-primary me-2"></i>{{ $classRoom ? $classRoom->name : 'Unknown Class' }} - Students
            </h2>
            <p class="text-muted mb-0">{{ $classRoom ? $classRoom->grade_level : 'N/A' }} - Section {{ $classRoom ? $classRoom->section : 'N/A' }}</p>
        </div>
        <div class="d-flex align-items-center">
            <span class="badge bg-info me-3">{{ $students->total() }} Students</span>
            <a href="{{ route('teacher.student.create', $classRoom) }}" class="btn btn-primary btn-custom">
                <i class="fas fa-user-plus me-2"></i>Add Student
            </a>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($students->count() > 0)
        <div class="card shadow">
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>
                                    <i class="fas fa-id-card me-1"></i>Student ID
                                </th>
                                <th>
                                    <i class="fas fa-user me-1"></i>Name
                                </th>
                                <th>
                                    <i class="fas fa-graduation-cap me-1"></i>Grade Level
                                </th>
                                <th>
                                    <i class="fas fa-calendar me-1"></i>Added
                                </th>
                                <th class="text-center">
                                    <i class="fas fa-cogs me-1"></i>Actions
                                </th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($students as $student)
                                <tr>
                                    <td>
                                        <span class="badge bg-secondary">{{ $student->student_id }}</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-circle me-3">
                                                {{ strtoupper(substr($student->first_name, 0, 1)) }}{{ strtoupper(substr($student->last_name, 0, 1)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold">{{ $student->full_name }}</div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info">{{ $student->grade_level }}</span>
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $student->created_at ? $student->created_at->format('M d, Y') : 'N/A' }}</small>
                                    </td>
                                    <td class="text-center">
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('teacher.student.edit', [$classRoom, $student]) }}" 
                                               class="btn btn-outline-primary btn-sm">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <button type="button" 
                                                    class="btn btn-outline-danger btn-sm" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteModal{{ $student->id }}">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </div>
                                    </td>
                                </tr>

                                <!-- Delete Confirmation Modal -->
                                <div class="modal fade" id="deleteModal{{ $student->id }}" tabindex="-1">
                                    <div class="modal-dialog">
                                        <div class="modal-content">
                                            <div class="modal-header">
                                                <h5 class="modal-title">
                                                    <i class="fas fa-exclamation-triangle text-warning me-2"></i>Confirm Delete
                                                </h5>
                                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                            </div>
                                            <div class="modal-body">
                                                <p>Are you sure you want to delete <strong>{{ $student->full_name }}</strong>?</p>
                                                <p class="text-muted small">This action cannot be undone.</p>
                                            </div>
                                            <div class="modal-footer">
                                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <form action="{{ route('teacher.student.delete', [$classRoom, $student]) }}" method="POST" class="d-inline">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="btn btn-danger">
                                                        <i class="fas fa-trash me-2"></i>Delete Student
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            {{ $students->links() }}
        </div>
    @else
        <div class="text-center py-5">
            <div class="mb-4">
                <i class="fas fa-users text-muted" style="font-size: 4rem;"></i>
            </div>
            <h4 class="text-muted mb-3">No Students Yet</h4>
            <p class="text-muted mb-4">Start by adding students to this class.</p>
            <a href="{{ route('teacher.student.create', $classRoom) }}" class="btn btn-primary btn-lg">
                <i class="fas fa-user-plus me-2"></i>Add First Student
            </a>
        </div>
    @endif

    <div class="mt-4">
        <a href="{{ route('teacher.classes') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Classes
        </a>
    </div>
</div>

<style>
.avatar-circle {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 14px;
}
</style>
@endsection


