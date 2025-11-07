@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-6">
        <div class="card shadow-sm border-primary">
            <div class="card-header bg-primary text-white">Add Administrator</div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <form method="POST" action="{{ route('admin.store') }}" enctype="multipart/form-data">
                    @csrf
                    <div class="mb-3">
                        <label class="form-label text-primary">Username</label>
                        <input class="form-control border-primary" name="username" value="{{ old('username') }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-primary">Email</label>
                        <input class="form-control border-primary" name="email" type="email" value="{{ old('email') }}">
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
@endsection
