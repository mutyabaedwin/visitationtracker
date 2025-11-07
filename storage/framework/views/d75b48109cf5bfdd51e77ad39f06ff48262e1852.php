

<?php $__env->startSection('content'); ?>
<style>
    .residents-header {
        background: rgba(255,255,255,0.95);
        border-radius: 20px;
        padding: 2rem;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        display: flex;
        justify-content: space-between;
        align-items: center;
        flex-wrap: wrap;
        gap: 1rem;
        animation: fadeInDown 0.6s ease-out;
    }
    
    .residents-title {
        color: #667eea;
        font-weight: 700;
        font-size: 2rem;
        margin: 0;
        display: flex;
        align-items: center;
        gap: 0.75rem;
    }
    
    .residents-table-card {
        background: rgba(255,255,255,0.95);
        border-radius: 20px;
        padding: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        animation: fadeInUp 0.6s ease-out;
    }
    
    @keyframes  fadeInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes  fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .resident-photo {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        object-fit: cover;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
        transition: all 0.3s ease;
    }
    
    .resident-photo:hover {
        transform: scale(1.1);
        box-shadow: 0 6px 20px rgba(102,126,234,0.4);
    }
    
    .no-photo-placeholder {
        width: 70px;
        height: 70px;
        border-radius: 15px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        display: flex;
        align-items: center;
        justify-content: center;
        color: white;
        font-size: 1.5rem;
        box-shadow: 0 4px 12px rgba(0,0,0,0.15);
    }
    
    .resident-name {
        color: #667eea;
        font-weight: 600;
        text-decoration: none;
        transition: all 0.3s ease;
    }
    
    .resident-name:hover {
        color: #764ba2;
        text-decoration: underline;
    }
    
    .table thead {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .table thead th {
        color: white !important;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.85rem;
        letter-spacing: 0.5px;
        border: none;
    }
    
    .table tbody tr {
        transition: all 0.3s ease;
    }
    
    .table tbody tr:hover {
        background: rgba(102,126,234,0.08);
        transform: scale(1.01);
    }
    
    .table tbody td {
        vertical-align: middle;
        padding: 1.25rem 1rem;
    }
    
    .action-buttons {
        display: flex;
        gap: 0.5rem;
        justify-content: flex-end;
    }
    
    .pagination {
        margin-top: 2rem;
    }
    
    .add-another-banner {
        background: linear-gradient(135deg, rgba(242,153,74,0.1) 0%, rgba(242,201,76,0.1) 100%);
        padding: 1.5rem;
        border-radius: 15px;
        text-align: center;
        border: 2px dashed rgba(242,153,74,0.3);
        animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes  pulse {
        0%, 100% { transform: scale(1); }
        50% { transform: scale(1.02); }
    }
</style>

<div class="residents-header">
    <h1 class="residents-title">
        <i class="bi bi-people-fill"></i>
        Residents Directory
    </h1>
    <div>
        <?php if(session('is_admin')): ?>
            <a href="<?php echo e(route('residents.export')); ?>" class="btn btn-success">
                <i class="bi bi-file-earmark-excel me-2"></i>Export to Excel
            </a>
        <?php endif; ?>
    </div>
</div>

<div class="residents-table-card">
    <div class="table-responsive">
        <table class="table">
            <thead>
                <tr>
                    <th><i class="bi bi-camera me-2"></i>Photo</th>
                    <th><i class="bi bi-person me-2"></i>Name</th>
                    <th><i class="bi bi-telephone me-2"></i>Phone</th>
                    <th><i class="bi bi-door-closed me-2"></i>Room</th>
                    <th class="text-end"><i class="bi bi-gear me-2"></i>Actions</th>
                </tr>
            </thead>
            <tbody>
            <?php $__empty_1 = true; $__currentLoopData = $residents; $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $r): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); $__empty_1 = false; ?>
                <tr>
                    <td>
                        <?php if($r->photo_path): ?>
                            <img src="/storage/<?php echo e($r->photo_path); ?>" alt="photo" class="resident-photo">
                        <?php else: ?>
                            <div class="no-photo-placeholder">
                                <i class="bi bi-person-fill"></i>
                            </div>
                        <?php endif; ?>
                    </td>
                    <td>
                        <a href="<?php echo e(route('residents.show', $r)); ?>" class="resident-name">
                            <?php echo e($r->first_name); ?> <?php echo e($r->other_names); ?>

                        </a>
                    </td>
                    <td>
                        <i class="bi bi-telephone-fill me-2" style="color: #667eea;"></i>
                        <?php echo e($r->phone); ?>

                    </td>
                    <td>
                        <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 0.5rem 1rem; font-size: 0.9rem;">
                            <i class="bi bi-door-open me-1"></i><?php echo e($r->room_number); ?>

                        </span>
                    </td>
                    <td>
                        <div class="action-buttons">
                            <a class="btn btn-sm btn-primary" href="<?php echo e(route('residents.edit', $r)); ?>">
                                <i class="bi bi-pencil-square me-1"></i>Edit
                            </a>
                            <?php if(session('is_admin')): ?>
                                <form method="POST" action="<?php echo e(route('residents.destroy', $r)); ?>" style="display:inline" onsubmit="return confirm('⚠️ Are you sure you want to delete this resident?')">
                                    <?php echo csrf_field(); ?>
                                    <?php echo method_field('DELETE'); ?>
                                    <button class="btn btn-sm btn-danger">
                                        <i class="bi bi-trash me-1"></i>Delete
                                    </button>
                                </form>
                            <?php endif; ?>
                        </div>
                    </td>
                </tr>
                <?php if(session('show_add_another') && session('last_added_resident_id') == $r->id): ?>
                    <tr>
                        <td colspan="5">
                            <div class="add-another-banner">
                                <h5 style="color: #f2994a; font-weight: 700; margin-bottom: 1rem;">
                                    <i class="bi bi-check-circle-fill me-2"></i>
                                    Resident Added Successfully!
                                </h5>
                                <a href="<?php echo e(route('residents.create')); ?>" class="btn btn-warning btn-lg">
                                    <i class="bi bi-person-plus me-2"></i>Add Another Resident
                                </a>
                            </div>
                            <?php echo e(session()->forget('show_add_another')); ?>

                            <?php echo e(session()->forget('last_added_resident_id')); ?>

                        </td>
                    </tr>
                <?php endif; ?>
            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); if ($__empty_1): ?>
                <tr>
                    <td colspan="5" class="text-center py-5">
                        <i class="bi bi-inbox" style="font-size: 3rem; color: #ccc; display: block; margin-bottom: 1rem;"></i>
                        <p style="color: #999; font-size: 1.1rem;">No residents found</p>
                    </td>
                </tr>
            <?php endif; ?>
            </tbody>
        </table>
    </div>
    
    <div class="d-flex justify-content-center">
        <?php echo e($residents->links()); ?>

    </div>
</div>

<?php if(session('show_add_another')): ?>
    <div class="add-another-banner mt-4">
        <h5 style="color: #f2994a; font-weight: 700; margin-bottom: 1rem;">
            <i class="bi bi-check-circle-fill me-2"></i>
            Resident Added Successfully!
        </h5>
        <a href="<?php echo e(route('residents.create')); ?>" class="btn btn-warning btn-lg">
            <i class="bi bi-person-plus me-2"></i>Add Another Resident
        </a>
    </div>
    <?php echo e(session()->forget('show_add_another')); ?>

<?php endif; ?>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADB Lab3\Desktop\visitation\resources\views/residents/index.blade.php ENDPATH**/ ?>