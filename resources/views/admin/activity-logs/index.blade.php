@extends('layouts.app')

@section('title', 'Activity Logs - TALAS')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-history text-primary me-2"></i>Activity Logs
        </h2>
        <a href="{{ route('activity-logs.export', request()->query()) }}" class="btn btn-success btn-custom">
            <i class="fas fa-file-excel me-2"></i>Export to CSV
        </a>
    </div>


    <!-- Filters and Search -->
    <div class="card shadow-sm mb-4">
        <div class="card-header bg-light">
            <h6 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Activities</h6>
        </div>
        <div class="card-body">
            <form method="GET" action="{{ route('activity-logs.index') }}" id="filterForm">
                <div class="row g-3">
                    <div class="col-md-3">
                        <label for="action" class="form-label">Action</label>
                        <select class="form-select" id="action" name="action">
                            <option value="">All Actions</option>
                            @foreach($actions as $action)
                                <option value="{{ $action }}" {{ request('action') == $action ? 'selected' : '' }}>
                                    {{ ucfirst($action) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="user_id" class="form-label">User</label>
                        <select class="form-select" id="user_id" name="user_id">
                            <option value="">All Users</option>
                            @foreach($users as $user)
                                <option value="{{ $user->id }}" {{ request('user_id') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }} ({{ $user->email }})
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="resource_type" class="form-label">Resource Type</label>
                        <select class="form-select" id="resource_type" name="resource_type">
                            <option value="">All Resources</option>
                            @foreach($resourceTypes as $type)
                                <option value="{{ $type }}" {{ request('resource_type') == $type ? 'selected' : '' }}>
                                    {{ ucfirst($type) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label for="date_from" class="form-label">Date From</label>
                        <input type="date" class="form-control" id="date_from" name="date_from" value="{{ request('date_from') }}">
                    </div>
                    <div class="col-md-3">
                        <label for="date_to" class="form-label">Date To</label>
                        <input type="date" class="form-control" id="date_to" name="date_to" value="{{ request('date_to') }}">
                    </div>
                    <div class="col-md-6">
                        <label for="search" class="form-label">Search</label>
                        <input type="text" class="form-control" id="search" name="search" value="{{ request('search') }}" placeholder="Search description, user, resource...">
                    </div>
                    <div class="col-md-3 d-flex align-items-end gap-2">
                        <button type="submit" class="btn btn-primary"><i class="fas fa-search me-2"></i>Apply Filters</button>
                        <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary"><i class="fas fa-times me-2"></i>Clear</a>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Activity Log Table -->
    <div class="card shadow-sm">
        <div class="card-header bg-primary text-white">
            <h5 class="mb-0"><i class="fas fa-list me-2"></i>Recent Activities</h5>
        </div>
        <div class="card-body">
            @if($activities->isEmpty())
                <div class="alert alert-info mb-0">No activities found matching your criteria.</div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date & Time</th>
                                <th>User</th>
                                <th>Action</th>
                                <th>Resource</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($activities as $activity)
                                <tr>
                                    <td>{{ $activity->created_at->format('M d, Y H:i:s') }}</td>
                                    <td>
                                        @if($activity->user)
                                            <div class="d-flex align-items-center">
                                                @if($activity->user->profile_picture)
                                                    <img src="{{ Storage::url($activity->user->profile_picture) }}" 
                                                        alt="Profile" class="rounded-circle me-2" 
                                                        style="width: 30px; height: 30px; object-fit: cover;">
                                                @else
                                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                         style="width: 30px; height: 30px;">
                                                        <i class="fas fa-user text-primary" style="font-size: 0.75rem;"></i>
                                                    </div>
                                                @endif
                                                <div>
                                                    <strong>{{ $activity->user_name }}</strong> <br>
                                                    <small class="text-muted">{{ $activity->user_email }}</small>
                                                </div>
                                            </div>
                                        @else
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 30px; height: 30px;">
                                                    <i class="fas fa-user text-primary" style="font-size: 0.75rem;"></i>
                                                </div>
                                                <div>
                                                    <strong>{{ $activity->user_name ?? 'N/A' }}</strong> <br>
                                                    <small class="text-muted">{{ $activity->user_email ?? 'N/A' }}</small>
                                                </div>
                                            </div>
                                        @endif
                                        <span class="badge bg-secondary ms-2">{{ ucfirst($activity->user_role) }}</span>
                                    </td>
                                    <td>
                                        <span class="badge bg-{{ 
                                            $activity->action === 'login' ? 'success' : 
                                            ($activity->action === 'logout' ? 'danger' : 
                                            ($activity->action === 'upload' ? 'info' : 
                                            ($activity->action === 'create' ? 'primary' : 
                                            ($activity->action === 'update' ? 'warning' : 
                                            ($activity->action === 'delete' ? 'dark' : 'secondary'))))) 
                                        }}">
                                            {{ $activity->formatted_action }}
                                        </span>
                                    </td>
                                    <td>
                                        @if($activity->resource_type && $activity->resource_name)
                                            <strong>{{ $activity->formatted_resource_type }}:</strong> {{ $activity->resource_name }}
                                        @else
                                            N/A
                                        @endif
                                    </td>
                                    <td>{{ Str::limit($activity->description, 70) }}</td>
                                    <td>
                                        <a href="{{ route('activity-logs.show', $activity) }}" class="btn btn-sm btn-outline-info" title="View Details">
                                            <i class="fas fa-eye"></i>
                                        </a>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
                <div class="d-flex justify-content-center mt-4">
                    {{ $activities->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
