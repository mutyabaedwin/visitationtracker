

<?php $__env->startSection('content'); ?>
<style>
    /* Critical Modal Fixes */
    #termsModal {
        z-index: 9999 !important;
    }
    
    #termsModal .modal-dialog {
        max-width: 90% !important;
        width: 1200px;
        margin: 1.75rem auto;
    }
    
    #termsModal .modal-body {
        display: block !important;
        visibility: visible !important;
    }
    
    #termsModal .policy-section {
        display: block !important;
        visibility: visible !important;
        opacity: 1 !important;
    }
    
    .visitor-registration-card {
        animation: slideInUp 0.6s ease-out;
    }
    
    @keyframes  slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .form-floating {
        margin-bottom: 1rem;
    }
    
    .form-floating > .form-control,
    .form-floating > .form-select {
        height: calc(3.5rem + 2px);
        line-height: 1.25;
    }
    
    .form-floating > label {
        padding: 1rem 0.75rem;
        color: #667eea;
        font-weight: 500;
    }
    
    .visiting-section {
        background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
        padding: 1.5rem;
        border-radius: 15px;
        margin-top: 1.5rem;
        border: 2px dashed rgba(102,126,234,0.3);
    }
    
    .terms-link {
        color: #667eea;
        text-decoration: none;
        font-weight: 600;
        position: relative;
        cursor: pointer;
        transition: all 0.3s ease;
    }
    
    .terms-link:hover {
        color: #764ba2;
        text-decoration: underline;
    }
    
    .terms-link::after {
        content: '';
        position: absolute;
        bottom: -2px;
        left: 0;
        width: 0;
        height: 2px;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        transition: width 0.3s ease;
    }
    
    .terms-link:hover::after {
        width: 100%;
    }
    
    /* Enhanced Modal */
    .modal-backdrop {
        background-color: rgba(0, 0, 0, 0.8) !important;
        backdrop-filter: blur(5px);
        animation: fadeIn 0.3s ease-out;
    }
    
    @keyframes  fadeIn {
        from { opacity: 0; }
        to { opacity: 1; }
    }
    
    .modal.fade .modal-dialog {
        transform: scale(0.8) translateY(-50px);
        opacity: 0;
        transition: all 0.4s cubic-bezier(0.68, -0.55, 0.265, 1.55);
    }
    
    .modal.show .modal-dialog {
        transform: scale(1) translateY(0);
        opacity: 1;
    }
    
    .modal-content {
        border: none;
        border-radius: 20px;
        box-shadow: 0 25px 70px rgba(0,0,0,0.5);
        background: white;
    }
    
    .modal-header {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        padding: 1.5rem 2rem;
        border: none;
        border-top-left-radius: 20px;
        border-top-right-radius: 20px;
    }
    
    .modal-title {
        font-weight: 700;
        font-size: 1.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        color: white !important;
    }
    
    .btn-close {
        background-color: rgba(255, 255, 255, 0.2);
        border-radius: 50%;
        width: 45px;
        height: 45px;
        display: flex;
        align-items: center;
        justify-content: center;
        opacity: 1;
        transition: all 0.3s ease;
    }
    
    .btn-close:hover {
        background-color: rgba(255, 255, 255, 0.3);
        transform: rotate(90deg) scale(1.1);
    }
    
    .modal-body {
        padding: 2.5rem;
        max-height: 60vh;
        overflow-y: scroll !important;
        -webkit-overflow-scrolling: touch;
        background: linear-gradient(to bottom, white 0%, rgba(102,126,234,0.02) 100%);
        position: relative;
    }
    
    /* Click anywhere to close hint */
    .close-hint {
        position: sticky;
        top: 0;
        background: linear-gradient(135deg, rgba(102,126,234,0.95) 0%, rgba(118,75,162,0.95) 100%);
        color: white;
        padding: 0.75rem 1.5rem;
        margin: -2.5rem -2.5rem 1.5rem -2.5rem;
        text-align: center;
        font-size: 0.9rem;
        font-weight: 500;
        z-index: 10;
        box-shadow: 0 3px 10px rgba(0,0,0,0.1);
    }
    
    .modal-body::-webkit-scrollbar {
        width: 12px;
    }
    
    .modal-body::-webkit-scrollbar-track {
        background: linear-gradient(to bottom, #f8f9fa 0%, #e9ecef 100%);
        border-radius: 10px;
        margin: 10px 0;
    }
    
    .modal-body::-webkit-scrollbar-thumb {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        border-radius: 10px;
        border: 2px solid #f8f9fa;
        transition: all 0.3s ease;
    }
    
    .modal-body::-webkit-scrollbar-thumb:hover {
        background: linear-gradient(135deg, #764ba2 0%, #667eea 100%);
        border-color: white;
    }
    
    .policy-section {
        margin-bottom: 1.75rem;
        padding: 1.5rem;
        background: white;
        border-left: 5px solid #667eea;
        border-radius: 12px;
        box-shadow: 0 3px 12px rgba(0,0,0,0.06);
    }
    
    .policy-section h6 {
        color: #667eea;
        font-weight: 700;
        font-size: 1.15rem;
        margin-bottom: 1rem;
        display: flex;
        align-items: center;
        gap: 0.65rem;
    }
    
    .policy-section h6 i {
        font-size: 1.4rem;
    }
    
    .policy-section p {
        color: #333;
        line-height: 1.7;
        margin-bottom: 0.5rem;
    }
    
    .policy-section ul {
        margin-bottom: 0;
        padding-left: 1.5rem;
        color: #444;
    }
    
    .policy-section li {
        margin-bottom: 0.75rem;
        line-height: 1.6;
    }
    
    .policy-section li i {
        margin-right: 0.5rem;
    }
    
    .modal-footer .btn {
        background: linear-gradient(135deg, rgba(102,126,234,0.08) 0%, rgba(118,75,162,0.08) 100%);
        padding: 1.5rem 2rem;
        border: none;
        border-top: 2px solid rgba(102,126,234,0.15);
        display: flex;
        gap: 1rem;
        justify-content: flex-end;
        border-bottom-left-radius: 20px;
        border-bottom-right-radius: 20px;
    }
    
    .modal-footer .btn {
        font-weight: 600;
        border: none;
        box-shadow: 0 4px 15px rgba(0,0,0,0.15);
        cursor: pointer;
    }
    
    .modal-footer .btn:hover {
        transform: translateY(-2px);
        box-shadow: 0 6px 20px rgba(0,0,0,0.25);
    }
    
    .modal-footer .btn-primary {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    }
    
    .modal-footer .btn-secondary {
        background: linear-gradient(135deg, #6c757d 0%, #495057 100%);
    }
    
    .info-alert {
        background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
        border: none;
        border-left: 4px solid #667eea;
        border-radius: 10px;
        padding: 1rem;
        animation: slideInRight 0.5s ease-out;
    }
    
    @keyframes  slideInRight {
        from {
            opacity: 0;
            transform: translateX(30px);
        }
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="card visitor-registration-card">
            <div class="card-header text-white">
                <h3 class="mb-0">
                    <i class="bi bi-person-plus-fill me-2"></i>
                    Visitor Registration
                </h3>
                <p class="mb-0 mt-2" style="opacity: 0.9; font-size: 0.95rem;">
                    Please fill in your details to check in
                </p>
            </div>
            <div class="card-body p-4">

                <?php if($errors->any()): ?>
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            <?php $__currentLoopData = $errors->all(); $__env->addLoop($__currentLoopData); foreach($__currentLoopData as $error): $__env->incrementLoopIndices(); $loop = $__env->getLastLoop(); ?>
                                <li><?php echo e($error); ?></li>
                            <?php endforeach; $__env->popLoop(); $loop = $__env->getLastLoop(); ?>
                        </ul>
                    </div>
                <?php endif; ?>

                <form method="POST" action="<?php echo e(route('visitors.store')); ?>">
                    <?php echo csrf_field(); ?>
                    
                    <h5 class="mb-3" style="color: #667eea; font-weight: 600;">
                        <i class="bi bi-person-circle me-2"></i>Personal Information
                    </h5>
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="first_name" name="first_name" 
                                       value="<?php echo e(old('first_name')); ?>" placeholder="First name" required>
                                <label for="first_name">
                                    <i class="bi bi-person me-1"></i>First Name *
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="other_names" name="other_names" 
                                       value="<?php echo e(old('other_names')); ?>" placeholder="Other names" required>
                                <label for="other_names">
                                    <i class="bi bi-person me-1"></i>Other Names *
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="email" class="form-control" id="email" name="email" 
                                       value="<?php echo e(old('email')); ?>" placeholder="Email">
                                <label for="email">
                                    <i class="bi bi-envelope me-1"></i>Email (Optional)
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="tel" class="form-control" id="phone" name="phone" 
                                       value="<?php echo e(old('phone')); ?>" placeholder="Phone" required>
                                <label for="phone">
                                    <i class="bi bi-telephone me-1"></i>Phone Number *
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="text" class="form-control" id="address" name="address" 
                                       value="<?php echo e(old('address')); ?>" placeholder="Address" required>
                                <label for="address">
                                    <i class="bi bi-geo-alt me-1"></i>Address *
                                </label>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <div class="form-floating">
                                <input type="time" class="form-control" id="time_in" name="time_in" 
                                       value="<?php echo e(old('time_in', now()->format('H:i'))); ?>" 
                                       min="09:00" 
                                       onchange="validateTime(this)" 
                                       placeholder="Entry Time" required>
                                <label for="time_in">
                                    <i class="bi bi-clock me-1"></i>Entry Time *
                                </label>
                            </div>
                            <div class="info-alert d-flex align-items-center">
                                <i class="bi bi-info-circle-fill me-2" style="color: #667eea; font-size: 1.2rem;"></i>
                                <small><strong>Visiting Hours:</strong> Entry permitted from 9:00 AM onwards</small>
                            </div>
                        </div>
                    </div>

                    <div class="visiting-section">
                        <h5 class="mb-3" style="color: #667eea; font-weight: 600;">
                            <i class="bi bi-house-door me-2"></i>Resident You're Visiting
                        </h5>
                        <div class="row g-3">
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="visited_first_name" 
                                           name="visited_first_name" value="<?php echo e(old('visited_first_name')); ?>" 
                                           placeholder="Visited first name" required>
                                    <label for="visited_first_name">
                                        <i class="bi bi-person-check me-1"></i>First Name *
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="visited_other_names" 
                                           name="visited_other_names" value="<?php echo e(old('visited_other_names')); ?>" 
                                           placeholder="Visited other names" required>
                                    <label for="visited_other_names">
                                        <i class="bi bi-person-check me-1"></i>Other Names *
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="form-floating">
                                    <input type="text" class="form-control" id="visited_room_number" 
                                           name="visited_room_number" value="<?php echo e(old('visited_room_number')); ?>" 
                                           placeholder="Room number" required>
                                    <label for="visited_room_number">
                                        <i class="bi bi-door-closed me-1"></i>Room Number *
                                    </label>
                                </div>
                            </div>
                        </div>
                    </div>

                    <div class="mt-4 d-flex flex-wrap justify-content-between align-items-center gap-3">
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox" value="1" id="accept_terms" 
                                   name="accept_terms" <?php echo e(old('accept_terms') ? 'checked' : ''); ?> required>
                            <label class="form-check-label" for="accept_terms" style="color: #667eea; font-weight: 500;">
                                I agree to the 
                                <span class="terms-link" data-bs-toggle="modal" data-bs-target="#termsModal">
                                    <i class="bi bi-file-text me-1"></i>Visiting Terms & Policy
                                </span>
                            </label>
                        </div>
                        <button type="submit" class="btn btn-primary btn-lg px-5">
                            <i class="bi bi-check-circle me-2"></i>Register & Check In
                        </button>
                    </div>
                </form>

                <script>
                function validateTime(input) {
                    const selectedTime = input.value;
                    const minTime = '09:00';
                    
                    if (selectedTime < minTime) {
                        alert('⚠️ Visitors are not allowed to enter before 9:00 AM');
                        input.value = minTime;
                    }
                }
                </script>
            </div>
        </div>
    </div>
</div>

<!-- Enhanced Terms & Conditions Modal -->
<div class="modal fade" id="termsModal" tabindex="-1" aria-labelledby="termsModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-scrollable modal-dialog-centered">
        <div class="modal-content">
            <div class="modal-header text-white">
                <h3 class="modal-title" id="termsModalLabel">
                    <i class="bi bi-shield-check"></i>
                    Visiting Terms & Privacy Policy
                </h3>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <div class="close-hint">
                    <i class="bi bi-hand-index-thumb me-2"></i>
                    Click anywhere outside this box or press ESC to close | Scroll to read all terms
                    <i class="bi bi-arrow-down-circle ms-2"></i>
                </div>

                <div class="alert alert-info border-0 mb-4" style="background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%); border-left: 5px solid #667eea !important; font-size: 1.05rem;">
                    <i class="bi bi-info-circle-fill me-2" style="color: #667eea; font-size: 1.3rem;"></i>
                    <strong>Please read carefully:</strong> By checking the acceptance box, you agree to all terms and conditions listed below.
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-clock-fill"></i>
                        1. Visiting Hours
                    </h6>
                    <p style="font-size: 1.05rem;">Visitors are only permitted to enter the premises from <strong style="color: #667eea;">9:00 AM onwards</strong>. Entry before this time is strictly prohibited for security and operational reasons.</p>
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-people-fill"></i>
                        2. Visitor Limit
                    </h6>
                    <p style="font-size: 1.05rem;">Each room is limited to a maximum of <strong style="color: #667eea;"><?php echo e(config('app.daily_visitor_limit', 5)); ?> visitors per day</strong>. Once this limit is reached, no additional visitors will be allowed for that room until the next day.</p>
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-clipboard-check"></i>
                        3. Registration Requirements
                    </h6>
                    <p style="font-size: 1.05rem; color: #333;">All visitors must complete the registration form with accurate information including:</p>
                    <ul style="font-size: 1.02rem;">
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Full name</strong> (first name and other names)</li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Contact phone number</strong></li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Current address</strong></li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Details of the resident</strong> being visited</li>
                    </ul>
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-person-check-fill"></i>
                        4. Resident Verification
                    </h6>
                    <p style="font-size: 1.05rem; color: #333;">Visitor registration requires verification of resident information. The provided <strong style="color: #667eea;">resident name and room number must match our records exactly</strong>. Registration will be denied if verification fails.</p>
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-hand-thumbs-up-fill"></i>
                        5. Conduct Guidelines
                    </h6>
                    <ul style="font-size: 1.02rem;">
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> Visitors must <strong>behave respectfully and courteously</strong> at all times</li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Noise levels</strong> must be kept to a minimum</li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Smoking and alcohol consumption</strong> are strictly prohibited</li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> Visitors must <strong>comply with all facility rules</strong> and staff instructions</li>
                    </ul>
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-shield-lock-fill"></i>
                        6. Security & Safety
                    </h6>
                    <ul style="font-size: 1.02rem;">
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> All visitors may be subject to <strong>security screening</strong></li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Prohibited items:</strong> weapons, illegal substances, and dangerous items</li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Emergency exits and procedures</strong> must be observed</li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> Visitors must always carry a <strong>valid ID</strong></li>
                    </ul>
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-lock-fill"></i>
                        7. Privacy & Data Protection
                    </h6>
                    <p style="font-size: 1.05rem; color: #333;">The information provided during registration will be used solely for security, contact, and monitoring purposes. Your data will be:</p>
                    <ul style="font-size: 1.02rem;">
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Stored securely</strong> in our database</li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> Used only for <strong>legitimate security purposes</strong></li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> Handled in accordance with <strong>privacy laws</strong></li>
                        <li><i class="bi bi-check2 text-success" style="font-size: 1.2rem;"></i> <strong>Not shared</strong> with third parties without consent</li>
                    </ul>
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-exclamation-triangle-fill"></i>
                        8. Liability
                    </h6>
                    <p style="font-size: 1.05rem; color: #333;">The facility is <strong style="color: #f2994a;">not responsible</strong> for any loss, damage, or injury sustained during your visit unless caused by our negligence. <strong>Visitors are responsible for their personal belongings.</strong></p>
                </div>

                <div class="policy-section">
                    <h6>
                        <i class="bi bi-x-circle-fill"></i>
                        9. Termination of Visit
                    </h6>
                    <p style="font-size: 1.05rem; color: #333;">Management reserves the right to terminate any visit and request a visitor to leave the premises if:</p>
                    <ul style="font-size: 1.02rem;">
                        <li><i class="bi bi-x text-danger" style="font-size: 1.2rem;"></i> These terms are <strong>violated</strong></li>
                        <li><i class="bi bi-x text-danger" style="font-size: 1.2rem;"></i> The visitor's behavior is deemed <strong>inappropriate</strong></li>
                        <li><i class="bi bi-x text-danger" style="font-size: 1.2rem;"></i> <strong>Security concerns</strong> arise</li>
                        <li><i class="bi bi-x text-danger" style="font-size: 1.2rem;"></i> <strong>Emergency situations</strong> require evacuation</li>
                    </ul>
                </div>

                <div class="alert alert-warning border-0 mt-4" style="background: linear-gradient(135deg, rgba(242,153,74,0.2) 0%, rgba(242,201,76,0.2) 100%); border-left: 5px solid #f2994a !important; padding: 1.5rem; font-size: 1.08rem;">
                    <h6 style="color: #f2994a; font-weight: 700; margin-bottom: 0.75rem;">
                        <i class="bi bi-exclamation-diamond-fill me-2" style="font-size: 1.4rem;"></i>
                        IMPORTANT - Please Read
                    </h6>
                    <p class="mb-0" style="color: #333; line-height: 1.7;">
                        By checking the acceptance box and proceeding with registration, you <strong>acknowledge that you have read, understood, and agree to comply with all the above terms and conditions.</strong> Failure to comply may result in denial of entry or termination of your visit.
                    </p>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary btn-lg px-4" id="closeTermsBtn">
                    <i class="bi bi-x-circle me-2"></i>Close
                </button>
                <button type="button" class="btn btn-primary btn-lg px-5" id="acceptTermsBtn">
                    <i class="bi bi-check-circle me-2"></i>I Accept & Continue
                </button>
            </div>
        </div>
    </div>
</div>

<?php $__env->startPush('scripts'); ?>
<script>
document.addEventListener('DOMContentLoaded', function() {
    // Simple direct button handlers
    const acceptBtn = document.getElementById('acceptTermsBtn');
    const closeBtn = document.getElementById('closeTermsBtn');
    const termsModal = document.getElementById('termsModal');
    const termsCheckbox = document.getElementById('accept_terms');
    
    // Accept button
    if (acceptBtn) {
        acceptBtn.onclick = function() {
            // Check the checkbox
            if (termsCheckbox) {
                termsCheckbox.checked = true;
            }
            // Close the modal using Bootstrap's native method
            var modalEl = bootstrap.Modal.getInstance(termsModal);
            if (modalEl) {
                modalEl.hide();
            } else {
                // If no instance, create one and hide it
                var newModal = new bootstrap.Modal(termsModal);
                newModal.hide();
            }
        };
    }
    
    // Close button
    if (closeBtn) {
        closeBtn.onclick = function() {
            // Close the modal using Bootstrap's native method
            var modalEl = bootstrap.Modal.getInstance(termsModal);
            if (modalEl) {
                modalEl.hide();
            } else {
                // If no instance, create one and hide it
                var newModal = new bootstrap.Modal(termsModal);
                newModal.hide();
            }
        };
    }
    
    // Scroll to top when modal opens
    if (termsModal) {
        termsModal.addEventListener('shown.bs.modal', function() {
            var modalBody = document.querySelector('#termsModal .modal-body');
            if (modalBody) {
                modalBody.scrollTop = 0;
            }
        });
    }
});
</script>
<?php $__env->stopPush(); ?>

<style>
@keyframes  shake {
    0%, 100% { transform: translateX(0); }
    25% { transform: translateX(-10px); }
    75% { transform: translateX(10px); }
}
</style>

<?php $__env->stopSection(); ?>
<?php echo $__env->make('layouts.app', \Illuminate\Support\Arr::except(get_defined_vars(), ['__data', '__path']))->render(); ?><?php /**PATH C:\Users\ADB Lab3\Desktop\visitation\resources\views/visitors/create.blade.php ENDPATH**/ ?>