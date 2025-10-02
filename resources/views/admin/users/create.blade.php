@extends('layouts.app')

@section('title', 'TALAS - Create New User')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-user-plus text-primary me-2"></i>Create New User
                </h2>
                <a href="{{ route('users.index') }}" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Users
                </a>
            </div>

            @if ($errors->any())
                <div class="alert alert-danger">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                    <ul class="mb-0">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form method="POST" action="{{ route('users.store') }}">
                @csrf
                

                <div class="mb-3">
                    <label for="name" class="form-label">
                        <i class="fas fa-user me-1"></i>Full Name
                    </label>
                    <input type="text" 
                           class="form-control @error('name') is-invalid @enderror" 
                           id="name" 
                           name="name" 
                           value="{{ old('name') }}" 
                           required
                           placeholder="Enter full name">
                    @error('name')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="email" class="form-label">
                        <i class="fas fa-envelope me-1"></i>Email Address
                    </label>
                    <input type="email" 
                           class="form-control @error('email') is-invalid @enderror" 
                           id="email" 
                           name="email" 
                           value="{{ old('email') }}" 
                           required
                           placeholder="Enter email address">
                    @error('email')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1"></i>Password
                    </label>
                    <input type="password" 
                           class="form-control @error('password') is-invalid @enderror" 
                           id="password" 
                           name="password" 
                           required
                           placeholder="Enter password (minimum 8 characters)">
                    @error('password')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                    <div class="form-text">Password must be at least 8 characters long.</div>
                </div>

                <div class="mb-3">
                    <label for="password_confirmation" class="form-label">
                        <i class="fas fa-lock me-1"></i>Confirm Password
                    </label>
                    <input type="password" 
                           class="form-control" 
                           id="password_confirmation" 
                           name="password_confirmation" 
                           required
                           placeholder="Confirm password">
                </div>

                <div class="mb-3">
                    <label for="role" class="form-label">
                        <i class="fas fa-user-tag me-1"></i>Role
                    </label>
                    <select class="form-select @error('role') is-invalid @enderror" 
                            id="role" 
                            name="role" 
                            required>
                        <option value="">Select Role</option>
                        <option value="teacher" {{ old('role') == 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="school_coordinator" {{ old('role') == 'school_coordinator' ? 'selected' : '' }}>School Reading Coordinator</option>
                        <option value="district_coordinator" {{ old('role') == 'district_coordinator' ? 'selected' : '' }}>District Reading Coordinator</option>
                        <option value="division_coordinator" {{ old('role') == 'division_coordinator' ? 'selected' : '' }}>Division Reading Coordinator</option>
                        <option value="clmd_coordinator" {{ old('role') == 'clmd_coordinator' ? 'selected' : '' }}>CLMD (Region) Reading Coordinator</option>
                    </select>
                    @error('role')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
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
                                <option value="{{ $division->id }}" {{ old('division_id') == $division->id ? 'selected' : '' }}>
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
                        <i class="fas fa-save me-2"></i>Create User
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
    
    // Load existing data if form has validation errors
    @if(old('division_id'))
        divisionSelect.value = '{{ old('division_id') }}';
        loadDistricts('{{ old('division_id') }}');
        setTimeout(() => {
            @if(old('district_id'))
                districtSelect.value = '{{ old('district_id') }}';
                loadSchools('{{ old('district_id') }}');
                setTimeout(() => {
                    @if(old('school_id'))
                        schoolSelect.value = '{{ old('school_id') }}';
                    @endif
                }, 100);
            @endif
        }, 100);
    @endif
});
</script>
@endpush
