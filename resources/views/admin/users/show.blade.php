@extends('layouts.app')

@section('title', 'TALAS - User Details')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-user text-primary me-2"></i>User Details
                </h2>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Users
                </a>
            </div>

            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="avatar-large mx-auto mb-3">
                        {{ strtoupper(substr($user->name, 0, 1)) }}
                    </div>
                    <h4>{{ $user->name }}</h4>
                    @if($user->id === auth()->id())
                        <span class="badge bg-primary">Your Account</span>
                    @endif
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-info-circle me-2"></i>Account Information
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>User ID:</strong></td>
                                    <td><span class="badge bg-info">{{ $user->userid }}</span></td>
                                </tr>
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td>{{ $user->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td>{{ $user->email }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Role:</strong></td>
                                    <td>
                                        @if($user->role === 'admin')
                                            <span class="badge bg-danger">
                                                <i class="fas fa-crown me-1"></i>Admin
                                            </span>
                                        @elseif($user->role === 'teacher')
                                            <span class="badge bg-primary">
                                                <i class="fas fa-chalkboard-teacher me-1"></i>Teacher
                                            </span>
                                        @elseif($user->role === 'school_coordinator')
                                            <span class="badge bg-success">
                                                <i class="fas fa-book-reader me-1"></i>School Reading Coordinator
                                            </span>
                                        @elseif($user->role === 'district_coordinator')
                                            <span class="badge bg-info">
                                                <i class="fas fa-map-marker-alt me-1"></i>District Reading Coordinator
                                            </span>
                                        @elseif($user->role === 'division_coordinator')
                                            <span class="badge bg-warning">
                                                <i class="fas fa-building me-1"></i>Division Reading Coordinator
                                            </span>
                                        @elseif($user->role === 'clmd_coordinator')
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-globe me-1"></i>CLMD Reading Coordinator
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Office:</strong></td>
                                    <td>{{ $user->office ?? 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td>{{ $user->created_at ? $user->created_at->format('F d, Y \a\t H:i') : 'N/A' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Last Updated:</strong></td>
                                    <td>{{ $user->updated_at ? $user->updated_at->format('F d, Y \a\t H:i') : 'N/A' }}</td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary me-md-2">
                    <i class="fas fa-list me-2"></i>Back to List
                </a>
                <a href="{{ route('users.edit', $user) }}" class="btn btn-warning me-md-2">
                    <i class="fas fa-edit me-2"></i>Edit User
                </a>
                @if($user->id !== auth()->id())
                <form method="POST" action="{{ route('users.destroy', $user) }}" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete {{ $user->name }}? This action cannot be undone.')">
                        <i class="fas fa-trash me-2"></i>Delete User
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>

<style>
.avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 32px;
}
</style>
@endsection
