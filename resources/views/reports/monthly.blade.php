@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Monthly Visitor Report</div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h4>Weekly Totals (Last 30 Days)</h4>
                            <canvas id="weeklyTotalsChart"></canvas>
                        </div>
                        <div class="col-md-4">
                            <h4>Most Visited Rooms</h4>
                            <div class="list-group">
                                @foreach($topRooms as $room)
                                    <div class="list-group-item d-flex justify-content-between align-items-center">
                                        Room {{ $room->visited_room_number }}
                                        <span class="badge bg-primary rounded-pill">{{ $room->visits }} visits</span>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>

                    <div class="row">
                        <div class="col-md-12">
                            <h4>Visit Details (Last 30 Days)</h4>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <div class="alert alert-info mb-4">
                                        <h5>Monthly Visiting Information</h5>
                                        <p>
                                            All visits are registered at or after 9:00 AM per visitation policy.
                                            Total visits this month: {{ $monthlyVisitors->count() }}
                                        </p>
                                    </div>

                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Check-in Time</th>
                                            <th>Visitor Name</th>
                                            <th>Phone</th>
                                            <th>Visited Person</th>
                                            <th>Room</th>
                            
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($monthlyVisitors as $visitor)
                                            <tr>
                                                <td>{{ Carbon\Carbon::parse($visitor->created_at)->format('M d, Y') }}</td>
                                                <td>{{ $visitor->time_in ? Carbon\Carbon::parse($visitor->time_in)->format('h:i A') : 'N/A' }}</td>
                                                <td>{{ $visitor->first_name }} {{ $visitor->other_names }}</td>
                                                <td>{{ $visitor->phone }}</td>
                                                <td>{{ $visitor->visited_first_name }} {{ $visitor->visited_other_names }}</td>
                                                <td>{{ $visitor->visited_room_number }}</td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    const ctx = document.getElementById('weeklyTotalsChart').getContext('2d');
    new Chart(ctx, {
        type: 'bar',
        data: {
            labels: @json($weekLabels),
            datasets: [{
                label: 'Weekly Totals',
                data: @json($weekCounts),
                backgroundColor: '#f09308ff'
            }]
        },
        options: {
            responsive: true,
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    }
                }
            }
        }
    });
</script>
@endpush