@extends('layouts.app')

@section('content')
<style>
    .signout-card {
        animation: slideInUp 0.6s ease-out;
    }
    
    @keyframes slideInUp {
        from {
            opacity: 0;
            transform: translateY(30px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    .active-visitors-table {
        background: rgba(255,255,255,0.95);
        border-radius: 15px;
        overflow: hidden;
        box-shadow: 0 4px 12px rgba(0,0,0,0.1);
        margin-top: 2rem;
    }
    
    .active-visitors-table .table thead {
        background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);
    }
    
    .active-visitors-table .table thead th {
        color: white;
        font-weight: 600;
        border: none;
    }
    
    .active-visitors-table .table tbody tr {
        transition: all 0.3s ease;
    }
    
    .active-visitors-table .table tbody tr:hover {
        background: rgba(17,153,142,0.1);
        transform: scale(1.01);
    }
    
    .visitor-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.5rem 1rem;
        background: linear-gradient(135deg, rgba(102,126,234,0.1) 0%, rgba(118,75,162,0.1) 100%);
        border-radius: 10px;
        border: 1px solid rgba(102,126,234,0.3);
    }
    
    .time-badge {
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
        padding: 0.4rem 0.8rem;
        background: linear-gradient(135deg, rgba(17,153,142,0.1) 0%, rgba(56,239,125,0.1) 100%);
        border-radius: 8px;
        font-weight: 600;
        color: #11998e;
    }
    
    .no-visitors-message {
        text-align: center;
        padding: 3rem;
        background: linear-gradient(135deg, rgba(102,126,234,0.05) 0%, rgba(118,75,162,0.05) 100%);
        border-radius: 15px;
        border: 2px dashed rgba(102,126,234,0.2);
    }
    
    .no-visitors-icon {
        font-size: 4rem;
        color: #667eea;
        margin-bottom: 1rem;
    }
</style>

<div class="row justify-content-center">
    <div class="col-lg-10 col-xl-9">
        <div class="card signout-card">
            <div class="card-header text-white">
                <h3 class="mb-0">
                    <i class="bi bi-box-arrow-left me-2"></i>
                    Visitor Sign Out
                </h3>
                <p class="mb-0 mt-2" style="opacity: 0.9; font-size: 0.95rem;">
                    Complete your visit by signing out
                </p>
            </div>
            <div class="card-body p-4">
                @if ($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @if($activeVisitors->isEmpty())
                    <div class="no-visitors-message">
                        <i class="bi bi-check-circle no-visitors-icon"></i>
                        <h4 style="color: #667eea; font-weight: 700;">All Clear!</h4>
                        <p style="color: #666; font-size: 1.1rem;">No active visitors found that need to sign out.</p>
                        <p style="color: #999;">All visitors have successfully signed out or there are no active visits at the moment.</p>
                    </div>
                @else
                    <form method="POST" action="{{ route('visitors.sign-out.submit') }}">
                        @csrf
                        
                        <div class="row g-4">
                            <div class="col-md-7">
                                <div class="form-floating">
                                    <select class="form-select" id="visitor_id" name="visitor_id" required>
                                        <option value="">Choose your name...</option>
                                        @foreach($activeVisitors as $visitor)
                                            <option value="{{ $visitor->id }}" {{ old('visitor_id') == $visitor->id ? 'selected' : '' }}>
                                                {{ $visitor->first_name }} {{ $visitor->other_names }} 
                                                (Room {{ $visitor->visited_room_number }}, 
                                                arrived {{ \Carbon\Carbon::parse($visitor->time_in)->format('h:i A') }})
                                            </option>
                                        @endforeach
                                    </select>
                                    <label for="visitor_id">
                                        <i class="bi bi-person-check me-1"></i>Select Your Name *
                                    </label>
                                </div>
                            </div>
                            <div class="col-md-5">
                                <div class="form-floating">
                                    <input type="time" class="form-control" id="time_out" name="time_out" 
                                           value="{{ old('time_out', now()->format('H:i')) }}" 
                                           max="23:59" required>
                                    <label for="time_out">
                                        <i class="bi bi-clock me-1"></i>Sign Out Time *
                                    </label>
                                </div>
                                <div class="info-alert d-flex align-items-center mt-2">
                                    <i class="bi bi-info-circle-fill me-2" style="color: #667eea; font-size: 1.1rem;"></i>
                                    <small>Must be before midnight (11:59 PM)</small>
                                </div>
                            </div>
                        </div>

                        <div class="mt-4 d-flex justify-content-end">
                            <button type="submit" class="btn btn-success btn-lg px-5">
                                <i class="bi bi-box-arrow-left me-2"></i>Complete Sign Out
                            </button>
                        </div>
                    </form>
                    
                    <div class="active-visitors-table">
                        <div class="p-3" style="background: rgba(17,153,142,0.1); border-bottom: 1px solid rgba(17,153,142,0.2);">
                            <h5 class="mb-0" style="color: #11998e; font-weight: 700;">
                                <i class="bi bi-people-fill me-2"></i>
                                Currently Active Visitors
                                <span class="badge ms-2" style="background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%);">
                                    {{ $activeVisitors->count() }}
                                </span>
                            </h5>
                        </div>
                        <div class="table-responsive">
                            <table class="table mb-0">
                                <thead>
                                    <tr>
                                        <th><i class="bi bi-person me-2"></i>Visitor Name</th>
                                        <th><i class="bi bi-door-closed me-2"></i>Visited Room</th>
                                        <th><i class="bi bi-clock me-2"></i>Check-in Time</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($activeVisitors as $visitor)
                                        <tr>
                                            <td>
                                                <div class="visitor-badge">
                                                    <i class="bi bi-person-fill" style="color: #667eea;"></i>
                                                    <strong>{{ $visitor->first_name }} {{ $visitor->other_names }}</strong>
                                                </div>
                                            </td>
                                            <td>
                                                <span class="badge" style="background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); padding: 0.5rem 1rem; font-size: 0.9rem;">
                                                    <i class="bi bi-door-open me-1"></i>Room {{ $visitor->visited_room_number }}
                                                </span>
                                            </td>
                                            <td>
                                                <span class="time-badge">
                                                    <i class="bi bi-clock-history"></i>
                                                    {{ \Carbon\Carbon::parse($visitor->time_in)->format('h:i A') }}
                                                </span>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection