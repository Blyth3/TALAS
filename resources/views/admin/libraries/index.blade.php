@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h2 class="mb-0">
                <i class="fas fa-book text-primary me-2"></i>Library Management
            </h2>
            <p class="text-muted mb-0">Manage reading materials, passages, and assessment questions</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('libraries.create') }}" class="btn btn-primary btn-custom">
                <i class="fas fa-plus me-2"></i>Upload New Material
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

    <!-- Search and Filter Section -->
    <div class="card mb-4">
        <div class="card-body">
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="input-group">
                        <span class="input-group-text"><i class="fas fa-search"></i></span>
                        <input type="text" class="form-control" id="searchInput" placeholder="Search materials...">
                    </div>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="testTypeFilter">
                        <option value="">All Test Types</option>
                        <option value="pre-test">Pre-test</option>
                        <option value="post-test">Post-test</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <select class="form-select" id="gradeFilter">
                        <option value="">All Grades</option>
                        <option value="11">Grade 11</option>
                        <option value="12">Grade 12</option>
                    </select>
                </div>
            </div>
        </div>
    </div>

    <div class="table-container">
        @if($libraries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Test Type</th>
                            <th>Grade Level</th>
                            <th>Questions</th>
                            <th>Uploaded By</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($libraries as $library)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        @if($library->file_type === 'application/pdf')
                                            <i class="fas fa-file-pdf text-danger fa-2x"></i>
                                        @elseif(str_contains($library->file_type, 'word'))
                                            <i class="fas fa-file-word text-primary fa-2x"></i>
                                        @else
                                            <i class="fas fa-file-alt text-secondary fa-2x"></i>
                                        @endif
                                    </div>
                                    <div>
                                        <strong>{{ $library->title }}</strong>
                                        @if($library->description)
                                            <br><small class="text-muted">{{ Str::limit($library->description, 50) }}</small>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge {{ $library->test_type === 'pre-test' ? 'bg-warning' : 'bg-success' }}">
                                    {{ ucfirst($library->test_type) }}
                                </span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">Grade {{ $library->grade_level }}</span>
                            </td>
                            <td>
                                <span class="badge bg-warning">{{ $library->questions_count }} Questions</span>
                            </td>
                            <td>
                                <small>{{ $library->uploader->name }}</small>
                            </td>
                            <td>
                                <small>{{ $library->created_at->format('M d, Y') }}</small>
                            </td>
                            <td>
                                <div class="dropdown">
                                    <!-- Single Manage Button with Dropdown -->
                                    <button class="btn btn-primary dropdown-toggle" type="button" data-bs-toggle="dropdown" aria-expanded="false">
                                        <i class="fas fa-cog me-1"></i>Manage
                                    </button>
                                    <ul class="dropdown-menu dropdown-menu-end" style="z-index: 9999;">
                                        <li>
                                            <a class="dropdown-item" href="{{ route('libraries.manage', $library) }}">
                                                <i class="fas fa-book-reader me-2 text-primary"></i>Manage Passage & Questions
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('libraries.show', $library) }}">
                                                <i class="fas fa-eye me-2 text-info"></i>View Details
                                            </a>
                                        </li>
                                        <li>
                                            <a class="dropdown-item" href="{{ route('libraries.edit', $library) }}">
                                                <i class="fas fa-edit me-2 text-warning"></i>Edit Material Details
                                            </a>
                                        </li>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <form method="POST" action="{{ route('libraries.destroy', $library) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this material?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fas fa-trash me-2"></i>Delete Material
                                                </button>
                                            </form>
                                        </li>
                                    </ul>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            {{-- Pagination inside the table container --}}
            {{ $libraries->links() }}
        @else
            <div class="text-center py-5">
                <i class="fas fa-book fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No Materials Found</h4>
                <p class="text-muted">Start by uploading your first reading material.</p>
                <a href="{{ route('libraries.create') }}" class="btn btn-primary btn-custom">
                    <i class="fas fa-plus me-2"></i>Upload Material
                </a>
            </div>
        @endif
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const testTypeFilter = document.getElementById('testTypeFilter');
    const gradeFilter = document.getElementById('gradeFilter');
    const table = document.querySelector('table tbody');
    const rows = Array.from(table.querySelectorAll('tr'));

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const testTypeValue = testTypeFilter.value.toLowerCase();
        const gradeValue = gradeFilter.value;

        rows.forEach(row => {
            const title = row.querySelector('td:nth-child(1)').textContent.toLowerCase();
            const testType = row.querySelector('td:nth-child(2)').textContent.toLowerCase();
            const grade = row.querySelector('td:nth-child(3)').textContent;

            const matchesSearch = title.includes(searchTerm);
            const matchesTestType = !testTypeValue || testType.includes(testTypeValue);
            const matchesGrade = !gradeValue || grade.includes(gradeValue);

            if (matchesSearch && matchesTestType && matchesGrade) {
                row.style.display = '';
            } else {
                row.style.display = 'none';
            }
        });
    }

    searchInput.addEventListener('input', filterTable);
    testTypeFilter.addEventListener('change', filterTable);
    gradeFilter.addEventListener('change', filterTable);

    // Let Bootstrap handle dropdown behavior naturally
});
</script>

<style>
/* FORCE manage dropdown to appear in front of everything - be more specific */
.table .dropdown-menu {
    z-index: 2147483647 !important; /* Maximum possible z-index */
    min-width: 220px;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.25);
    position: fixed !important; /* Use fixed positioning to break out of containers */
    background: white !important;
    border: 1px solid rgba(0, 0, 0, 0.15) !important;
    transform: translateZ(0); /* Force hardware acceleration */
}

/* Ensure table container doesn't clip dropdowns */
.table-responsive {
    overflow: visible !important;
}

/* For better dropdown positioning in table cells */
td {
    position: relative;
}

/* Make sure dropdown appears in front of all elements including cards */
.dropdown {
    position: relative;
    z-index: 2147483646 !important; /* Very high z-index for container */
}

/* Ensure the manage dropdown menu is always on top of everything */
.table .dropdown-menu.show {
    z-index: 2147483647 !important; /* Maximum possible z-index */
    display: block !important;
    position: fixed !important;
    transform: translateZ(0); /* Force hardware acceleration */
}

/* Override ALL possible z-index values */
.card, .card-header, .card-body, .card-footer {
    z-index: 1 !important;
}

.table, .table-responsive, .table-container {
    z-index: 1 !important;
}

.modal, .modal-backdrop, .modal-dialog {
    z-index: 1050 !important;
}

/* Keep navbar and profile dropdown visible but below manage dropdown */
.navbar, .navbar-nav, .navbar-brand {
    z-index: 1000 !important;
}

/* Profile dropdown should be visible and in front of everything */
.navbar .dropdown-menu, .navbar-nav .dropdown-menu {
    z-index: 2147483648 !important; /* Higher than manage dropdown */
    position: absolute !important;
    background: white !important;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

.alert, .toast, .popover, .tooltip {
    z-index: 1 !important;
}

/* Force manage dropdown above everything else - be specific to table */
.table .dropdown-menu {
    z-index: 2147483647 !important;
    position: fixed !important;
    transform: translateZ(0) !important;
}

/* Additional overrides for any framework elements */
[class*="z-"], [style*="z-index"] {
    z-index: 1 !important;
}

/* Ensure manage dropdown is always visible - be specific to table */
.table .dropdown-menu.show {
    z-index: 2147483647 !important;
    position: fixed !important;
    display: block !important;
    visibility: visible !important;
    opacity: 1 !important;
    transform: translateZ(0) !important;
}

/* Specific styling for profile dropdown in navbar */
.navbar .dropdown-menu.show {
    z-index: 2147483648 !important; /* Higher than manage dropdown */
    /* Let Bootstrap handle positioning and display naturally */
    visibility: visible !important;
    opacity: 1 !important;
}

/* Ensure all navbar dropdowns are visible */
.navbar .dropdown {
    z-index: 1000 !important;
}

/* Reset other dropdowns to normal behavior */
.dropdown-menu:not(.table .dropdown-menu):not(.navbar .dropdown-menu) {
    z-index: auto !important;
    position: absolute !important;
}

/* Export dropdown should be in front of most elements */
.btn[data-bs-toggle="dropdown"]:not(.navbar .btn),
.dropdown:not(.navbar .dropdown) {
    z-index: 1000 !important;
}

/* Export dropdown menu should be visible */
.dropdown-menu:not(.navbar .dropdown-menu):not(.table .dropdown-menu) {
    z-index: 1001 !important;
    position: absolute !important;
    background: white !important;
    border: 1px solid rgba(0, 0, 0, 0.15) !important;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

/* Profile dropdown should be above everything including Export */
.navbar .dropdown-menu,
.navbar-nav .dropdown-menu,
.dropdown-menu.dropdown-menu-end {
    z-index: 99999 !important;
    /* Let Bootstrap handle positioning naturally */
    background: white !important;
    border: 1px solid rgba(0, 0, 0, 0.15) !important;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}

/* Table dropdown should be above Export but below Profile */
.table .dropdown-menu {
    z-index: 2000 !important;
    position: absolute !important;
    background: white !important;
    border: 1px solid rgba(0, 0, 0, 0.15) !important;
    box-shadow: 0 0.5rem 1rem rgba(0, 0, 0, 0.15) !important;
}
</style>
@endsection
