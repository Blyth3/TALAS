@extends('layouts.app')

@section('title', 'Activity Log Details - TALAS')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-file-alt text-primary me-2"></i>Activity Log Details
        </h2>
        <a href="{{ route('activity-logs.index') }}" class="btn btn-outline-secondary btn-custom">
            <i class="fas fa-arrow-left me-2"></i>Back to Activity Logs
        </a>
    </div>

    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card shadow-sm mb-4">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Activity Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Date & Time:</strong></div>
                        <div class="col-md-8">{{ $activityLog->created_at->format('M d, Y H:i:s') }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Action:</strong></div>
                        <div class="col-md-8">
                            <span class="badge bg-{{ 
                                $activityLog->action === 'login' ? 'success' : 
                                ($activityLog->action === 'logout' ? 'danger' : 
                                ($activityLog->action === 'upload' ? 'info' : 
                                ($activityLog->action === 'create' ? 'primary' : 
                                ($activityLog->action === 'update' ? 'warning' : 
                                ($activityLog->action === 'delete' ? 'dark' : 'secondary'))))) 
                            }}">
                                {{ $activityLog->formatted_action }}
                            </span>
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Description:</strong></div>
                        <div class="col-md-8">{{ $activityLog->description }}</div>
                    </div>
                    @if($activityLog->resource_type)
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Resource Type:</strong></div>
                        <div class="col-md-8">{{ $activityLog->formatted_resource_type }}</div>
                    </div>
                    @endif
                    @if($activityLog->resource_name)
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Resource Name:</strong></div>
                        <div class="col-md-8">{{ $activityLog->resource_name }}</div>
                    </div>
                    @endif
                    @if($activityLog->resource_id && $activityLog->resource())
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Resource Link:</strong></div>
                        <div class="col-md-8">
                            @php
                                $resource = $activityLog->resource();
                                $route = null;
                                if ($activityLog->resource_type === 'user') {
                                    $route = route('users.show', $resource);
                                } elseif ($activityLog->resource_type === 'library') {
                                    $route = route('libraries.show', $resource);
                                }
                            @endphp
                            @if($route)
                                <a href="{{ $route }}" target="_blank" class="text-primary fw-medium">
                                    View Resource <i class="fas fa-external-link-alt ms-1"></i>
                                </a>
                            @else
                                N/A
                            @endif
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-secondary text-white">
                    <h5 class="mb-0"><i class="fas fa-user-circle me-2"></i>User Information</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>User Name:</strong></div>
                        <div class="col-md-8">
                            @if($activityLog->user)
                                <div class="d-flex align-items-center">
                                    @if($activityLog->user->profile_picture)
                                        <img src="{{ Storage::url($activityLog->user->profile_picture) }}" 
                                            alt="Profile" class="rounded-circle me-2" 
                                            style="width: 30px; height: 30px; object-fit: cover;">
                                    @else
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" 
                                             style="width: 30px; height: 30px;">
                                            <i class="fas fa-user text-primary" style="font-size: 0.75rem;"></i>
                                        </div>
                                    @endif
                                    <span>{{ $activityLog->user_name }}</span>
                                </div>
                            @else
                                <div class="d-flex align-items-center">
                                    <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-2" 
                                         style="width: 30px; height: 30px;">
                                        <i class="fas fa-user text-primary" style="font-size: 0.75rem;"></i>
                                    </div>
                                    <span>{{ $activityLog->user_name ?? 'N/A' }}</span>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>User Email:</strong></div>
                        <div class="col-md-8">{{ $activityLog->user_email ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>User Role:</strong></div>
                        <div class="col-md-8"><span class="badge bg-secondary">{{ ucfirst($activityLog->user_role ?? 'N/A') }}</span></div>
                    </div>
                </div>
            </div>

            <div class="card shadow-sm mb-4">
                <div class="card-header bg-info text-white">
                    <h5 class="mb-0"><i class="fas fa-cogs me-2"></i>Technical Details</h5>
                </div>
                <div class="card-body">
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>IP Address:</strong></div>
                        <div class="col-md-8">{{ $activityLog->ip_address ?? 'N/A' }}</div>
                    </div>
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>User Agent:</strong></div>
                        <div class="col-md-8 text-break">{{ $activityLog->user_agent ?? 'N/A' }}</div>
                    </div>
                    @if($activityLog->metadata)
                    <div class="row mb-3">
                        <div class="col-md-4"><strong>Metadata:</strong></div>
                        <div class="col-md-8">
                            <pre class="bg-light p-2 rounded small">{{ json_encode($activityLog->metadata, JSON_PRETTY_PRINT) }}</pre>
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
