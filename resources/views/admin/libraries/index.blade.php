@extends('layouts.app')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book text-primary me-2"></i>Library Management
        </h2>
        <a href="{{ route('libraries.create') }}" class="btn btn-primary btn-custom">
            <i class="fas fa-plus me-2"></i>Upload New Material
        </a>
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

    <div class="table-container">
        @if($libraries->count() > 0)
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Test Type</th>
                            <th>Grade Level</th>
                            <th>File Type</th>
                            <th>Status</th>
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
                                <span class="badge bg-info">{{ ucfirst($library->category) }}</span>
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
                                <small class="text-muted">{{ $library->file_type }}</small>
                            </td>
                            <td>
                                @if($library->is_active)
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Active
                                    </span>
                                @else
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i>Inactive
                                    </span>
                                @endif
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
                                <div class="btn-group" role="group">
                                    <a href="{{ route('libraries.show', $library) }}" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="{{ route('libraries.edit', $library) }}" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="{{ route('libraries.destroy', $library) }}" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this material?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                {{ $libraries->links() }}
            </div>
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
@endsection
