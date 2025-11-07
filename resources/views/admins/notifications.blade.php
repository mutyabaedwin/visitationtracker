@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-10">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">Visitor Notifications</div>
            <div class="card-body">
                @if(session('success'))
                    <div class="alert alert-success">{{ session('success') }}</div>
                @endif
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif

                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Time</th>
                            <th>Visitor</th>
                            <th>Room</th>
                            <th>Message</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($notifications as $n)
                            <tr>
                                <td>{{ $n->created_at }}</td>
                                <td>{{ $n->visitor->first_name }} {{ $n->visitor->other_names }} ({{ $n->visitor->phone }})</td>
                                <td>{{ $n->visitor->visited_room_number }}</td>
                                <td>{{ $n->message }}</td>
                                <td>
                                    <form method="POST" action="{{ route('admin.notifications.resend', $n->id) }}" style="display:inline-block;">
                                        @csrf
                                        <button class="btn btn-sm btn-outline-primary">Resend</button>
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
