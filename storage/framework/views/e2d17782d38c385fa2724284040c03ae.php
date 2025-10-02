<?php if($paginator->hasPages()): ?>
    <div class="pagination-container mt-4">
        
        <div class="results-info text-center mb-3">
            <small class="text-muted">
                Showing <strong><?php echo e($paginator->firstItem()); ?></strong> to <strong><?php echo e($paginator->lastItem()); ?></strong> 
                of <strong><?php echo e($paginator->total()); ?></strong> results
                <?php if($paginator->hasPages()): ?>
                    <span class="ms-2 badge bg-primary">Page <?php echo e($paginator->currentPage()); ?> of <?php echo e($paginator->lastPage()); ?></span>
                <?php endif; ?>
            </small>
        </div>

        
        <nav class="pagination-nav">
            <ul class="pagination justify-content-center mb-0">
                
                <?php if($paginator->onFirstPage()): ?>
                    <li class="page-item disabled">
                        <span class="page-link">
                            <i class="fas fa-chevron-left me-1"></i>Previous
                        </span>
                    </li>
                <?php else: ?>
                    <li class="page-item">
                        <a class="page-link" href="<?php echo e($paginator->previousPageUrl()); ?>" rel="prev">
                            <i class="fas fa-chevron-left me-1"></i>Previous
                        </a>
                    </li>
                <?php endif; ?>

                
                <?php $__currentLoopData = $elements; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $element): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                    
                    <?php if(is_string($element)): ?>
                        <li class="page-item disabled">
                            <span class="page-link"><?php echo e($element); ?></span>
                        </li>
                    <?php endif; ?>

                    
                    <?php if(is_array($element)): ?>
                        <?php $__currentLoopData = $element; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $page => $url): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                            <?php if($page == $paginator->currentPage()): ?>
                                <li class="page-item active">
                                    <span class="page-link"><?php echo e($page); ?></span>
                                </li>
                            <?php else: ?>
                                <li class="page-item">
                                    <a class="page-link" href="<?php echo e($url); ?>"><?php echo e($page); ?></a>
                                </li>
                            <?php endif; ?>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                    <?php endif; ?>
                <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>

                
                <?php if($paginator->hasMorePages()): ?>
                    <li class="page-item">
                        <a class="page-link" href="<?php echo e($paginator->nextPageUrl()); ?>" rel="next">
                            Next<i class="fas fa-chevron-right ms-1"></i>
                        </a>
                    </li>
                <?php else: ?>
                    <li class="page-item disabled">
                        <span class="page-link">
                            Next<i class="fas fa-chevron-right ms-1"></i>
                        </span>
                    </li>
                <?php endif; ?>
            </ul>
        </nav>
    </div>

    <style>
        .pagination-container {
            background: #f8f9fa;
            border: 1px solid #e9ecef;
            border-radius: 8px;
            padding: 1rem;
            margin-top: 1.5rem;
        }

        .results-info {
            background: #fff;
            border: 1px solid #dee2e6;
            border-radius: 6px;
            padding: 0.75rem;
            margin-bottom: 1rem;
        }

        .results-info .badge {
            font-size: 0.75rem;
            padding: 0.25rem 0.5rem;
        }

        .pagination-nav .pagination {
            margin: 0;
            border-radius: 6px;
            overflow: hidden;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.1);
        }

        .pagination-nav .page-item {
            margin: 0;
        }

        .pagination-nav .page-link {
            color: #495057;
            background-color: #fff;
            border: 1px solid #dee2e6;
            padding: 0.75rem 1rem;
            font-weight: 500;
            transition: all 0.2s ease-in-out;
            display: flex;
            align-items: center;
            justify-content: center;
            min-width: 50px;
            text-decoration: none;
        }

        .pagination-nav .page-link:hover {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
            transform: translateY(-1px);
        }

        .pagination-nav .page-item.active .page-link {
            color: #fff;
            background-color: #0d6efd;
            border-color: #0d6efd;
            font-weight: 600;
        }

        .pagination-nav .page-item.disabled .page-link {
            color: #6c757d;
            background-color: #f8f9fa;
            border-color: #dee2e6;
            opacity: 0.6;
            cursor: not-allowed;
        }

        .pagination-nav .page-item:first-child .page-link {
            border-top-left-radius: 6px;
            border-bottom-left-radius: 6px;
        }

        .pagination-nav .page-item:last-child .page-link {
            border-top-right-radius: 6px;
            border-bottom-right-radius: 6px;
        }

        /* Remove borders between adjacent page items */
        .pagination-nav .page-item:not(:first-child) .page-link {
            border-left: none;
        }

        @media (max-width: 576px) {
            .pagination-container {
                padding: 0.75rem;
            }
            
            .pagination-nav .page-link {
                padding: 0.5rem 0.75rem;
                min-width: 45px;
                font-size: 0.875rem;
            }
            
            .results-info {
                padding: 0.5rem;
            }
        }
    </style>
<?php endif; ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/vendor/pagination/bootstrap-5.blade.php ENDPATH**/ ?>