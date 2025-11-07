@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Administrators</div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                <a href="{{ route('admin.create') }}" class="btn btn-sm btn-primary mb-3">Add Administrator</a>
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Photo</th>
                            <th>Username</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($admins as $a)
                            <tr>
                                <td style="width:80px;">
                                    @if($a->photo)
                                        <img src="/storage/{{ $a->photo }}" alt="photo" style="width:48px;height:48px;object-fit:cover;border-radius:6px;">
                                    @else
                                        —
                                    @endif
                                </td>
                                <td>{{ $a->username }}</td>
                                <td>
                                    <a href="{{ route('admin.edit', $a->id) }}" class="btn btn-sm btn-outline-primary">Edit</a>
                                    <form method="POST" action="{{ route('admin.destroy', $a->id) }}" style="display:inline-block;" onsubmit="return confirm('Remove this admin?');">
                                        @csrf
                                        @method('DELETE')
                                        <button class="btn btn-sm btn-outline-danger">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
