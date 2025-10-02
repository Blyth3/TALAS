

<?php $__env->startSection('title', 'TALAS - Create New User'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-user-plus text-primary me-2"></i>Create New User
                </h2>
                <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Users
                </a>
            </div>

            <?php if($errors->any()): ?>
                <div class="alert alert-danger">
                    <h6><i class="fas fa-exclamation-triangle me-2"></i>Please fix the following errors:</h6>
                    <ul class="mb-0">
                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <li><?php echo e($error); ?></li>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </ul>
                </div>
            <?php endif; ?>

            <form method="POST" action="<?php echo e(route('users.store')); ?>">
                <?php echo csrf_field(); ?>
                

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
                           value="<?php echo e(old('name')); ?>" 
                           required
                           placeholder="Enter full name">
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
                           value="<?php echo e(old('email')); ?>" 
                           required
                           placeholder="Enter email address">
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

                <div class="mb-3">
                    <label for="password" class="form-label">
                        <i class="fas fa-lock me-1"></i>Password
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
                           required
                           placeholder="Enter password (minimum 8 characters)">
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
                        <option value="teacher" <?php echo e(old('role') == 'teacher' ? 'selected' : ''); ?>>Teacher</option>
                        <option value="school_coordinator" <?php echo e(old('role') == 'school_coordinator' ? 'selected' : ''); ?>>School Reading Coordinator</option>
                        <option value="district_coordinator" <?php echo e(old('role') == 'district_coordinator' ? 'selected' : ''); ?>>District Reading Coordinator</option>
                        <option value="division_coordinator" <?php echo e(old('role') == 'division_coordinator' ? 'selected' : ''); ?>>Division Reading Coordinator</option>
                        <option value="clmd_coordinator" <?php echo e(old('role') == 'clmd_coordinator' ? 'selected' : ''); ?>>CLMD (Region) Reading Coordinator</option>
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
                                <option value="<?php echo e($division->id); ?>" <?php echo e(old('division_id') == $division->id ? 'selected' : ''); ?>>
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
                        <i class="fas fa-save me-2"></i>Create User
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
    
    // Load existing data if form has validation errors
    <?php if(old('division_id')): ?>
        divisionSelect.value = '<?php echo e(old('division_id')); ?>';
        loadDistricts('<?php echo e(old('division_id')); ?>');
        setTimeout(() => {
            <?php if(old('district_id')): ?>
                districtSelect.value = '<?php echo e(old('district_id')); ?>';
                loadSchools('<?php echo e(old('district_id')); ?>');
                setTimeout(() => {
                    <?php if(old('school_id')): ?>
                        schoolSelect.value = '<?php echo e(old('school_id')); ?>';
                    <?php endif; ?>
                }, 100);
            <?php endif; ?>
        }, 100);
    <?php endif; ?>
});
</script>
<?php $__env->stopPush(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/admin/users/create.blade.php ENDPATH**/ ?>