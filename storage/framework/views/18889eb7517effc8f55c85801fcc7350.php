<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-chalkboard-teacher text-primary me-2"></i>My Classes
        </h2>
        <div class="d-flex align-items-center">
            <span class="badge bg-info me-3"><?php echo e($classes->total()); ?> Classes</span>
            <a href="<?php echo e(route('teacher.class.create')); ?>" class="btn btn-primary btn-custom">
                <i class="fas fa-plus me-2"></i>Add New Class
            </a>
        </div>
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

    <!-- Simple Filter Bar -->
    <div class="row mb-4">
        <div class="col-12">
            <form method="GET" action="<?php echo e(route('teacher.classes')); ?>" id="filterForm">
                <div class="row g-2">
                    <!-- Search Input -->
                    <div class="col-md-6">
                        <input type="text" 
                               class="form-control" 
                               id="search" 
                               name="search" 
                               value="<?php echo e(request('search')); ?>"
                               placeholder="Search classes...">
                    </div>
                    
                    <!-- Grade Filter -->
                    <div class="col-md-2">
                        <select class="form-select" id="grade_level" name="grade_level">
                            <option value="">All Grades</option>
                            <?php $__currentLoopData = $gradeLevels; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $grade): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <option value="<?php echo e($grade); ?>" <?php echo e(request('grade_level') == $grade ? 'selected' : ''); ?>>
                                    Grade <?php echo e($grade); ?>

                                </option>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </select>
                    </div>
                    
                    <!-- Status Filter -->
                    <div class="col-md-2">
                        <select class="form-select" id="status" name="status">
                            <option value="">Active Classes</option>
                            <option value="active" <?php echo e(request('status') == 'active' ? 'selected' : ''); ?>>Active Only</option>
                            <option value="inactive" <?php echo e(request('status') == 'inactive' ? 'selected' : ''); ?>>Inactive Only</option>
                            <option value="archived" <?php echo e(request('status') == 'archived' ? 'selected' : ''); ?>>Archived Classes</option>
                        </select>
                    </div>
                    
                    <!-- Actions -->
                    <div class="col-md-2">
                        <div class="d-flex gap-2">
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-search"></i>
                            </button>
                            <?php if(request()->hasAny(['search', 'grade_level', 'section', 'status'])): ?>
                                <a href="<?php echo e(route('teacher.classes')); ?>" class="btn btn-outline-secondary">
                                    <i class="fas fa-times"></i>
                                </a>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Simple Results Info -->
    <?php if(request()->hasAny(['search', 'grade_level', 'status'])): ?>
        <div class="alert alert-light mb-3">
            <i class="fas fa-info-circle me-2"></i>
            Showing <?php echo e($classes->count()); ?> of <?php echo e($classes->total()); ?> classes
            <?php if(request('search')): ?>
                matching "<?php echo e(request('search')); ?>"
            <?php endif; ?>
            <?php if(request('grade_level')): ?>
                in Grade <?php echo e(request('grade_level')); ?>

            <?php endif; ?>
            <?php if(request('status') == 'archived'): ?>
                (Archived classes)
            <?php elseif(request('status') == 'active'): ?>
                (Active classes only)
            <?php elseif(request('status') == 'inactive'): ?>
                (Inactive classes only)
            <?php endif; ?>
        </div>
    <?php endif; ?>

    <?php if($classes->count() > 0): ?>
        <div class="row">
            <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                <div class="col-md-6 col-lg-4 mb-4">
                    <div class="card h-100 shadow-sm <?php echo e($class->isArchived() ? 'border-warning' : ''); ?>">
                        <div class="card-header <?php echo e($class->isArchived() ? 'bg-warning text-dark' : 'bg-primary text-white'); ?>">
                            <h5 class="card-title mb-0">
                                <i class="fas <?php echo e($class->isArchived() ? 'fa-archive' : 'fa-chalkboard'); ?> me-2"></i><?php echo e($class->name); ?>

                                <?php if($class->isArchived()): ?>
                                    <span class="badge bg-dark ms-2">Archived</span>
                                <?php endif; ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <div class="row mb-3">
                                <div class="col-6">
                                    <small class="text-muted">Grade Level</small>
                                    <div class="fw-bold"><?php echo e($class->grade_level); ?></div>
                                </div>
                                <div class="col-6">
                                    <small class="text-muted">Section</small>
                                    <div class="fw-bold"><?php echo e($class->section); ?></div>
                                </div>
                            </div>
                            
                            <?php if($class->description): ?>
                                <p class="card-text text-muted small"><?php echo e(Str::limit($class->description, 100)); ?></p>
                            <?php endif; ?>
                            
                            <div class="d-flex justify-content-between align-items-center">
                                <span class="badge bg-success">
                                    <i class="fas fa-users me-1"></i><?php echo e($class->students_count); ?> Students
                                </span>
                                <small class="text-muted">
                                    Created <?php echo e($class->created_at->diffForHumans()); ?>

                                </small>
                            </div>
                        </div>
                        <div class="card-footer bg-light">
                            <div class="d-flex justify-content-between">
                                <a href="<?php echo e(route('teacher.class.students', $class)); ?>" 
                                   class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-users me-1"></i>View Students
                                </a>
                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" 
                                            type="button" data-bs-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <ul class="dropdown-menu">
                                        <?php if(!$class->isArchived()): ?>
                                            <li>
                                                <a class="dropdown-item" href="<?php echo e(route('teacher.class.students', $class)); ?>">
                                                    <i class="fas fa-users me-2"></i>Manage Students
                                                </a>
                                            </li>
                                            <li>
                                                <a class="dropdown-item" href="<?php echo e(route('teacher.class.students', $class)); ?>?action=add">
                                                    <i class="fas fa-user-plus me-2"></i>Add Student
                                                </a>
                                            </li>
                                            <li><hr class="dropdown-divider"></li>
                                            <li>
                                                <button type="button" 
                                                        class="dropdown-item text-warning" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#archiveClassModal<?php echo e($class->id); ?>">
                                                    <i class="fas fa-archive me-2"></i>Archive Class
                                                </button>
                                            </li>
                                        <?php else: ?>
                                            <li>
                                                <button type="button" 
                                                        class="dropdown-item text-success" 
                                                        data-bs-toggle="modal" 
                                                        data-bs-target="#unarchiveClassModal<?php echo e($class->id); ?>">
                                                    <i class="fas fa-box-open me-2"></i>Unarchive Class
                                                </button>
                                            </li>
                                        <?php endif; ?>
                                        <li><hr class="dropdown-divider"></li>
                                        <li>
                                            <button type="button" 
                                                    class="dropdown-item text-danger" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#deleteClassModal<?php echo e($class->id); ?>">
                                                <i class="fas fa-trash me-2"></i>Delete Class
                                            </button>
                                        </li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
        </div>

        <!-- Delete Confirmation Modals -->
        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <div class="modal fade" id="deleteClassModal<?php echo e($class->id); ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-exclamation-triangle text-warning me-2"></i>Confirm Class Deletion
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to delete the class <strong>"<?php echo e($class->name); ?>"</strong>?</p>
                        <div class="alert alert-warning">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Important:</strong> This action cannot be undone. The class must be empty (no students) to be deleted.
                        </div>
                        <?php if($class->students_count > 0): ?>
                            <div class="alert alert-danger">
                                <i class="fas fa-exclamation-circle me-2"></i>
                                <strong>Cannot Delete:</strong> This class has <?php echo e($class->students_count); ?> student(s). Please remove all students first.
                            </div>
                        <?php endif; ?>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <?php if($class->students_count == 0): ?>
                            <form action="<?php echo e(route('teacher.class.delete', $class)); ?>" method="POST" class="d-inline">
                                <?php echo csrf_field(); ?>
                                <?php echo method_field('DELETE'); ?>
                                <button type="submit" class="btn btn-danger">
                                    <i class="fas fa-trash me-2"></i>Delete Class
                                </button>
                            </form>
                        <?php else: ?>
                            <button type="button" class="btn btn-danger" disabled>
                                <i class="fas fa-lock me-2"></i>Cannot Delete
                            </button>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <!-- Archive Confirmation Modals -->
        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if(!$class->isArchived()): ?>
        <div class="modal fade" id="archiveClassModal<?php echo e($class->id); ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-archive text-warning me-2"></i>Confirm Class Archive
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to archive the class <strong>"<?php echo e($class->name); ?>"</strong>?</p>
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            <strong>Note:</strong> Archived classes will be hidden from the main view but can be restored later. Students and assessment data will be preserved.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form action="<?php echo e(route('teacher.class.archive', $class)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-warning">
                                <i class="fas fa-archive me-2"></i>Archive Class
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <!-- Unarchive Confirmation Modals -->
        <?php $__currentLoopData = $classes; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $class): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
        <?php if($class->isArchived()): ?>
        <div class="modal fade" id="unarchiveClassModal<?php echo e($class->id); ?>" tabindex="-1">
            <div class="modal-dialog">
                <div class="modal-content">
                    <div class="modal-header">
                        <h5 class="modal-title">
                            <i class="fas fa-box-open text-success me-2"></i>Confirm Class Unarchive
                        </h5>
                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                    </div>
                    <div class="modal-body">
                        <p>Are you sure you want to unarchive the class <strong>"<?php echo e($class->name); ?>"</strong>?</p>
                        <div class="alert alert-success">
                            <i class="fas fa-check-circle me-2"></i>
                            <strong>Note:</strong> The class will be restored to active status and will appear in your main class list.
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <form action="<?php echo e(route('teacher.class.unarchive', $class)); ?>" method="POST" class="d-inline">
                            <?php echo csrf_field(); ?>
                            <button type="submit" class="btn btn-success">
                                <i class="fas fa-box-open me-2"></i>Unarchive Class
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>
        <?php endif; ?>
        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

        <!-- Pagination -->
        <div class="d-flex justify-content-center mt-4">
            <?php echo e($classes->links()); ?>

        </div>
    <?php else: ?>
        <div class="text-center py-5">
            <div class="mb-4">
                <?php if(request('status') == 'archived'): ?>
                    <i class="fas fa-archive text-muted" style="font-size: 4rem;"></i>
                <?php else: ?>
                    <i class="fas fa-chalkboard-teacher text-muted" style="font-size: 4rem;"></i>
                <?php endif; ?>
            </div>
            <?php if(request('status') == 'archived'): ?>
                <h4 class="text-muted mb-3">No Archived Classes</h4>
                <p class="text-muted mb-4">You don't have any archived classes yet.</p>
                <a href="<?php echo e(route('teacher.classes')); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-arrow-left me-2"></i>View Active Classes
                </a>
            <?php else: ?>
                <h4 class="text-muted mb-3">No Classes Yet</h4>
                <p class="text-muted mb-4">Start by creating your first class to manage students and conduct assessments.</p>
                <a href="<?php echo e(route('teacher.class.create')); ?>" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus me-2"></i>Create Your First Class
                </a>
            <?php endif; ?>
        </div>
    <?php endif; ?>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filterForm = document.getElementById('filterForm');
    const searchInput = document.getElementById('search');
    const gradeSelect = document.getElementById('grade_level');
    const statusSelect = document.getElementById('status');
    
    // Auto-submit when grade level changes
    if (gradeSelect) {
        gradeSelect.addEventListener('change', function() {
            filterForm.submit();
        });
    }
    
    // Auto-submit when status changes
    if (statusSelect) {
        statusSelect.addEventListener('change', function() {
            filterForm.submit();
        });
    }
    
    // Search with Enter key
    if (searchInput) {
        searchInput.addEventListener('keypress', function(e) {
            if (e.key === 'Enter') {
                filterForm.submit();
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>
<?php $__env->stopSection(); ?>


<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/teacher/classes.blade.php ENDPATH**/ ?>