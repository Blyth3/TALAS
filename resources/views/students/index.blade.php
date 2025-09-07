@extends('layouts.app')

@section('title', 'Students')

@section('content')
<div class="table-container container mt-4">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="fw-bold">Students</h2>
        <a href="{{ route('students.create') }}" class="btn btn-primary btn-custom">
            <i class="fa fa-plus"></i> Add Student
        </a>
    </div>

    <!-- Table -->
    <div class="table-responsive">
        <table class="table table-hover align-middle">
            <thead class="table-light">
                <tr>
                    <th>#</th>
                    <th>Student No.</th>
                    <th>Last Name</th>
                    <th>First Name</th>
                    <th>MI</th>
                    <th>Email</th>
                    <th>Contact No.</th>
                    <th class="text-center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($students as $student)
                    <tr>
                        <td>{{ $students->firstItem() + $loop->index }}</td>
                        <td>{{ $student->studentNumber }}</td>
                        <td>{{ $student->lname }}</td>
                        <td>{{ $student->fname }}</td>
                        <td>{{ $student->mi }}</td>
                        <td>{{ $student->email }}</td>
                        <td>{{ $student->contactNumber }}</td>
                        <td class="text-center">
                            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-sm btn-warning">
                                <i class="fa fa-pen"></i>
                            </a>
                            <button type="button" class="btn btn-sm btn-danger"
                                onclick="showDeleteModal('{{ route('students.destroy', $student->id) }}', '{{ $student->fname }} {{ $student->lname }}')">
                                <i class="fa fa-trash"></i>
                            </button>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">No students found</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <!-- Pagination -->
    @if ($students->hasPages())
    <div class="d-flex justify-content-center mt-4">
        <nav>
            <ul class="pagination pagination-rounded shadow-sm">
                {{-- Previous Page Link --}}
                @if ($students->onFirstPage())
                    <li class="page-item disabled"><span class="page-link">«</span></li>
                @else
                    <li class="page-item"><a class="page-link" href="{{ $students->previousPageUrl() }}">«</a></li>
                @endif

                {{-- Pagination Elements --}}
                @foreach ($students->getUrlRange(1, $students->lastPage()) as $page => $url)
                    <li class="page-item {{ $students->currentPage() == $page ? 'active' : '' }}">
                        <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                    </li>
                @endforeach

                {{-- Next Page Link --}}
                @if ($students->hasMorePages())
                    <li class="page-item"><a class="page-link" href="{{ $students->nextPageUrl() }}">»</a></li>
                @else
                    <li class="page-item disabled"><span class="page-link">»</span></li>
                @endif
            </ul>
        </nav>
    </div>
    @endif
</div>

<!-- Toast Container -->
<div class="toast-container position-fixed top-0 end-0 p-3" style="z-index: 1100;">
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
</div>

<!-- Delete Confirmation Modal -->
<div class="modal fade" id="deleteModal" tabindex="-1" aria-labelledby="deleteModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered">
    <div class="modal-content">
      <div class="modal-header bg-danger text-white">
        <h5 class="modal-title" id="deleteModalLabel">Confirm Deletion</h5>
        <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
      </div>
      <div class="modal-body" id="deleteModalBody">
        Are you sure you want to delete this student?
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
        <form id="deleteForm" method="POST">
            @csrf
            @method('DELETE')
            <button type="submit" class="btn btn-danger">Yes, Delete</button>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script>
// Auto-hide Bootstrap toast
document.addEventListener('DOMContentLoaded', function () {
    const toastElList = [].slice.call(document.querySelectorAll('.toast'));
    toastElList.forEach(function(toastEl) {
        const toast = new bootstrap.Toast(toastEl, { delay: 4000 });
        toast.show();
    });
});

// Show delete modal and set form action dynamically
function showDeleteModal(actionUrl, studentName) {
    const deleteForm = document.getElementById('deleteForm');
    deleteForm.action = actionUrl;

    const modalBody = document.getElementById('deleteModalBody');
    modalBody.textContent = `Are you sure you want to delete ${studentName}?`;

    const deleteModal = new bootstrap.Modal(document.getElementById('deleteModal'));
    deleteModal.show();
}
</script>
@endpush
