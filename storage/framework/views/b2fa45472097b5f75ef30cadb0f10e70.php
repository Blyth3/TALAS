

<?php $__env->startSection('title', 'TALAS - User Management'); ?>

<?php
use Illuminate\Support\Facades\Storage;
?>

<?php $__env->startSection('content'); ?>
<div class="row">
    <div class="col-12">
        <div class="content-card">
            <div class="d-flex justify-content-between align-items-center mb-5">
                <div>
                    <h2 class="mb-2">
                        <i class="fas fa-users text-primary me-3"></i>User Management
                    </h2>
                    <p class="text-muted mb-0">Manage system users, roles, and permissions</p>
                </div>
                <div class="d-flex align-items-center gap-3">
                    <div class="text-end">
                        <div class="fs-4 fw-bold text-primary"><?php echo e($users->total()); ?></div>
                        <small class="text-muted">Total Users</small>
                    </div>
                    <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary btn-custom">
                        <i class="fas fa-plus me-2"></i>Add New User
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
                    <i class="fas fa-exclamation-circle me-2"></i><?php echo e(session('error')); ?>

                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            <?php endif; ?>

            <!-- Enhanced Search and Filter -->
            <div class="row mb-5">
                <div class="col-md-8">
                    <div class="content-card">
                        <div class="mb-3">
                            <h6 class="mb-3">
                                <i class="fas fa-search me-2 text-primary"></i>Search & Filter Users
                            </h6>
                            <div class="row g-2 align-items-center">
                                <div class="col-md-6">
                                    <div class="input-group" style="height: 38px;">
                                        <span class="input-group-text bg-light border-end-0" style="height: 38px;">
                                            <i class="fas fa-search text-muted"></i>
                                        </span>
                                        <input type="text" class="form-control border-start-0" id="searchInput" placeholder="Search by name or email..." style="height: 38px;">
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <select class="form-select" id="roleFilter" style="height: 38px;">
                                        <option value="">All Roles</option>
                                        <option value="clmd_coordinator">CLMD Coordinators</option>
                                        <option value="teacher">Teachers</option>
                                        <option value="school_coordinator">School Reading Coordinators</option>
                                        <option value="district_coordinator">District Reading Coordinators</option>
                                        <option value="division_coordinator">Division Reading Coordinators</option>
                                    </select>
                                </div>
                                <div class="col-md-2">
                                    <button class="btn btn-outline-secondary w-100" id="clearFilters" style="height: 38px;">
                                        <i class="fas fa-times me-1"></i>Clear
                                    </button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="content-card h-100">
                        <h6 class="mb-3">
                            <i class="fas fa-chart-pie me-2 text-primary"></i>User Statistics
                        </h6>
                        <div class="row g-2">
                            <div class="col-4">
                                <div class="text-center p-2 bg-light rounded">
                                    <div class="fw-bold text-primary"><?php echo e($users->where('role', 'clmd_coordinator')->count()); ?></div>
                                    <small class="text-muted">CLMD Coordinators</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-center p-2 bg-light rounded">
                                    <div class="fw-bold text-success"><?php echo e($users->where('role', 'teacher')->count()); ?></div>
                                    <small class="text-muted">Teachers</small>
                                </div>
                            </div>
                            <div class="col-4">
                                <div class="text-center p-2 bg-light rounded">
                                    <div class="fw-bold text-success"><?php echo e($users->whereIn('role', ['school_coordinator', 'district_coordinator', 'division_coordinator', 'clmd_coordinator'])->count()); ?></div>
                                    <small class="text-muted">Reading Coordinators</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Enhanced Users Table -->
            <div class="content-card">
                <div class="d-flex align-items-center justify-content-between mb-4">
                    <h6 class="mb-0">
                        <i class="fas fa-table me-2 text-primary"></i>User Directory
                    </h6>
                    <div class="d-flex align-items-center gap-2">
                        <span class="badge bg-primary bg-opacity-10 text-primary" id="filteredCount"><?php echo e($users->count()); ?> users</span>
                        <button class="btn btn-outline-primary btn-sm" id="exportUsers">
                            <i class="fas fa-download me-1"></i>Export
                        </button>
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-hover mb-0" id="usersTable">
                        <thead>
                            <tr>
                                <th class="border-0">
                                    <i class="fas fa-id-card me-2"></i>User ID
                                </th>
                                <th class="border-0">
                                    <i class="fas fa-user me-2"></i>User Details
                                </th>
                                <th class="border-0">
                                    <i class="fas fa-envelope me-2"></i>Email
                                </th>
                                <th class="border-0">
                                    <i class="fas fa-user-tag me-2"></i>Role
                                </th>
                                <th class="border-0">
                                    <i class="fas fa-info-circle me-2"></i>Status
                                </th>
                                <th class="border-0">
                                    <i class="fas fa-calendar me-2"></i>Created
                                </th>
                                <th class="border-0">
                                    <i class="fas fa-cogs me-2"></i>Actions
                                </th>
                            </tr>
                        </thead>
                    <tbody>
                        <?php $__empty_1 = true; $__currentLoopData = $users; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $user): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                        <tr class="user-row">
                            <td>
                                <span class="badge bg-primary bg-opacity-10 text-primary fw-semibold"><?php echo e($user->userid); ?></span>
                            </td>
                            <td>
                                <div class="d-flex align-items-center">
                                    <?php if($user->profile_picture): ?>
                                        <img src="<?php echo e(Storage::url($user->profile_picture)); ?>" 
                                             alt="Profile Picture" 
                                             class="rounded-circle me-3 border" 
                                             style="width: 45px; height: 45px; object-fit: cover; object-position: center; aspect-ratio: 1 / 1;">
                                    <?php else: ?>
                                        <div class="bg-primary bg-opacity-10 rounded-circle d-flex align-items-center justify-content-center me-3" 
                                             style="width: 45px; height: 45px;">
                                            <i class="fas fa-user text-primary"></i>
                                        </div>
                                    <?php endif; ?>
                                    <div class="user-details">
                                        <div class="user-name"><?php echo e($user->name); ?></div>
                                        <?php if($user->id === auth()->id()): ?>
                                            <span class="badge bg-success bg-opacity-10 text-success user-badge">Current User</span>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </td>
                            <td>
                                <div class="text-dark"><?php echo e($user->email); ?></div>
                            </td>
                            <td>
                                <?php if($user->role === 'clmd_coordinator'): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger">
                                        <i class="fas fa-crown me-1"></i>CLMD Coordinator
                                    </span>
                                <?php elseif($user->role === 'teacher'): ?>
                                    <span class="badge bg-primary bg-opacity-10 text-primary">
                                        <i class="fas fa-chalkboard-teacher me-1"></i>Teacher
                                    </span>
                                <?php elseif($user->role === 'school_coordinator'): ?>
                                    <span class="badge bg-success bg-opacity-10 text-success">
                                        <i class="fas fa-book-reader me-1"></i>School Reading Coordinator
                                    </span>
                                <?php elseif($user->role === 'district_coordinator'): ?>
                                    <span class="badge bg-info bg-opacity-10 text-info">
                                        <i class="fas fa-map-marker-alt me-1"></i>District Reading Coordinator
                                    </span>
                                <?php elseif($user->role === 'division_coordinator'): ?>
                                    <span class="badge bg-warning bg-opacity-10 text-warning">
                                        <i class="fas fa-building me-1"></i>Division Reading Coordinator
                                    </span>
                                <?php elseif($user->role === 'clmd_coordinator'): ?>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary">
                                        <i class="fas fa-globe me-1"></i>CLMD Reading Coordinator
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <?php if($user->isDeactivated()): ?>
                                    <span class="badge bg-danger bg-opacity-10 text-danger">
                                        <i class="fas fa-user-slash me-1"></i>Deactivated
                                    </span>
                                    <div class="text-muted small"><?php echo e($user->deactivated_at->format('M d, Y')); ?></div>
                                <?php else: ?>
                                    <span class="badge bg-success bg-opacity-10 text-success">
                                        <i class="fas fa-user-check me-1"></i>Active
                                    </span>
                                <?php endif; ?>
                            </td>
                            <td>
                                <div class="text-muted"><?php echo e($user->created_at ? $user->created_at->format('M d, Y') : 'N/A'); ?></div>
                                <small class="text-muted"><?php echo e($user->created_at ? $user->created_at->diffForHumans() : 'N/A'); ?></small>
                            </td>
                            <td>
                                <div class="btn-group" role="group">
                                    <a href="<?php echo e(route('users.show', $user)); ?>" class="btn btn-sm btn-outline-primary" title="View Details">
                                        <i class="fas fa-eye"></i>
                                    </a>
                                    <a href="<?php echo e(route('users.edit', $user)); ?>" class="btn btn-sm btn-outline-warning" title="Edit User">
                                        <i class="fas fa-edit"></i>
                                    </a>
                                    <?php if($user->id !== auth()->id()): ?>
                                        <?php if($user->isDeactivated()): ?>
                                            <!-- User is deactivated - show reactivate and permanent delete options -->
                                            <form method="POST" action="<?php echo e(route('users.reactivate', $user)); ?>" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-sm btn-success" 
                                                        title="Reactivate User"
                                                        onclick="return confirm('Are you sure you want to reactivate <?php echo e($user->name); ?>? The user will be able to log in again.')">
                                                    <i class="fas fa-user-check"></i>
                                                </button>
                                            </form>
                                            <form method="POST" action="<?php echo e(route('users.destroy', $user)); ?>" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <?php echo method_field('DELETE'); ?>
                                                <button type="submit" class="btn btn-sm btn-danger" 
                                                        title="Permanently Delete User"
                                                        onclick="return confirm('Are you sure you want to PERMANENTLY DELETE <?php echo e($user->name); ?>? This action cannot be undone and will remove all user data.')">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        <?php else: ?>
                                            <!-- User is active - show deactivate option -->
                                            <form method="POST" action="<?php echo e(route('users.deactivate', $user)); ?>" class="d-inline">
                                                <?php echo csrf_field(); ?>
                                                <button type="submit" class="btn btn-sm btn-outline-warning" 
                                                        title="Deactivate User"
                                                        onclick="return confirm('Are you sure you want to deactivate <?php echo e($user->name); ?>? The user will not be able to log in, but you can reactivate or permanently delete later.')">
                                                    <i class="fas fa-user-slash"></i>
                                                </button>
                                            </form>
                                        <?php endif; ?>
                                    <?php endif; ?>
                                </div>
                            </td>
                        </tr>
                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                        <tr>
                            <td colspan="7" class="text-center py-5">
                                <div class="empty-state">
                                    <div class="mb-4">
                                        <div class="bg-light rounded-circle d-inline-flex align-items-center justify-content-center" style="width: 100px; height: 100px;">
                                            <i class="fas fa-users fa-2x text-muted"></i>
                                        </div>
                                    </div>
                                    <h5 class="text-muted mb-3">No Users Found</h5>
                                    <p class="text-muted mb-4">No users match your current search criteria. Try adjusting your filters or create a new user account.</p>
                                    <div class="d-flex justify-content-center gap-3">
                                        <button class="btn btn-outline-primary btn-custom" id="clearFilters">
                                            <i class="fas fa-filter me-2"></i>Clear Filters
                                        </button>
                                        <a href="<?php echo e(route('users.create')); ?>" class="btn btn-primary btn-custom">
                                            <i class="fas fa-plus me-2"></i>Create New User
                                        </a>
                                    </div>
                                </div>
                            </td>
                        </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
                </div>
            </div>

            <!-- Pagination inside the content card -->
            <?php if($users->hasPages()): ?>
                <?php echo e($users->links()); ?>

            <?php endif; ?>
        </div>
    </div>
</div>

<style>
/* User Management Enhancements */
.user-avatar {
    width: 45px;
    height: 45px;
    border-radius: 50%;
    background: linear-gradient(135deg, var(--primary-color), var(--accent-color));
    color: white;
    display: flex;
    align-items: center;
    justify-content: center;
    font-weight: 600;
    font-size: 16px;
    box-shadow: var(--shadow-sm);
    flex-shrink: 0;
}

/* Profile picture styling to prevent stretching */
.user-row img[alt="Profile Picture"] {
    aspect-ratio: 1 / 1;
    object-fit: cover;
    object-position: center;
    width: 45px !important;
    height: 45px !important;
}

.user-details {
    display: flex;
    flex-direction: column;
    justify-content: center;
    min-height: 45px;
    line-height: 1.2;
}

.user-name {
    font-weight: 600;
    color: var(--text-primary);
    margin-bottom: 2px;
}

.user-badge {
    font-size: 0.75rem;
    margin-top: 2px;
}

.user-row {
    transition: all 0.2s ease;
    min-height: 60px;
}

.user-row:hover {
    background-color: rgba(59, 130, 246, 0.05);
}

.table thead th {
    background: linear-gradient(135deg, #f8fafc, #f1f5f9);
    border: none;
    font-weight: 600;
    color: var(--text-primary);
    padding: 1rem;
    font-size: 0.875rem;
    text-transform: uppercase;
    letter-spacing: 0.05em;
}

.table tbody td {
    padding: 1rem;
    border-color: var(--border-color);
    vertical-align: top;
    height: 60px;
}

.btn-group .btn {
    border-radius: 6px;
    margin: 0 1px;
}

.empty-state {
    padding: 2rem;
}

/* Enhanced badges */
.badge {
    font-weight: 600;
    padding: 0.4rem 0.8rem;
    border-radius: 8px;
    font-size: 0.75rem;
}

/* Filter enhancements */
.content-card {
    transition: all 0.3s ease;
}

.content-card:hover {
    transform: translateY(-2px);
    box-shadow: var(--shadow-lg);
}

/* Additional user row styling */
.user-row td {
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.user-row td:first-child {
    white-space: normal;
}

.user-details {
    white-space: normal;
    word-wrap: break-word;
    max-width: 200px;
}

/* Responsive improvements */
@media (max-width: 768px) {
    .user-avatar {
        width: 35px;
        height: 35px;
        font-size: 14px;
    }
    
    .user-details {
        max-width: 150px;
    }
    
    .table thead th,
    .table tbody td {
        padding: 0.75rem 0.5rem;
        font-size: 0.8rem;
    }
    
    .btn-group .btn {
        padding: 0.25rem 0.5rem;
        font-size: 0.75rem;
    }
}
</style>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('searchInput');
    const roleFilter = document.getElementById('roleFilter');
    const clearFiltersBtn = document.getElementById('clearFilters');
    const exportUsersBtn = document.getElementById('exportUsers');
    const table = document.getElementById('usersTable');
    const filteredCount = document.getElementById('filteredCount');
    const rows = table.getElementsByTagName('tbody')[0].getElementsByTagName('tr');

    function filterTable() {
        const searchTerm = searchInput.value.toLowerCase();
        const roleValue = roleFilter.value.toLowerCase();
        let visibleCount = 0;

        for (let i = 0; i < rows.length; i++) {
            const row = rows[i];
            if (row.classList.contains('user-row')) {
                const name = row.cells[1].textContent.toLowerCase();
                const email = row.cells[2].textContent.toLowerCase();
                const role = row.cells[3].textContent.toLowerCase();

                const matchesSearch = name.includes(searchTerm) || email.includes(searchTerm);
                const matchesRole = !roleValue || role.includes(roleValue);

                const isVisible = matchesSearch && matchesRole;
                row.style.display = isVisible ? '' : 'none';
                
                if (isVisible) visibleCount++;
            }
        }

        // Update filtered count
        filteredCount.textContent = `${visibleCount} users`;
    }

    function clearFilters() {
        searchInput.value = '';
        roleFilter.value = '';
        filterTable();
    }

    function exportUsers() {
        // Simple CSV export functionality
        const visibleRows = Array.from(rows).filter(row => 
            row.style.display !== 'none' && row.classList.contains('user-row')
        );
        
        let csvContent = "Name,Email,Role,Status,Created\n";
        visibleRows.forEach(row => {
            const name = row.cells[1].textContent.trim();
            const email = row.cells[2].textContent.trim();
            const role = row.cells[3].textContent.trim();
            const status = row.cells[4].textContent.trim();
            const created = row.cells[5].textContent.trim();
            csvContent += `"${name}","${email}","${role}","${status}","${created}"\n`;
        });

        const blob = new Blob([csvContent], { type: 'text/csv' });
        const url = window.URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = 'users_export.csv';
        a.click();
        window.URL.revokeObjectURL(url);
    }

    // Event listeners
    searchInput.addEventListener('input', filterTable);
    roleFilter.addEventListener('change', filterTable);
    clearFiltersBtn.addEventListener('click', clearFilters);
    exportUsersBtn.addEventListener('click', exportUsers);

    // Initialize
    filterTable();
});
</script>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', array_diff_key(get_defined_vars(), ['__data' => 1, '__path' => 1]))->render(); ?><?php /**PATH C:\Users\M-jae\Downloads\myApp\resources\views/admin/users/index.blade.php ENDPATH**/ ?>