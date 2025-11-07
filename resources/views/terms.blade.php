@extends('layouts.app')

@section('content')
<div class="container my-5">
    <div class="row justify-content-center">
        <div class="col-md-10 col-lg-8">
            <div class="card shadow-lg border-0 rounded-3">
                <div class="card-header bg-primary text-white text-center py-4 rounded-top">
                    <h2 class="mb-0">Visiting Terms & Policy</h2>
                </div>
                <div class="card-body p-4" style="background-color: #f8f9fa;">
                    <!-- Visiting Terms -->
                    <div class="mb-4">
                        <h4 class="mb-3 text-primary"><i class="bi bi-people-fill me-2"></i>Visiting Terms</h4>
                        <p>Please read these visiting terms carefully. By signing in you agree to the following:</p>
                        <ul class="list-group list-group-flush mb-3">
                            <li class="list-group-item"><i class="bi bi-clock-fill text-secondary me-2"></i> Visiting hours are from 09:00 to 21:00. No entry before 09:00.</li>
                            <li class="list-group-item"><i class="bi bi-pen-fill text-secondary me-2"></i> Visitors must register their name, phone and the resident they are visiting.</li>
                            <li class="list-group-item"><i class="bi bi-box-arrow-right text-secondary me-2"></i> Visitors must sign out before the end of visiting hours. Reminders may be sent if you remain signed in past the warning time.</li>
                            <li class="list-group-item"><i class="bi bi-shield-lock-fill text-secondary me-2"></i> Follow all hostel rules and respect residents' privacy.</li>
                        </ul>
                    </div>

                    <!-- Privacy -->
                    <div>
                        <h4 class="mb-3 text-primary"><i class="bi bi-shield-fill-lock me-2"></i>Privacy</h4>
                        <p>We collect visitor details for safety and monitoring purposes. By signing in you consent to this data being stored and used for notification and security.</p>
                        <p>If you have questions, contact the administration.</p>
                    </div>
                </div>
                <!-- Optional: Add a footer or button -->
                <div class="card-footer bg-light text-center py-3 rounded-bottom">

                    <a href="" class="btn btn-primary">Accept & Continue</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection