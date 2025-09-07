@extends('layouts.app')

@section('title', 'Home')

@section('content')
<div class="row justify-content-center">
    <!-- Students Card -->
    <div class="col-md-6 col-lg-4">
        <div class="content-card text-center p-4">
            <i class="fa fa-users fa-3x text-primary mb-3"></i>
            <h3 class="mb-3">Manage Students</h3>
            <p class="text-muted">Add, edit, and track student information efficiently.</p>
            <a href="{{ route('students.index') }}" class="btn btn-primary btn-custom mt-2">
                Go to Students <i class="fa fa-arrow-right ms-1"></i>
            </a>
        </div>
    </div>
</div>
@endsection
