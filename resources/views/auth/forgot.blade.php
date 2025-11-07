@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-primary">
            <div class="card-header bg-primary text-white">Forgot Password</div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <p class="small text-muted">Enter the administrator username or email. If an account exists we will provide instructions to reset the password.</p>
                <form method="POST" action="{{ route('password.send') }}">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-primary">Username or Email</label>
                        <input class="form-control border-primary" name="identity" value="{{ old('identity') }}">
                    </div>
                    <div class="d-flex justify-content-end">
                        <button class="btn btn-primary">Send</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
