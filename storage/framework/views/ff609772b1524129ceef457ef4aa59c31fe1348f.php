

<?php $__env->startSection('content'); ?>
<div class="row justify-content-center">
    <div class="col-lg-8 col-md-10">
    <div class="card shadow-sm border-primary">
      <div class="card-header bg-primary text-white">
        <h3 class="mb-0">Edit Resident</h3>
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

        <form method="POST" action="<?php echo e(route('residents.update', $resident)); ?>" enctype="multipart/form-data">
      <?php echo csrf_field(); ?>
      <?php echo method_field('PUT'); ?>
      <div class="row g-3">
        <div class="col-md-6">
          <label class="form-label text-primary">First name</label>
          <input class="form-control border-primary" name="first_name" value="<?php echo e(old('first_name', $resident->first_name)); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label text-primary">Other names</label>
          <input class="form-control border-primary" name="other_names" value="<?php echo e(old('other_names', $resident->other_names)); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label text-primary">Email</label>
          <input class="form-control border-primary" name="email" value="<?php echo e(old('email', $resident->email)); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label text-primary">Phone</label>
          <input class="form-control border-primary" name="phone" value="<?php echo e(old('phone', $resident->phone)); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label text-primary">Room number</label>
          <input class="form-control border-primary" name="room_number" value="<?php echo e(old('room_number', $resident->room_number)); ?>">
        </div>
        <div class="col-md-6">
          <label class="form-label text-primary">Photo</label>
          <input class="form-control border-primary" type="file" name="photo" id="photo-input">
          <div class="mt-2">
            <img id="photo-preview" class="img-thumbnail" style="max-width:200px" src="<?php echo e($resident->photo_path ? '/storage/' . $resident->photo_path : ''); ?>">
          </div>
        </div>
      </div>

      <div class="mt-4 d-flex justify-content-between">
        <a href="<?php echo e(route('residents.index')); ?>" class="btn btn-outline-secondary">Cancel</a>
        <button class="btn btn-primary">Update Resident</button>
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
  if (!file) { preview.style.display = "<?php echo e($resident->photo_path ? 'block' : 'none'); ?>"; preview.src = "<?php echo e($resident->photo_path ? '/storage/' . $resident->photo_path : ''); ?>"; return; }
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

<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADB Lab3\Desktop\visitation\resources\views/residents/edit.blade.php ENDPATH**/ ?>