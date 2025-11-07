

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-primary">
            <div class="card-header bg-primary text-white">Add Administrator</div>
            <div class="card-body">
                <?php if(session('success')): ?>
                    <div class="alert alert-success"><?php echo e(session('success')); ?></div>
                <?php endif; ?>
                <form method="POST" action="<?php echo e(route('admin.store')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    <div class="mb-3">
                        <label class="form-label text-primary">Username</label>
                        <input class="form-control border-primary" name="username" value="<?php echo e(old('username')); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary">Email</label>
                        <input class="form-control border-primary" name="email" type="email" value="<?php echo e(old('email')); ?>">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary">Password</label>
                        <input class="form-control border-primary" type="password" name="password">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary">Confirm Password</label>
                        <input class="form-control border-primary" type="password" name="password_confirmation">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary">Photo (optional)</label>
                        <input class="form-control border-primary" type="file" name="photo">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary">Add Administrator</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
<?php $__env->stopSection(); ?>

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADB Lab3\Desktop\visitation\resources\views/admins/create.blade.php ENDPATH**/ ?>