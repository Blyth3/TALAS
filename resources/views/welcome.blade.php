@extends('layouts.app')

@section('title', 'Home')

@section('content')
@auth
<script>
    // Redirect authenticated users to dashboard
    window.location.href = "{{ route('dashboard') }}";
</script>
<div class="row justify-content-center">
    <div class="col-md-6 col-lg-4">
        <div class="content-card text-center p-4">
            <i class="fa fa-spinner fa-spin fa-3x text-primary mb-3"></i>
            <h3 class="mb-3">Redirecting...</h3>
            <p class="text-muted">Taking you to the admin dashboard.</p>
            <a href="{{ route('dashboard') }}" class="btn btn-primary btn-custom mt-2">
                Go to Dashboard <i class="fa fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
@else
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="content-card text-center p-5">
            <i class="fa fa-shield-alt fa-4x text-primary mb-4"></i>
            <h2 class="mb-3">Welcome to TALAS</h2>
            <p class="text-muted mb-4">Please log in to access the admin dashboard and user management features.</p>
            <a href="{{ route('login') }}" class="btn btn-primary btn-custom btn-lg">
                <i class="fa fa-sign-in-alt me-2"></i>Login to Continue
            </a>
        </div>
    </div>
</div>
@endauth
@endsection
