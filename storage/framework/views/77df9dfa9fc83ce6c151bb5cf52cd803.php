

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-users text-primary me-2"></i>Select Class & Student
        </h2>
        <a href="<?php echo e(route('teacher.materials')); ?>" class="btn btn-outline-secondary btn-custom">
            <i class="fas fa-arrow-left me-2"></i>Back to Materials
        </a>
    </div>

    <!-- Material Info -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-book me-2"></i>Assessment Material
                    </h5>
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Title:</strong> <?php echo e($library->title); ?></p>
                            <p><strong>Category:</strong> 
                                <span class="badge bg-info"><?php echo e(ucfirst($library->category)); ?></span>
                            </p>
                            <p><strong>Test Type:</strong> 
                                <span class="badge <?php echo e($library->test_type === 'pre-test' ? 'bg-warning' : 'bg-success'); ?>">
                                    <?php echo e(ucfirst($library->test_type)); ?>

                                </span>
                            </p>
                        </div>
                        <div class="col-md-6">
                            <p><strong>Grade Level:</strong> <?php echo e($library->grade_level); ?></p>
                            <p><strong>Time Limit:</strong> <?php echo e($library->time_limit_minutes); ?> minutes</p>
                            <p><strong>Questions:</strong> 
                                <span class="badge bg-primary"><?php echo e($library->questions->count()); ?> questions</span>
                            </p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <?php if($classes->isEmpty()): ?>
        <div class="row">
            <div class="col-12">
                <div class="alert alert-warning" role="alert">
                    <i class="fas fa-exclamation-triangle me-2"></i>
                    <strong>No Classes Found!</strong> You don't have any classes assigned to you. 
                    Please contact your administrator to assign classes.
                </div>
            </div>
        </div>
    <?php else: ?>
        <form action="<?php echo e(route('teacher.assessment', $library)); ?>" method="GET" id="selectionForm">
            <div class="row">
                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-chalkboard-teacher me-2"></i>Select Class
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="class_room_id" class="form-label">Choose Class <span class="text-danger">*</span></label>
                                <select class="form-select <?php $__errorArgs = ['class_room_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="class_room_id" name="class_room_id" required>
                                    <option value="">Select a class...</option>
                                    <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                        <option value="<?php echo e($class->id); ?>" 
                                                data-grade="<?php echo e($class->grade_level); ?>"
                                                <?php echo e(old('class_room_id') == $class->id ? 'selected' : ''); ?>>
                                            <?php echo e($class->name); ?> - Grade <?php echo e($class->grade_level); ?> (<?php echo e($class->section); ?>)
                                        </option>
                                    <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                </select>
                                <?php $__errorArgs = ['class_room_id'];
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
                </div>

                <div class="col-md-6">
                    <div class="card">
                        <div class="card-header">
                            <h5 class="mb-0">
                                <i class="fas fa-user-graduate me-2"></i>Select Student
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="mb-3">
                                <label for="student_id" class="form-label">Choose Student <span class="text-danger">*</span></label>
                                <select class="form-select <?php $__errorArgs = ['student_id'];
$__bag = $errors->getBag($__errorArgs[1] ?? 'default');
if ($__bag->has($__errorArgs[0])) :
if (isset($message)) { $__messageOriginal = $message; }
$message = $__bag->first($__errorArgs[0]); ?> is-invalid <?php unset($message);
if (isset($__messageOriginal)) { $message = $__messageOriginal; }
endif;
unset($__errorArgs, $__bag); ?>" 
                                        id="student_id" name="student_id" required disabled>
                                    <option value="">First select a class...</option>
                                </select>
                                <?php $__errorArgs = ['student_id'];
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
                </div>
            </div>

            <div class="row mt-4">
                <div class="col-12">
                    <div class="d-grid gap-2 d-md-flex justify-content-md-end">
                        <a href="<?php echo e(route('teacher.materials')); ?>" class="btn btn-outline-secondary btn-lg me-2">
                            <i class="fas fa-times me-2"></i>Cancel
                        </a>
                        <button type="submit" class="btn btn-primary btn-lg" id="startAssessmentBtn" disabled>
                            <i class="fas fa-play me-2"></i>Start Assessment
                        </button>
                    </div>
                </div>
            </div>
        </form>
    <?php endif; ?>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('class_room_id');
    const studentSelect = document.getElementById('student_id');
    const startBtn = document.getElementById('startAssessmentBtn');
    
    // Store students data
    const studentsData = <?php echo json_encode($classes->mapWithKeys(function($class) {
        return [$class->id => $class->students->map(function($student) {
            return [
                'id' => $student->id, 'name' => $student->full_name, 'student_id' => $student->student_id
            ];
        })];
    })) ?>;

    classSelect.addEventListener('change', function() {
        const classId = this.value;
        studentSelect.innerHTML = '<option value="">Select a student...</option>';
        studentSelect.disabled = true;
        startBtn.disabled = true;

        if (classId && studentsData[classId]) {
            studentsData[classId].forEach(function(student) {
                const option = document.createElement('option');
                option.value = student.id;
                option.textContent = `${student.name} (${student.student_id})`;
                studentSelect.appendChild(option);
            });
            studentSelect.disabled = false;
        }
    });

    studentSelect.addEventListener('change', function() {
        startBtn.disabled = !this.value;
    });

    // Form validation
    document.getElementById('selectionForm').addEventListener('submit', function(e) {
        const classId = classSelect.value;
        const studentId = studentSelect.value;
        
        if (!classId || !studentId) {
            e.preventDefault();
            alert('Please select both a class and a student before starting the assessment.');
            return false;
        }
    });
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/select-class-students.blade.php ENDPATH**/ ?>