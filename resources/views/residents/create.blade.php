@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
        <div class="col-lg-8 col-md-10">
                        <div class="card shadow-sm border-primary">
                                <div class="card-header bg-primary text-white">
                                        <h3 class="mb-0">Create Resident</h3>
                                </div>
                                <div class="card-body">

                                @if ($errors->any())
                                        <div class="alert alert-danger">
                                                <ul class="mb-0">
                                                        @foreach ($errors->all() as $error)
                                                                <li>{{ $error }}</li>
                                                        @endforeach
                                                </ul>
                                        </div>
                                @endif

                                <form method="POST" action="{{ route('residents.store') }}" enctype="multipart/form-data">
                                        @csrf
                                        <div class="row g-3">
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">First name</label>
                                                                                <input class="form-control border-primary" name="first_name" value="{{ old('first_name') }}" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Other names</label>
                                                                                <input class="form-control border-primary" name="other_names" value="{{ old('other_names') }}" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Email</label>
                                                                                <input class="form-control border-primary" type="email" name="email" value="{{ old('email') }}" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Phone</label>
                                                                                <input class="form-control border-primary" name="phone" value="{{ old('phone') }}" placeholder="">
                                                                        </div>
                                                                        <div class="col-md-6">
                                                                                <label class="form-label text-primary">Room number</label>
                                                                                <input class="form-control border-primary" name="room_number" value="{{ old('room_number', request('room_number')) }}" placeholder="">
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
                                                <a href="{{ route('residents.index') }}" class="btn btn-outline-secondary">Cancel</a>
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
@endsection

@push('scripts')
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
@endpush