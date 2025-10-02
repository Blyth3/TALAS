

<?php $__env->startSection('title', 'TALAS - User Details'); ?>

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-8 col-lg-6">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h2 class="mb-0">
                    <i class="fas fa-user text-primary me-2"></i>User Details
                </h2>
                <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary">
                    <i class="fas fa-arrow-left me-2"></i>Back to Users
                </a>
            </div>

            <div class="row">
                <div class="col-md-4 text-center mb-4">
                    <div class="avatar-large mx-auto mb-3">
                        <?php echo e(strtoupper(substr($user->name, 0, 1))); ?>

                    </div>
                    <h4><?php echo e($user->name); ?></h4>
                    <?php if($user->id === auth()->id()): ?>
                        <span class="badge bg-primary">Your Account</span>
                    <?php endif; ?>
                </div>
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-body">
                            <h5 class="card-title">
                                <i class="fas fa-info-circle me-2"></i>Account Information
                            </h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td><strong>User ID:</strong></td>
                                    <td><span class="badge bg-info"><?php echo e($user->userid); ?></span></td>
                                </tr>
                                <tr>
                                    <td><strong>Name:</strong></td>
                                    <td><?php echo e($user->name); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Email:</strong></td>
                                    <td><?php echo e($user->email); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Role:</strong></td>
                                    <td>
                                        <?php if($user->role === 'admin'): ?>
                                            <span class="badge bg-danger">
                                                <i class="fas fa-crown me-1"></i>Admin
                                            </span>
                                        <?php elseif($user->role === 'teacher'): ?>
                                            <span class="badge bg-primary">
                                                <i class="fas fa-chalkboard-teacher me-1"></i>Teacher
                                            </span>
                                        <?php elseif($user->role === 'school_coordinator'): ?>
                                            <span class="badge bg-success">
                                                <i class="fas fa-book-reader me-1"></i>School Reading Coordinator
                                            </span>
                                        <?php elseif($user->role === 'district_coordinator'): ?>
                                            <span class="badge bg-info">
                                                <i class="fas fa-map-marker-alt me-1"></i>District Reading Coordinator
                                            </span>
                                        <?php elseif($user->role === 'division_coordinator'): ?>
                                            <span class="badge bg-warning">
                                                <i class="fas fa-building me-1"></i>Division Reading Coordinator
                                            </span>
                                        <?php elseif($user->role === 'clmd_coordinator'): ?>
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-globe me-1"></i>CLMD Reading Coordinator
                                            </span>
                                        <?php endif; ?>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Office:</strong></td>
                                    <td><?php echo e($user->office ?? 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Created:</strong></td>
                                    <td><?php echo e($user->created_at ? $user->created_at->format('F d, Y \a\t H:i') : 'N/A'); ?></td>
                                </tr>
                                <tr>
                                    <td><strong>Last Updated:</strong></td>
                                    <td><?php echo e($user->updated_at ? $user->updated_at->format('F d, Y \a\t H:i') : 'N/A'); ?></td>
                                </tr>
                            </table>
                        </div>
                    </div>
                </div>
            </div>

            <div class="d-grid gap-2 d-md-flex justify-content-md-end mt-4">
                <a href="<?php echo e(route('users.index')); ?>" class="btn btn-outline-secondary me-md-2">
                    <i class="fas fa-list me-2"></i>Back to List
                </a>
                <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-warning me-md-2">
                    <i class="fas fa-edit me-2"></i>Edit User
                </a>
                <?php if($user->id !== auth()->id()): ?>
                <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>" class="d-inline">
                    <?php echo csrf_field(); ?>
                    <?php echo method_field('DELETE'); ?>
                    <button type="submit" class="btn btn-danger" 
                            onclick="return confirm('Are you sure you want to delete <?php echo e($user->name); ?>? This action cannot be undone.')">
                        <i class="fas fa-trash me-2"></i>Delete User
                    </button>
                </form>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<style>
.avatar-large {
    width: 80px;
    height: 80px;
    border-radius: 50%;
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: bold;
    font-size: 32px;
}
</style>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/admin/users/show.blade.php ENDPATH**/ ?>