@extends('layouts.app')

@section('content')
<div class="table-container container mt-4">
    <h2 class="fw-bold mb-3">Edit Student</h2>

    <!-- Form -->
    <form action="{{ route('students.update', $student->id) }}" method="POST" class="row g-3">
        @csrf
        @method('PUT')

        <div class="col-md-4">
            <label class="form-label">Student Number</label>
            <input type="text" name="studentNumber" class="form-control" value="{{ old('studentNumber', $student->studentNumber) }}" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">Last Name</label>
            <input type="text" name="lname" class="form-control" value="{{ old('lname', $student->lname) }}" required>
        </div>

        <div class="col-md-4">
            <label class="form-label">First Name</label>
            <input type="text" name="fname" class="form-control" value="{{ old('fname', $student->fname) }}" required>
        </div>

        <div class="col-md-2">
            <label class="form-label">Middle Initial</label>
            <input type="text" name="mi" class="form-control" value="{{ old('mi', $student->mi) }}">
        </div>

        <div class="col-md-5">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $student->email) }}" required>
        </div>

        <div class="col-md-5">
            <label class="form-label">Contact Number</label>
            <input type="text" name="contactNumber" class="form-control" value="{{ old('contactNumber', $student->contactNumber) }}" required>
        </div>

        <div class="d-flex justify-content-between mt-4">
            <a href="{{ route('students.index') }}" class="btn btn-secondary btn-custom">
                <i class="fa fa-arrow-left"></i> Back
            </a>
            <button type="submit" class="btn btn-warning btn-custom">
                <i class="fa fa-save"></i> Update Student
            </button>
        </div>
    </form>
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
    <!-- Success Message -->
    @if(session('success'))
        <div class="toast align-items-center text-bg-success border-0 show" role="alert">
            <div class="d-flex">
                <div class="toast-body">
                    <i class="fa fa-check-circle me-2"></i> {{ session('success') }}
                </div>
                <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
            </div>
        </div>
    @endif

    <!-- Error Messages -->
    @if ($errors->any())
        @foreach ($errors->all() as $error)
            <div class="toast align-items-center text-bg-danger border-0 mb-2 show" role="alert">
                <div class="d-flex">
                    <div class="toast-body">
                        <i class="fa fa-exclamation-triangle me-2"></i> {{ $error }}
                    </div>
                    <button type="button" class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button>
                </div>
            </div>
        @endforeach
    @endif
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Auto-hide Bootstrap toast after 4 seconds
    const toastElList = [].slice.call(document.querySelectorAll('.toast'));
    toastElList.forEach(function(toastEl) {
        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        toast.show();
    });
});
</script>
@endpush
