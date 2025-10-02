@extends('layouts.app')

@section('title', 'TALAS - Edit Profile')

@section('content')
<style>
    .profile-picture-preview img {
        aspect-ratio: 1 / 1;
        object-fit: cover;
        object-position: center;
    }
</style>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-user-edit text-primary me-2"></i>Edit Profile
                </h2>
                <a href="{{ route('dashboard') }}" class="btn btn-secondary btn-custom">
                    <i class="fas fa-arrow-left me-2"></i>Back to Dashboard
                </a>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <div>
                        <h6 class="alert-heading mb-2">Please correct the following errors:</h6>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form method="POST" action="{{ route('profile.update') }}" enctype="multipart/form-data" class="needs-validation" novalidate>
                @csrf
                @method('PUT')
                
                <!-- Profile Picture Section -->
                <div class="mb-4">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-primary mb-3">
                                <i class="fas fa-camera me-2"></i>Profile Picture
                            </h6>
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <div class="text-center">
                                        <div class="profile-picture-preview mb-3">
                                            @if($user->profile_picture)
                                                <img src="{{ Storage::url($user->profile_picture) }}" 
                                                     alt="Profile Picture" 
                                                     class="rounded-circle border" 
                                                     style="width: 120px; height: 120px; object-fit: cover; object-position: center; aspect-ratio: 1 / 1; background: #f8f9fa;">
                                            @else
                                                <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                                                     style="width: 120px; height: 120px;">
                                                    <i class="fas fa-user fa-4x text-primary"></i>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-9">
                                    <div class="mb-3">
                                        <label for="profile_picture" class="form-label">Upload New Picture</label>
                                        <input type="file" 
                                               class="form-control @error('profile_picture') is-invalid @enderror" 
                                               id="profile_picture" 
                                               name="profile_picture" 
                                               accept="image/*">
                                        <div class="form-text">Supported formats: JPG, PNG, GIF (Max: 2MB)</div>
                                        @error('profile_picture')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                    @if($user->profile_picture)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="remove_picture" name="remove_picture" value="1">
                                            <label class="form-check-label text-danger" for="remove_picture">
                                                <i class="fas fa-trash me-1"></i>Remove current picture
                                            </label>
                                        </div>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="row">
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="name" class="form-label">
                                <i class="fas fa-user me-2 text-primary"></i>Full Name <span class="text-danger">*</span>
                            </label>
                            <input type="text" 
                                   class="form-control @error('name') is-invalid @enderror" 
                                   id="name" 
                                   name="name" 
                                   value="{{ old('name', $user->name) }}" 
                                   required>
                            @error('name')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="mb-3">
                            <label for="email" class="form-label">
                                <i class="fas fa-envelope me-2 text-primary"></i>Email Address <span class="text-danger">*</span>
                            </label>
                            <input type="email" 
                                   class="form-control @error('email') is-invalid @enderror" 
                                   id="email" 
                                   name="email" 
                                   value="{{ old('email', $user->email) }}" 
                                   required>
                            @error('email')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                    </div>
                </div>

                <div class="mb-3">
                    <label for="office" class="form-label">
                        <i class="fas fa-building me-2 text-primary"></i>Office/Department
                    </label>
                    <input type="text" 
                           class="form-control @error('office') is-invalid @enderror" 
                           id="office" 
                           name="office" 
                           value="{{ old('office', $user->office) }}"
                           placeholder="Enter your office or department">
                    @error('office')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>


                <div class="mb-4">
                    <div class="card border-0 bg-light">
                        <div class="card-body">
                            <h6 class="card-title text-primary mb-3">
                                <i class="fas fa-lock me-2"></i>Change Password (Optional)
                            </h6>
                            <p class="text-muted small mb-3">Leave password fields empty if you don't want to change your password.</p>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="current_password" class="form-label">Current Password</label>
                                        <small class="text-muted d-block mb-2">(only if changing password)</small>
                                        <input type="password" 
                                               class="form-control @error('current_password') is-invalid @enderror" 
                                               id="current_password" 
                                               name="current_password">
                                        @error('current_password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password" class="form-label">New Password</label>
                                        <div class="mb-2" style="height: 1.25rem;"></div>
                                        <input type="password" 
                                               class="form-control @error('password') is-invalid @enderror" 
                                               id="password" 
                                               name="password">
                                        @error('password')
                                            <div class="invalid-feedback">{{ $message }}</div>
                                        @enderror
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label for="password_confirmation" class="form-label">Confirm New Password</label>
                                        <input type="password" 
                                               class="form-control" 
                                               id="password_confirmation" 
                                               name="password_confirmation">
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <!-- Empty column for alignment -->
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="d-flex justify-content-end gap-2">
                    <a href="{{ route('dashboard') }}" class="btn btn-secondary">Cancel</a>
                    <button type="submit" class="btn btn-primary btn-custom">
                        <i class="fas fa-save me-2"></i>Update Profile
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@push('scripts')
<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();

// Profile picture preview
document.getElementById('profile_picture').addEventListener('change', function(e) {
    const file = e.target.files[0];
    const preview = document.querySelector('.profile-picture-preview');
    
    if (file) {
        // Validate file size (2MB max)
        if (file.size > 2 * 1024 * 1024) {
            alert('File size must be less than 2MB');
            this.value = '';
            return;
        }
        
        // Validate file type
        if (!file.type.startsWith('image/')) {
            alert('Please select an image file');
            this.value = '';
            return;
        }
        
        const reader = new FileReader();
        reader.onload = function(e) {
            preview.innerHTML = `
                <img src="${e.target.result}" 
                     alt="Profile Picture Preview" 
                     class="rounded-circle border" 
                     style="width: 120px; height: 120px; object-fit: cover; object-position: center; aspect-ratio: 1 / 1; background: #f8f9fa;">
            `;
        };
        reader.readAsDataURL(file);
    }
});

// Remove picture checkbox
document.getElementById('remove_picture')?.addEventListener('change', function() {
    const preview = document.querySelector('.profile-picture-preview');
    const fileInput = document.getElementById('profile_picture');
    
    if (this.checked) {
        preview.innerHTML = `
            <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center mx-auto" 
                 style="width: 120px; height: 120px;">
                <i class="fas fa-user fa-3x text-primary"></i>
            </div>
        `;
        fileInput.value = '';
    }
});

// Password confirmation validation
document.getElementById('password').addEventListener('input', function() {
    const password = this.value;
    const confirmPassword = document.getElementById('password_confirmation');
    
    if (password !== confirmPassword.value) {
        confirmPassword.setCustomValidity('Passwords do not match');
    } else {
        confirmPassword.setCustomValidity('');
    }
});

document.getElementById('password_confirmation').addEventListener('input', function() {
    const password = document.getElementById('password').value;
    const confirmPassword = this.value;
    
    if (password !== confirmPassword) {
        this.setCustomValidity('Passwords do not match');
    } else {
        this.setCustomValidity('');
    }
});

</script>
@endpush
@endsection
