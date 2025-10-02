

<?php $__env->startSection('title', 'Edit User - TALAS'); ?>

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-user-edit text-primary me-2"></i>Edit User
        </h2>
        <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary">
            <i class="fas fa-arrow-left me-2"></i>Back to Users
        </a>
    </div>

    <?php if(session('success')): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle me-2"></i><?php echo e(session('success')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <?php if(session('error')): ?>
        <div class="alert alert-danger alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">
                        <i class="fas fa-user-edit me-2"></i>User Information
                    </h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo e(route('users.update', $user)); ?>" method="POST">
                        <?php echo csrf_field(); ?>
                        <?php echo method_field('PUT'); ?>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="name" class="form-label">
                                        <i class="fas fa-user me-1"></i>Full Name
                                    </label>
                                    <input type="text" 
                                           class="form-control <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="name" 
                                           name="name" 
                                           value="<?php echo e(old('name', $user->name)); ?>"
                                           required>
                                    <?php $__errorArgs = ['name'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="email" class="form-label">
                                        <i class="fas fa-envelope me-1"></i>Email Address
                                    </label>
                                    <input type="email" 
                                           class="form-control <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="email" 
                                           name="email" 
                                           value="<?php echo e(old('email', $user->email)); ?>"
                                           required>
                                    <?php $__errorArgs = ['email'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="role" class="form-label">
                                        <i class="fas fa-user-tag me-1"></i>Role
                                    </label>
                                    <select class="form-select <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                            id="role" 
                                            name="role" 
                                            required>
                                        <option value="">Select Role</option>
                                        <option value="admin" <?php echo e(old('role', $user->role) == 'admin' ? 'selected' : ''); ?>>Administrator</option>
                                        <option value="clmd_coordinator" <?php echo e(old('role', $user->role) == 'clmd_coordinator' ? 'selected' : ''); ?>>CLMD Reading Coordinator</option>
                                        <option value="division_coordinator" <?php echo e(old('role', $user->role) == 'division_coordinator' ? 'selected' : ''); ?>>Division Reading Coordinator</option>
                                        <option value="district_coordinator" <?php echo e(old('role', $user->role) == 'district_coordinator' ? 'selected' : ''); ?>>District Reading Coordinator</option>
                                        <option value="school_coordinator" <?php echo e(old('role', $user->role) == 'school_coordinator' ? 'selected' : ''); ?>>School Reading Coordinator</option>
                                        <option value="teacher" <?php echo e(old('role', $user->role) == 'teacher' ? 'selected' : ''); ?>>Teacher</option>
                                    </select>
                                    <?php $__errorArgs = ['role'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                                </div>
                            </div>

                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="password" class="form-label">
                                        <i class="fas fa-lock me-1"></i>New Password
                                    </label>
                                    <input type="password" 
                                           class="form-control <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                           id="password" 
                                           name="password"
                                           placeholder="Leave blank to keep current password">
                                    <?php $__errorArgs = ['password'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                        <div class="invalid-feedback"><?php echo e($message); ?></div>
                                    <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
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
                                <select class="form-select <?php $__errorArgs = ['division_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="division_id" 
                                        name="division_id">
                                    <option value="">Select Division</option>
                                    <?php $__currentLoopData = \App\Models\Division::orderBy('name')->get(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $division): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($division->id); ?>" <?php echo e(old('division_id', $user->division_id) == $division->id ? 'selected' : ''); ?>>
                                            <?php echo e($division->name); ?>

                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['division_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- District Selection -->
                            <div class="mb-3" id="district-field" style="display: none;">
                                <label for="district_id" class="form-label">
                                    <i class="fas fa-map-marker-alt me-1"></i>District
                                </label>
                                <select class="form-select <?php $__errorArgs = ['district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="district_id" 
                                        name="district_id">
                                    <option value="">Select District</option>
                                </select>
                                <?php $__errorArgs = ['district_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>

                            <!-- School Selection -->
                            <div class="mb-3" id="school-field" style="display: none;">
                                <label for="school_id" class="form-label">
                                    <i class="fas fa-school me-1"></i>School
                                </label>
                                <select class="form-select <?php $__errorArgs = ['school_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="school_id" 
                                        name="school_id">
                                    <option value="">Select School</option>
                                </select>
                                <?php $__errorArgs = ['school_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?>
                                    <div class="invalid-feedback"><?php echo e($message); ?></div>
                                <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>
                            </div>
                        </div>



                <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                    <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary me-md-2">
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
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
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
    const currentDivisionId = '<?php echo e(old('division_id', $user->division_id)); ?>';
    const currentDistrictId = '<?php echo e(old('district_id', $user->district_id)); ?>';
    const currentSchoolId = '<?php echo e(old('school_id', $user->school_id)); ?>';
    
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
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/admin/users/edit.blade.php ENDPATH**/ ?>