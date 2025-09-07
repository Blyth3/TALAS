

<?php $__env->startSection('content'); ?>
<div class="container-fluid">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0">
            <i class="fas fa-book text-primary me-2"></i>Library Management
        </h2>
        <a href="<?php echo e(route('libraries.create')); ?>" class="btn btn-primary btn-custom">
            <i class="fas fa-plus me-2"></i>Upload New Material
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
            <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="table-container">
        <?php if($libraries->count() > 0): ?>
            <div class="table-responsive">
                <table class="table table-hover">
                    <thead class="table-dark">
                        <tr>
                            <th>Title</th>
                            <th>Category</th>
                            <th>Test Type</th>
                            <th>Grade Level</th>
                            <th>File Type</th>
                            <th>Status</th>
                            <th>Questions</th>
                            <th>Uploaded By</th>
                            <th>Date</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php $__currentLoopData = $libraries; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $library): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <div class="me-3">
                                        <?php if($library->file_type === 'application/pdf'): ?>
                                            <i class="fas fa-file-pdf text-danger fa-2x"></i>
                                        <?php elseif(str_contains($library->file_type, 'word')): ?>
                                            <i class="fas fa-file-word text-primary fa-2x"></i>
                                        <?php else: ?>
                                            <i class="fas fa-file-alt text-secondary fa-2x"></i>
                                        <?php endif; ?>
                                    </div>
                                    <div>
                                        <strong><?php echo e($library->title); ?></strong>
                                        <?php if($library->description): ?>
                                            <br><small class="text-muted"><?php echo e(Str::limit($library->description, 50)); ?></small>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <span class="badge bg-info"><?php echo e(ucfirst($library->category)); ?></span>
                            </td>
                            <td>
                                <span class="badge <?php echo e($library->test_type === 'pre-test' ? 'bg-warning' : 'bg-success'); ?>">
                                    <?php echo e(ucfirst($library->test_type)); ?>

                                </span>
                            </td>
                            <td>
                                <span class="badge bg-secondary">Grade <?php echo e($library->grade_level); ?></span>
                            </td>
                            <td>
                                <small class="text-muted"><?php echo e($library->file_type); ?></small>
                            </td>
                            <td>
                                <?php if($library->is_active): ?>
                                    <span class="badge bg-success">
                                        <i class="fas fa-check me-1"></i>Active
                                    </span>
                                <?php else: ?>
                                    <span class="badge bg-danger">
                                        <i class="fas fa-times me-1"></i>Inactive
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <span class="badge bg-warning"><?php echo e($library->questions_count); ?> Questions</span>
                            </td>
                            <td>
                                <small><?php echo e($library->uploader->name); ?></small>
                            </td>
                            <td>
                                <small><?php echo e($library->created_at->format('M d, Y')); ?></small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('libraries.show', $library)); ?>" class="btn btn-sm btn-outline-primary" title="View">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('libraries.download', $library)); ?>" class="btn btn-sm btn-outline-success" title="Download">
                                        <i class="fas fa-download"></i>
                                    </a>
                                    <a href="<?php echo e(route('libraries.edit', $library)); ?>" class="btn btn-sm btn-outline-warning" title="Edit">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <form method="POST" action="<?php echo e(route('libraries.destroy', $library)); ?>" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this material?')">
                                        <?php echo csrf_field(); ?>
                                        <?php echo method_field('DELETE'); ?>
                                        <button type="submit" class="btn btn-sm btn-outline-danger" title="Delete">
                                            <i class="fas fa-trash"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    </tbody>
                </table>
            </div>
            
            <div class="d-flex justify-content-center mt-4">
                <?php echo e($libraries->links()); ?>

            </div>
        <?php else: ?>
            <div class="text-center py-5">
                <i class="fas fa-book fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">No Materials Found</h4>
                <p class="text-muted">Start by uploading your first reading material.</p>
                <a href="<?php echo e(route('libraries.create')); ?>" class="btn btn-primary btn-custom">
                    <i class="fas fa-plus me-2"></i>Upload Material
                </a>
            </div>
        <?php endif; ?>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/admin/libraries/index.blade.php ENDPATH**/ ?>