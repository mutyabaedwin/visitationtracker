@extends('layouts.app')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-12">
            <div class="card">
                <div class="card-header">Weekly Visitor Report</div>

                <div class="card-body">
                    <div class="row mb-4">
                        <div class="col-md-8">
                            <h4>Daily Visitors (Last 7 Days)</h4>
                            <canvas id="weeklyChart"></canvas>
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
                            <div class="alert alert-info mb-4">
                                <h5>Visiting Time Information</h5>
                                <p>
                                    All visits are registered at or after 9:00 AM per visitation policy.
                                    Total visits this week: {{ $weeklyVisitors->count() }}
                                </p>
                            </div>

                            <h4>Recent Visits</h4>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Check-in Time</th>
                                            <th>Visitor Name</th>
                                            <th>Phone</th>
                                            <th>Visited Person</th>
                                            <th>Room</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($weeklyVisitors as $visitor)
                                            <tr>
                                                <td>{{ Carbon\Carbon::parse($visitor->created_at)->format('M d, Y') }}</td>
                                                <td>{{ $visitor->time_in ? Carbon\Carbon::parse($visitor->time_in)->format('h:i A') : 'N/A' }}</td>
                                                <td>{{ $visitor->first_name }} {{ $visitor->other_names }}</td>
                                                <td>{{ $visitor->phone }}</td>
                                                <td>{{ $visitor->visited_first_name }} {{ $visitor->visited_other_names }}</td>
                                                <td>{{ $visitor->visited_room_number }}</td>
                                                <td>
                                                    @if($visitor->on_time)
                                                        <span class="badge bg-success">On Time</span>
                                                    @else
                                                        <span class="badge bg-warning text-dark">Late</span>
                                                    @endif
                                                </td>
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
    const ctx = document.getElementById('weeklyChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: {!! json_encode($labels->toArray()) !!},
            datasets: [{
                label: 'Daily Visitors',
                data: {!! json_encode($counts->toArray()) !!},
                borderColor: '#667eea',
                backgroundColor: 'rgba(102, 126, 234, 0.1)',
                borderWidth: 3,
                fill: true,
                tension: 0.4,
                pointRadius: 6,
                pointBackgroundColor: '#667eea',
                pointBorderColor: '#ffffff',
                pointBorderWidth: 2,
                pointHoverRadius: 8,
                pointHoverBackgroundColor: '#764ba2',
                pointHoverBorderColor: '#ffffff',
                pointHoverBorderWidth: 3
            }]
        },
        options: {
            responsive: true,
            plugins: {
                legend: {
                    display: true,
                    position: 'top'
                },
                tooltip: {
                    backgroundColor: 'rgba(30, 41, 59, 0.95)',
                    padding: 15,
                    cornerRadius: 8
                }
            },
            scales: {
                y: {
                    beginAtZero: true,
                    ticks: {
                        stepSize: 1
                    },
                    grid: {
                        color: 'rgba(148, 163, 184, 0.1)'
                    }
                },
                x: {
                    grid: {
                        display: false
                    }
                }
            }
        }
    });
</script>
@endpush