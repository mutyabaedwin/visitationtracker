

<?php $__env->startSection('content'); ?>
<style>
    .login-container {
        min-height: 50vh;
        display: flex;
        align-items: center;
        justify-content: center;
        animation: fadeIn 0.8s ease-out;
    }
    
    .login-card {
        animation: scaleIn 0.6s ease-out;
        max-width: 500px;
        width: 100%;
    }
    
    @keyframes  scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .login-header {
        text-align: center;
        padding: 2rem 2rem 1rem;
    }
    
    .login-icon {
        width: 80px;
        height: 80px;
        margin: 0 auto 1rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 8px 20px rgba(102,126,234,0.3);
    }
    
    .login-icon i {
        font-size: 2.5rem;
        color: white;
    }
    
    .login-title {
        color: #667eea;
        font-weight: 700;
        font-size: 1.8rem;
        margin-bottom: 0.5rem;
    }
    
    .login-subtitle {
        color: #666;
        font-size: 0.95rem;
    }
    
    .form-floating {
        margin-bottom: 1.5rem;
    }
    
    .photo-upload-section {
        background: rgba(102,126,234,0.05);
        padding: 1.5rem;
        border-radius: 15px;
        border: 2px dashed rgba(102,126,234,0.3);
        margin-bottom: 1.5rem;
    }
    
    .photo-buttons {
        display: flex;
        gap: 0.75rem;
        margin-top: 1rem;
    }
    
    .photo-buttons .btn {
        flex: 1;
    }
    
    .preview-container {
        margin-top: 1rem;
        text-align: center;
    }
    
    .preview-img {
        max-width: 150px;
        border-radius: 15px;
        box-shadow: 0 4px 12px rgba(0,0,0,0.2);
    }
    
    .btn-login {
        width: 100%;
        padding: 0.9rem;
        font-size: 1.1rem;
        font-weight: 600;
        margin-top: 1rem;
    }
    
    .camera-modal {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0,0,0,0.95);
        z-index: 10000;
        display: none;
        align-items: center;
        justify-content: center;
        flex-direction: column;
        padding: 2rem;
    }
    
    .camera-video {
        max-width: 90%;
        max-height: 60vh;
        border-radius: 15px;
        margin-bottom: 2rem;
        box-shadow: 0 10px 30px rgba(0,0,0,0.5);
    }
    
    .camera-buttons {
        display: flex;
        gap: 1rem;
    }
</style>

<div class="login-container">
    <div class="login-card">
        <div class="card">
            <div class="login-header">
                <div class="login-icon">
                    <i class="bi bi-shield-lock-fill"></i>
                </div>
                <h3 class="login-title">Admin Login</h3>
                <p class="login-subtitle">Secure access to the administration panel</p>
            </div>
            
            <div class="card-body p-4">
                <form method="POST" action="<?php echo e(route('login.post')); ?>" enctype="multipart/form-data">
                    <?php echo csrf_field(); ?>
                    
                    <div class="form-floating">
                        <input type="text" class="form-control" id="username" name="username" 
                               placeholder="Username" required autofocus>
                        <label for="username">
                            <i class="bi bi-person me-1"></i>Username
                        </label>
                    </div>
                    
                    <div class="form-floating">
                        <input type="password" class="form-control" id="password" name="password" 
                               placeholder="Password" required>
                        <label for="password">
                            <i class="bi bi-lock me-1"></i>Password
                        </label>
                    </div>
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="remember" name="remember">
                            <label class="form-check-label" for="remember">Remember me</label>
                        </div>
                        <div>
                            <a href="<?php echo e(route('password.request')); ?>" class="small">Forgot password?</a>
                        </div>
                    </div>
                    
                    <div class="photo-upload-section">
                        <label class="form-label" style="color: #667eea; font-weight: 600;">
                            <i class="bi bi-camera me-2"></i>Admin Photo (Optional)
                        </label>
                        <p style="font-size: 0.85rem; color: #666; margin-bottom: 1rem;">
                            Upload or capture your photo for profile display
                        </p>
                        <div class="photo-buttons">
                            <label for="adminPhotoFile" class="btn btn-outline-primary mb-0">
                                <i class="bi bi-upload me-2"></i>Upload Photo
                            </label>
                            <button type="button" class="btn btn-outline-primary" onclick="startAdminCamera()">
                                <i class="bi bi-camera-fill me-2"></i>Take Photo
                            </button>
                        </div>
                        <input type="file" class="d-none" name="photo" id="adminPhotoFile" 
                               accept="image/*" onchange="previewFile(this)">
                        <input type="hidden" name="camera_capture" id="adminCameraCapture">
                        
                        <div id="adminPreview" class="preview-container" style="display:none">
                            <img id="adminPreviewImg" src="#" class="preview-img">
                            <p class="mt-2 mb-0" style="color: #667eea; font-weight: 500;">
                                <i class="bi bi-check-circle me-1"></i>Photo ready
                            </p>
                        </div>
                    </div>
                    
                    <?php if($errors->any()): ?>
                        <div class="alert alert-danger border-0" style="background: linear-gradient(135deg, rgba(235,51,73,0.1) 0%, rgba(244,92,67,0.1) 100%); border-left: 4px solid #eb3349 !important;">
                            <i class="bi bi-exclamation-triangle-fill me-2"></i>
                            <?php echo e($errors->first()); ?>

                        </div>
                    <?php endif; ?>
                    
                    <button type="submit" class="btn btn-primary btn-login">
                        <i class="bi bi-box-arrow-in-right me-2"></i>Login
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- Camera Modal -->
<div id="adminCameraModal" class="camera-modal">
    <video id="adminCameraPreview" autoplay playsinline class="camera-video"></video>
    <div class="camera-buttons">
        <button class="btn btn-success btn-lg px-5" onclick="captureAdminPhoto()">
            <i class="bi bi-camera-fill me-2"></i>Capture
        </button>
        <button class="btn btn-danger btn-lg px-5" onclick="closeAdminCamera()">
            <i class="bi bi-x-circle me-2"></i>Cancel
        </button>
    </div>
</div>

<script>
let adminStream = null;

function previewFile(input) {
    if (input.files && input.files[0]) {
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('adminPreviewImg').src = e.target.result;
            document.getElementById('adminPreview').style.display = 'block';
        };
        reader.readAsDataURL(input.files[0]);
    }
}

async function startAdminCamera(){
    try{
        adminStream = await navigator.mediaDevices.getUserMedia({video: { facingMode: 'user' }});
        const v = document.getElementById('adminCameraPreview');
        v.srcObject = adminStream;
        document.getElementById('adminCameraModal').style.display = 'flex';
    }catch(e){
        alert('⚠️ Cannot access camera: ' + e.message);
    }
}

function closeAdminCamera(){
    if(adminStream){
        adminStream.getTracks().forEach(t=>t.stop());
        adminStream=null;
    }
    document.getElementById('adminCameraModal').style.display='none';
}

function captureAdminPhoto(){
    const v = document.getElementById('adminCameraPreview');
    const c = document.createElement('canvas');
    c.width = v.videoWidth;
    c.height = v.videoHeight;
    c.getContext('2d').drawImage(v,0,0);
    const data = c.toDataURL('image/jpeg');
    document.getElementById('adminCameraCapture').value = data;
    document.getElementById('adminPreviewImg').src = data;
    document.getElementById('adminPreview').style.display = 'block';
    closeAdminCamera();
}
</script>
<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADB Lab3\Desktop\visitation\resources\views/auth/login.blade.php ENDPATH**/ ?>