@extends('layouts.app')

@section('title', 'Edit User - TALAS')

@section('content')
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user-edit text-primary me-2"></i>Edit User
        </h2>
        <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Users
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
            <i class="fas fa-exclamation-triangle me-2"></i>{{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>User Information
                    </h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('users.update', $user) }}" method="POST">
                        @csrf
                        @method('PUT')

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-user me-1"></i>Full Name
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
                                        <i class="fas fa-envelope me-1"></i>Email Address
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

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">
                                        <i class="fas fa-user-tag me-1"></i>Role
                                    </label>
                                    <select class="form-select @error('role') is-invalid @enderror" 
                                            id="role" 
                                            name="role" 
                                            required>
                                        <option value="">Select Role</option>
                                        <option value="admin" {{ old('role', $user->role) == 'admin' ? 'selected' : '' }}>Administrator</option>
                                        <option value="clmd_coordinator" {{ old('role', $user->role) == 'clmd_coordinator' ? 'selected' : '' }}>CLMD Reading Coordinator</option>
                                        <option value="division_coordinator" {{ old('role', $user->role) == 'division_coordinator' ? 'selected' : '' }}>Division Reading Coordinator</option>
                                        <option value="district_coordinator" {{ old('role', $user->role) == 'district_coordinator' ? 'selected' : '' }}>District Reading Coordinator</option>
                                        <option value="school_coordinator" {{ old('role', $user->role) == 'school_coordinator' ? 'selected' : '' }}>School Reading Coordinator</option>
                                        <option value="teacher" {{ old('role', $user->role) == 'teacher' ? 'selected' : '' }}>Teacher</option>
                                    </select>
                                    @error('role')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-1"></i>New Password
                                    </label>
                                    <input type="password" 
                                           class="form-control @error('password') is-invalid @enderror" 
                                           id="password" 
                                           name="password"
                                           placeholder="Leave blank to keep current password">
                                    @error('password')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                    <small class="form-text text-muted">Leave blank to keep the current password</small>
                                </div>
                            </div>
                        </div>

                        <!-- Location Fields -->
                        <div id="location-fields" style="display: none;">
                            <!-- Division Selection -->
                            <div class="mb-3" id="division-field" style="display: none;">
                                <label for="division_id" class="form-label">
                                    <i class="fas fa-map-marker-alt me-1"></i>Division
                                </label>
                                <select class="form-select @error('division_id') is-invalid @enderror" 
                                        id="division_id" 
                                        name="division_id">
                                    <option value="">Select Division</option>
                                    @foreach(\App\Models\Division::orderBy('name')->get() as $division)
                                        <option value="{{ $division->id }}" {{ old('division_id', $user->division_id) == $division->id ? 'selected' : '' }}>
                                            {{ $division->name }}
                                        </option>
                                    @endforeach
                                </select>
                                @error('division_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- District Selection -->
                            <div class="mb-3" id="district-field" style="display: none;">
                                <label for="district_id" class="form-label">
                                    <i class="fas fa-map-marker-alt me-1"></i>District
                                </label>
                                <select class="form-select @error('district_id') is-invalid @enderror" 
                                        id="district_id" 
                                        name="district_id">
                                    <option value="">Select District</option>
                                </select>
                                @error('district_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <!-- School Selection -->
                            <div class="mb-3" id="school-field" style="display: none;">
                                <label for="school_id" class="form-label">
                                    <i class="fas fa-school me-1"></i>School
                                </label>
                                <select class="form-select @error('school_id') is-invalid @enderror" 
                                        id="school_id" 
                                        name="school_id">
                                    <option value="">Select School</option>
                                </select>
                                @error('school_id')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>
                        </div>



                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="{{ route('users.index') }}" class="btn btn-outline-secondary me-md-2">
                        <i class="fas fa-times me-2"></i>Cancel
                    </a>
                    <button type="submit" class="btn btn-primary btn-custom">
                        <i class="fas fa-save me-2"></i>Update User
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const roleSelect = document.getElementById('role');
    const locationFields = document.getElementById('location-fields');
    const divisionField = document.getElementById('division-field');
    const districtField = document.getElementById('district-field');
    const schoolField = document.getElementById('school-field');
    
    const divisionSelect = document.getElementById('division_id');
    const districtSelect = document.getElementById('district_id');
    const schoolSelect = document.getElementById('school_id');

    // Check if all elements are found
    if (!roleSelect || !locationFields) {
        console.error('Required elements not found');
        return;
    }

    // Role-based field visibility rules (simplified - no region needed)
    const roleRules = {
        'teacher': {
            show: ['division', 'district', 'school'],
            required: ['division', 'district', 'school']
        },
        'school_coordinator': {
            show: ['division', 'district', 'school'],
            required: ['division', 'district', 'school']
        },
        'district_coordinator': {
            show: ['division', 'district'],
            required: ['division', 'district']
        },
        'division_coordinator': {
            show: ['division'],
            required: ['division']
        },
        'clmd_coordinator': {
            show: [], // No location fields needed for CLMD coordinators
            required: []
        }
    };

    // Show/hide location fields based on role
    function toggleLocationFields() {
        const role = roleSelect.value;
        
        // Hide all location fields first
        locationFields.style.display = 'none';
        if (divisionField) divisionField.style.display = 'none';
        if (districtField) districtField.style.display = 'none';
        if (schoolField) schoolField.style.display = 'none';
        
        // Clear all selections
        if (divisionSelect) divisionSelect.value = '';
        if (districtSelect) districtSelect.value = '';
        if (schoolSelect) schoolSelect.value = '';
        
        if (roleRules[role] && roleRules[role].show.length > 0) {
            locationFields.style.display = 'block';
            const rules = roleRules[role];
            
            // Show required fields
            rules.show.forEach(field => {
                const fieldElement = document.getElementById(field + '-field');
                if (fieldElement) {
                    fieldElement.style.display = 'block';
                }
            });
        }
    }

    // No need for loadDivisions function since divisions are pre-loaded

    // Load districts when division changes
    function loadDistricts(divisionId) {
        districtSelect.innerHTML = '<option value="">Select District</option>';
        schoolSelect.innerHTML = '<option value="">Select School</option>';
        
        if (divisionId) {
            fetch(`/api/districts/${divisionId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(district => {
                        const option = document.createElement('option');
                        option.value = district.id;
                        option.textContent = district.name;
                        districtSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error loading districts:', error));
        }
    }

    // Load schools when district changes
    function loadSchools(districtId) {
        schoolSelect.innerHTML = '<option value="">Select School</option>';
        
        if (districtId) {
            fetch(`/api/schools/${districtId}`)
                .then(response => response.json())
                .then(data => {
                    data.forEach(school => {
                        const option = document.createElement('option');
                        option.value = school.id;
                        option.textContent = school.name;
                        schoolSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error loading schools:', error));
        }
    }

    // Event listeners
    roleSelect.addEventListener('change', toggleLocationFields);
    divisionSelect.addEventListener('change', function() {
        loadDistricts(this.value);
    });
    districtSelect.addEventListener('change', function() {
        loadSchools(this.value);
    });

    // Initialize on page load
    toggleLocationFields();
    
    // Load existing data
    const currentDivisionId = '{{ old('division_id', $user->division_id) }}';
    const currentDistrictId = '{{ old('district_id', $user->district_id) }}';
    const currentSchoolId = '{{ old('school_id', $user->school_id) }}';
    
    if (currentDivisionId) {
        divisionSelect.value = currentDivisionId;
        loadDistricts(currentDivisionId);
        setTimeout(() => {
            if (currentDistrictId) {
                districtSelect.value = currentDistrictId;
                loadSchools(currentDistrictId);
                setTimeout(() => {
                    if (currentSchoolId) {
                        schoolSelect.value = currentSchoolId;
                    }
                }, 100);
            }
        }, 100);
    }
});
</script>
@endpush
