@extends('layouts.app')

@section('content')
<style>
    .result-card {
        animation: scaleIn 0.6s ease-out;
        max-width: 700px;
        margin: 0 auto;
    }
    
    @keyframes scaleIn {
        from {
            opacity: 0;
            transform: scale(0.9);
        }
        to {
            opacity: 1;
            transform: scale(1);
        }
    }
    
    .success-icon {
        width: 100px;
        height: 100px;
        margin: 0 auto 1.5rem;
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        box-shadow: 0 10px 30px rgba(17,153,142,0.3);
        animation: pulse 2s ease-in-out infinite;
    }
    
    @keyframes pulse {
        0%, 100% { transform: scale(1); box-shadow: 0 10px 30px rgba(17,153,142,0.3); }
        50% { transform: scale(1.05); box-shadow: 0 15px 40px rgba(17,153,142,0.5); }
    }
    
    .success-icon i {
        font-size: 3.5rem;
        color: white;
    }
    
    .info-row {
        padding: 1rem;
        border-left: 4px solid #667eea;
        background: linear-gradient(135deg, rgba(102,126,234,0.05) 0%, rgba(118,75,162,0.05) 100%);
        border-radius: 10px;
        margin-bottom: 1rem;
    }
    
    .info-label {
        color: #667eea;
        font-weight: 600;
        font-size: 0.9rem;
        text-transform: uppercase;
        letter-spacing: 0.5px;
        margin-bottom: 0.25rem;
    }
    
    .info-value {
        color: #333;
        font-size: 1.2rem;
        font-weight: 600;
    }
</style>

<div class="result-card">
    <div class="card">
        <div class="card-header text-white text-center">
            <h3 class="mb-0">
                <i class="bi bi-clipboard-check me-2"></i>
                Registration Complete
            </h3>
        </div>
        <div class="card-body p-4">
            <div class="text-center mb-4">
                <div class="success-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <h4 style="color: #11998e; font-weight: 700;">Check-In Successful!</h4>
                <p style="color: #666;">Your visit has been recorded in our system</p>
            </div>
            
            @if(session('warning'))
                <div class="alert alert-warning border-0 mb-4" style="background: linear-gradient(135deg, rgba(242,153,74,0.1) 0%, rgba(242,201,76,0.1) 100%); border-left: 4px solid #f2994a !important;">
                    <i class="bi bi-exclamation-triangle-fill me-2" style="color: #f2994a;"></i>
                    {{ session('warning') }}
                </div>
            @endif
            
            <div class="info-row">
                <div class="info-label">
                    <i class="bi bi-person-fill me-2"></i>Visitor Name
                </div>
                <div class="info-value">{{ $visitor->first_name }} {{ $visitor->other_names }}</div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="bi bi-shield-check me-2"></i>Verification Status
                </div>
                <div class="info-value">
                    @if($visitor->verified)
                        <span class="badge" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); padding: 0.5rem 1rem; font-size: 1rem;">
                            <i class="bi bi-check-circle me-1"></i>Verified
                        </span>
                    @else
                        <span class="badge" style="background: linear-gradient(135deg, #f2994a 0%, #f2c94c 100%); padding: 0.5rem 1rem; font-size: 1rem;">
                            <i class="bi bi-exclamation-circle me-1"></i>Unverified
                        </span>
                    @endif
                </div>
            </div>
            
            <div class="info-row">
                <div class="info-label">
                    <i class="bi bi-clock-history me-2"></i>Check-in Time
                </div>
                <div class="info-value">{{ \Carbon\Carbon::parse($visitor->time_in)->format('h:i A') }}</div>
            </div>
            
            @if(!$visitor->on_time)
                <div class="alert alert-warning border-0" style="background: linear-gradient(135deg, rgba(242,153,74,0.15) 0%, rgba(242,201,76,0.15) 100%); border-left: 4px solid #f2994a !important;">
                    <i class="bi bi-info-circle-fill me-2" style="color: #f2994a;"></i>
                    <strong>Note:</strong> Visiting hours officially start at 9:00 AM. Please observe visiting times for future visits.
                </div>
            @endif
            
            @if($matches && $matches->isNotEmpty())
                <div class="mt-4 p-3" style="background: linear-gradient(135deg, rgba(102,126,234,0.08) 0%, rgba(118,75,162,0.08) 100%); border-radius: 15px;">
                    <h5 style="color: #667eea; font-weight: 700; margin-bottom: 1rem;">
                        <i class="bi bi-people-fill me-2"></i>Matching Residents Found
                    </h5>
                    <ul class="list-unstyled mb-0">
                        @foreach($matches as $m)
                            <li style="padding: 0.75rem; background: white; border-radius: 10px; margin-bottom: 0.5rem; box-shadow: 0 2px 8px rgba(0,0,0,0.05);">
                                <i class="bi bi-person-check text-success me-2"></i>
                                <strong>{{ $m->first_name }} {{ $m->other_names }}</strong>
                                <span class="badge ms-2" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);">
                                    <i class="bi bi-door-open me-1"></i>Room {{ $m->room_number }}
                                </span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
            
            <div class="text-center mt-4">
                <a href="{{ route('visitors.create') }}" class="btn btn-primary btn-lg px-5">
                    <i class="bi bi-arrow-left me-2"></i>Return to Registration
                </a>
            </div>
        </div>
    </div>
</div>
@endsection