

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
                        <div class="card shadow-sm border-primary">
                                <div class="card-header bg-primary text-white">
                                        <h3 class="mb-0">Create Resident</h3>
                                </div>
                                <div class="card-body">

                                <?php if($errors->any()): ?>
                                        <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                        <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                                                <li><?php echo e($error); ?></li>
                                                        <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                                                </ul>
                                        </div>
                                <?php endif; ?>

                                <form method="POST" action="<?php echo e(route('residents.store')); ?>" enctype="multipart/form-data">
                                        <?php echo csrf_field(); ?>
                                        <div class="row g-3">
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">First name</label>
                                                                                <input class="form-control border-primary" name="first_name" value="<?php echo e(old('first_name')); ?>" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Other names</label>
                                                                                <input class="form-control border-primary" name="other_names" value="<?php echo e(old('other_names')); ?>" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Email</label>
                                                                                <input class="form-control border-primary" type="email" name="email" value="<?php echo e(old('email')); ?>" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Phone</label>
                                                                                <input class="form-control border-primary" name="phone" value="<?php echo e(old('phone')); ?>" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Room number</label>
                                                                                <input class="form-control border-primary" name="room_number" value="<?php echo e(old('room_number', request('room_number'))); ?>" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Photo</label>
                                                                                <input class="form-control border-primary" type="file" name="photo" id="photo-input">
                                                                                <div class="mt-2">
                                                                                        <img id="photo-preview" class="img-thumbnail" style="display:none;max-width:200px">
                                                                                </div>
                                                                        </div>
                                        </div>

                                        <div class="mt-4 d-flex justify-content-between">
                                                <a href="<?php echo e(route('residents.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
                                                <div>
                                                    <button type="submit" class="btn btn-primary">Save Resident</button>
                                                    <button type="submit" name="add_another" value="1" class="btn btn-secondary ms-2">Save &amp; add another</button>
                                                </div>
                                        </div>
                                </form>
                        </div>
                </div>
        </div>
</div>
<?php $__env->stopSection(); ?>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function(){
        const input = document.getElementById('photo-input');
        if (!input) return;
        input.addEventListener('change', function (e) {
                const file = e.target.files[0];
                const preview = document.getElementById('photo-preview');
                if (!file) { preview.style.display = 'none'; preview.src = ''; return; }
                const reader = new FileReader();
                reader.onload = function (ev) {
                        preview.src = ev.target.result;
                        preview.style.display = 'block';
                };
                reader.readAsDataURL(file);
        });
});
</script>
<?php $__env->stopPush(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADB Lab3\Desktop\visitation\resources\views/residents/create.blade.php ENDPATH**/ ?>