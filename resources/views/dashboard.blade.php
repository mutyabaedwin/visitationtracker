@extends('layouts.app')

@section('content')
<style>
    .dashboard-container {
        max-width: 1400px;
        margin: 0 auto;
        padding: 0 1rem;
    }

    .dashboard-header {
        text-align: center;
        margin-bottom: 3rem;
        animation: fadeInDown 0.6s ease-out;
    }
    
    .dashboard-title {
        color: white;
        font-weight: 700;
        font-size: 2.8rem;
        text-shadow: 0 4px 8px rgba(0,0,0,0.2);
        margin-bottom: 0.5rem;
        letter-spacing: -0.5px;
    }
    
    .dashboard-subtitle {
        color: rgba(255,255,255,0.95);
        font-size: 1.1rem;
        font-weight: 300;
    }
    
    .stats-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        transition: all 0.3s cubic-bezier(0.4, 0, 0.2, 1);
        animation: fadeInUp 0.6s ease-out;
        height: 100%;
        border: 1px solid rgba(102,126,234,0.1);
        position: relative;
        overflow: hidden;
    }

    .stats-card::before {
        content: '';
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        height: 4px;
        background: var(--card-gradient);
        opacity: 0;
        transition: opacity 0.3s ease;
    }
    
    .stats-card:hover {
        transform: translateY(-8px);
        box-shadow: 0 12px 35px rgba(0,0,0,0.15);
    }

    .stats-card:hover::before {
        opacity: 1;
    }
    
    .stats-card-1 { --card-gradient: linear-gradient(135deg, #667eea 0%, #764ba2 100%); }
    .stats-card-2 { --card-gradient: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); }
    .stats-card-3 { --card-gradient: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); }
    .stats-card-4 { --card-gradient: linear-gradient(135deg, #fa709a 0%, #fee140 100%); }
    
    .stat-icon {
        width: 56px;
        height: 56px;
        border-radius: 12px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
        color: white;
        margin-bottom: 1.25rem;
        background: var(--card-gradient);
    }
    
    .stat-value {
        font-size: 2.75rem;
        font-weight: 700;
        background: var(--card-gradient);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
        margin-bottom: 0.25rem;
        line-height: 1;
    }
    
    .stat-label {
        color: #64748b;
        font-size: 0.95rem;
        font-weight: 500;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }
    
    .chart-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        animation: fadeInUp 0.6s ease-out;
        border: 1px solid rgba(102,126,234,0.1);
    }
    
    .chart-title {
        color: #1e293b;
        font-weight: 600;
        font-size: 1.35rem;
        margin-bottom: 1.75rem;
        display: flex;
        align-items: center;
        gap: 0.75rem;
        padding-bottom: 1rem;
        border-bottom: 2px solid rgba(102,126,234,0.1);
    }

    .chart-title i {
        font-size: 1.5rem;
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
        background-clip: text;
    }
    
    .table-card {
        background: white;
        border-radius: 16px;
        padding: 2rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.08);
        margin-bottom: 2rem;
        overflow: hidden;
        border: 1px solid rgba(102,126,234,0.1);
    }
    
    .table {
        margin-bottom: 0;
    }
    
    .table thead {
        background: linear-gradient(135deg, rgba(102,126,234,0.05) 0%, rgba(118,75,162,0.05) 100%);
    }

    .table thead th {
        border: none;
        padding: 1.25rem 1rem;
        font-weight: 600;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 1px;
        color: #475569;
    }
    
    .table tbody td {
        padding: 1.25rem 1rem;
        vertical-align: middle;
        border-color: rgba(102,126,234,0.08);
        color: #334155;
    }

    .table tbody tr {
        transition: all 0.2s ease;
    }

    .table tbody tr:hover {
        background: rgba(102,126,234,0.03);
        transform: scale(1.005);
    }
    
    .at-limit-row {
        background: linear-gradient(135deg, rgba(250,112,154,0.08) 0%, rgba(254,225,64,0.08) 100%) !important;
        border-left: 4px solid #fa709a;
    }

    .at-limit-row:hover {
        background: linear-gradient(135deg, rgba(250,112,154,0.12) 0%, rgba(254,225,64,0.12) 100%) !important;
    }

    .custom-badge {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    /* Unverified Tooltip Styles */
    .unverified-tooltip {
        position: absolute;
        top: 100%;
        left: 50%;
        transform: translateX(-50%) translateY(10px);
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
        padding: 1.25rem;
        border-radius: 15px;
        box-shadow: 0 15px 40px rgba(0,0,0,0.3);
        z-index: 1000;
        min-width: 350px;
        max-width: 450px;
        opacity: 0;
        visibility: hidden;
        transition: all 0.3s cubic-bezier(0.68, -0.55, 0.265, 1.55);
        pointer-events: none;
        max-height: 400px;
        overflow-y: auto;
    }

    .unverified-tooltip::-webkit-scrollbar {
        width: 8px;
    }

    .unverified-tooltip::-webkit-scrollbar-track {
        background: rgba(255,255,255,0.2);
        border-radius: 10px;
    }

    .unverified-tooltip::-webkit-scrollbar-thumb {
        background: rgba(255,255,255,0.5);
        border-radius: 10px;
    }

    .unverified-tooltip::-webkit-scrollbar-thumb:hover {
        background: rgba(255,255,255,0.7);
    }

    .unverified-tooltip::before {
        content: '';
        position: absolute;
        bottom: 100%;
        left: 50%;
        transform: translateX(-50%);
        width: 0;
        height: 0;
        border-left: 12px solid transparent;
        border-right: 12px solid transparent;
        border-bottom: 12px solid #fa709a;
    }

    #unverifiedCard:hover .unverified-tooltip {
        opacity: 1;
        visibility: visible;
        transform: translateX(-50%) translateY(15px);
        pointer-events: auto;
    }

    #unverifiedCard {
        overflow: visible !important;
    }

    .custom-badge {
        padding: 0.5rem 1rem;
        border-radius: 8px;
        font-weight: 600;
        font-size: 0.85rem;
        display: inline-flex;
        align-items: center;
        gap: 0.5rem;
    }

    .badge-gradient-1 {
        background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        color: white;
    }

    .badge-gradient-2 {
        background: linear-gradient(135deg, #fa709a 0%, #fee140 100%);
        color: white;
    }

    .empty-state {
        text-align: center;
        padding: 3rem 2rem;
        color: #94a3b8;
    }

    .empty-state i {
        font-size: 3rem;
        margin-bottom: 1rem;
        opacity: 0.5;
    }
    
    @keyframes fadeInUp {
        from {
            opacity: 0;
            transform: translateY(25px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
    
    @keyframes fadeInDown {
        from {
            opacity: 0;
            transform: translateY(-15px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 768px) {
        .dashboard-title {
            font-size: 2rem;
        }
        .stat-value {
            font-size: 2rem;
        }
    }
</style>

<div class="dashboard-container">

    <div class="dashboard-header">
        <h1 class="dashboard-title">
            <i class="bi bi-speedometer2"></i> Dashboard
        </h1>
        <p class="dashboard-subtitle">Real-time overview of your visitation tracking system</p>
    </div>

    <!-- Stats Cards -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="stats-card stats-card-1">
                <div class="stat-icon">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div class="stat-value">{{ $residentsCount ?? 0 }}</div>
                <div class="stat-label">Total Residents</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stats-card stats-card-2">
                <div class="stat-icon">
                    <i class="bi bi-person-badge"></i>
                </div>
                <div class="stat-value">{{ $visitorsCount ?? 0 }}</div>
                <div class="stat-label">Total Visitors</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stats-card stats-card-3">
                <div class="stat-icon">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
                <div class="stat-value">{{ $verifiedCount ?? 0 }}</div>
                <div class="stat-label">Verified</div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="stats-card stats-card-4" id="unverifiedCard" style="position: relative; cursor: pointer;">
                <div class="stat-icon">
                    <i class="bi bi-exclamation-circle-fill"></i>
                </div>
                <div class="stat-value">{{ $unverifiedCount ?? 0 }}</div>
                <div class="stat-label">Unverified</div>
                
                @if($unverifiedCount > 0)
                <div class="unverified-tooltip" id="unverifiedTooltip">
                    <div style="font-weight: 700; margin-bottom: 0.75rem; padding-bottom: 0.5rem; border-bottom: 2px solid rgba(255,255,255,0.3);">
                        <i class="bi bi-person-x-fill me-2"></i>Unverified Visitors ({{ $unverifiedCount }})
                    </div>
                    @foreach($unverifiedVisitors as $visitor)
                        <div style="margin-bottom: 0.65rem; padding-left: 0.5rem; border-left: 3px solid rgba(255,255,255,0.5);">
                            <div style="font-weight: 600;">{{ $visitor->first_name }} {{ $visitor->other_names }}</div>
                            <div style="font-size: 0.85rem; opacity: 0.9;">
                                <i class="bi bi-telephone me-1"></i>{{ $visitor->phone }}
                                <span style="margin: 0 0.5rem;">•</span>
                                <i class="bi bi-door-closed me-1"></i>Room {{ $visitor->visited_room_number }}
                            </div>
                            <div style="font-size: 0.8rem; opacity: 0.8;">
                                <i class="bi bi-clock me-1"></i>{{ \Carbon\Carbon::parse($visitor->created_at)->format('M d, h:i A') }}
                            </div>
                        </div>
                    @endforeach
                </div>
                @endif
            </div>
        </div>
    </div>

    <!-- Charts Row -->
    <div class="row g-4 mb-4">
        <div class="col-lg-5">
            <div class="chart-card">
                <h3 class="chart-title">
                    <i class="bi bi-pie-chart-fill"></i>
                    <span>Overview</span>
                </h3>
                <canvas id="countsChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
        <div class="col-lg-7">
            <div class="chart-card">
                <h3 class="chart-title">
                    <i class="bi bi-graph-up"></i>
                    <span>Verification Status</span>
                </h3>
                <canvas id="verifiedChart" style="max-height: 300px;"></canvas>
            </div>
        </div>
    </div>

    <!-- Residents by Room Chart -->
    <div class="chart-card">
        <h3 class="chart-title">
            <i class="bi bi-bar-chart-fill"></i>
            <span>Residents by Room (Top 10)</span>
        </h3>
        <canvas id="residentsByRoom" style="max-height: 350px;"></canvas>
    </div>

    <!-- Room Details Table -->
    <div class="table-card">
        <h3 class="chart-title">
            <i class="bi bi-table"></i>
            <span>Room Details</span>
        </h3>
        @if(count($residentDetails) > 0)
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th><i class="bi bi-door-closed me-2"></i>Room</th>
                            <th><i class="bi bi-people me-2"></i>Residents</th>
                            <th><i class="bi bi-hash me-2"></i>Count</th>
                            <th><i class="bi bi-box me-2"></i>Capacity</th>
                            <th><i class="bi bi-info-circle me-2"></i>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($residentDetails as $room => $info)
                            <tr @if(in_array($room, $roomsAtLimit)) class="at-limit-row" @endif>
                                <td><strong style="color: #667eea;">{{ $room }}</strong></td>
                                <td>{{ implode(', ', $info['names']) }}</td>
                                <td><span class="custom-badge badge-gradient-1">{{ $info['count'] }}</span></td>
                                <td>{{ $info['capacity'] }}</td>
                                <td>
                                    {{ $info['status'] }}
                                    @if(in_array($room, $roomsAtLimit))
                                        <span class="custom-badge badge-gradient-2 ms-2">
                                            <i class="bi bi-exclamation-triangle"></i>
                                            <span>Daily Visitor Limit Reached</span>
                                        </span>
                                    @endif
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="empty-state">
                <i class="bi bi-inbox"></i>
                <p>No room details available</p>
            </div>
        @endif
    </div>

    <!-- Visitors by Room Chart -->
    <div class="chart-card">
        <h3 class="chart-title">
            <i class="bi bi-bar-chart-line-fill"></i>
            <span>Visitors by Visited Room (Top 10)</span>
        </h3>
        <canvas id="visitorsByRoom" style="max-height: 350px;"></canvas>
    </div>

    <!-- Daily Visitors Chart -->
    <div class="chart-card">
        <h3 class="chart-title">
            <i class="bi bi-graph-up-arrow"></i>
            <span>Daily Visitors (Last 7 Days)</span>
        </h3>
        <canvas id="dailyVisitorsChart" style="max-height: 350px;"></canvas>
    </div>

</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    // Inject dashboard data
    const dashboardData = {
        residentsCount: {{ $residentsCount ?? 0 }},
        visitorsCount: {{ $visitorsCount ?? 0 }},
        verifiedCount: {{ $verifiedCount ?? 0 }},
        unverifiedCount: {{ $unverifiedCount ?? 0 }},
        residentsByRoom: {
            labels: {!! json_encode($residentsByRoom->pluck('room_number')->toArray()) !!},
            data: {!! json_encode($residentsByRoom->pluck('total')->toArray()) !!}
        },
        visitorsByRoom: {
            labels: {!! json_encode($visitorsByRoom->pluck('room_number')->toArray()) !!},
            data: {!! json_encode($visitorsByRoom->pluck('total')->toArray()) !!}
        },
        dailyVisitors: {
            labels: {!! json_encode($dailyVisitorDates ?? []) !!},
            data: {!! json_encode($dailyVisitors ?? []) !!}
        },
        residentDetails: {!! json_encode($residentDetails ?? []) !!},
        visitorDetails: {!! json_encode($visitorDetails ?? []) !!}
    };
    
    console.log('Dashboard Data Loaded:', dashboardData);

    // Counts Doughnut Chart
    (function(){
        const ctx = document.getElementById('countsChart').getContext('2d');
        new Chart(ctx, {
            type: 'doughnut',
            data: {
                labels: ['Residents','Visitors'],
                datasets: [{
                    data: [dashboardData.residentsCount, dashboardData.visitorsCount],
                    backgroundColor: [
                        '#667eea',
                        '#38ef7d'
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 3,
                    hoverOffset: 10
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                cutout: '65%',
                plugins: {
                    legend: {
                        position: 'bottom',
                        labels: {
                            padding: 20,
                            font: {
                                size: 13,
                                weight: '600',
                                family: 'Poppins'
                            },
                            usePointStyle: true,
                            pointStyle: 'circle'
                        }
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        padding: 15,
                        titleFont: { size: 14, weight: '600', family: 'Poppins' },
                        bodyFont: { size: 13, family: 'Poppins' },
                        cornerRadius: 8,
                        displayColors: true,
                        callbacks: {
                            label: function(context) {
                                const label = context.label || '';
                                const value = context.parsed || 0;
                                const total = context.dataset.data.reduce((a, b) => a + b, 0);
                                const percentage = ((value / total) * 100).toFixed(1);
                                return `${label}: ${value} (${percentage}%)`;
                            }
                        }
                    }
                }
            }
        });
    })();

    // Verified Bar Chart
    (function(){
        const ctx = document.getElementById('verifiedChart').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: ['Verified','Unverified'],
                datasets: [{
                    label: 'Visitors',
                    data: [dashboardData.verifiedCount, dashboardData.unverifiedCount],
                    backgroundColor: [
                        '#f093fb',
                        '#fee140'
                    ],
                    borderColor: '#ffffff',
                    borderWidth: 0,
                    borderRadius: 12,
                    barThickness: 60
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        padding: 15,
                        titleFont: { size: 14, weight: '600', family: 'Poppins' },
                        bodyFont: { size: 13, family: 'Poppins' },
                        cornerRadius: 8
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { 
                                weight: '500',
                                family: 'Poppins',
                                size: 12
                            },
                            color: '#64748b',
                            padding: 10
                        }
                    },
                    x: {
                        border: {
                            display: false
                        },
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { 
                                weight: '600',
                                family: 'Poppins',
                                size: 13
                            },
                            color: '#475569',
                            padding: 10
                        }
                    }
                }
            }
        });
    })();

    // Residents by Room Bar Chart
    (function(){
        const ctx = document.getElementById('residentsByRoom').getContext('2d');
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: dashboardData.residentsByRoom.labels,
                datasets: [{
                    label: 'Residents',
                    data: dashboardData.residentsByRoom.data,
                    backgroundColor: '#667eea',
                    borderColor: '#ffffff',
                    borderWidth: 0,
                    borderRadius: 10,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        padding: 15,
                        titleFont: { size: 15, weight: '600', family: 'Poppins' },
                        bodyFont: { size: 12, family: 'Poppins' },
                        cornerRadius: 8,
                        callbacks: {
                            afterBody: function(context) {
                                if (!context || !context[0]) return '';
                                const room = context[0].label;
                                const details = dashboardData.residentDetails || {};
                                const d = details[room] || details[String(room)] || null;
                                if (!d) return '';
                                const lines = [
                                    '─────────────',
                                    'Status: ' + (d.status || ''),
                                    'Count: ' + (d.count || 0) + '/' + (d.capacity || 0),
                                    '─────────────',
                                    'Residents:'
                                ];
                                if (Array.isArray(d.names)) {
                                    d.names.forEach(n => lines.push('  • ' + n));
                                }
                                return lines;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { 
                                weight: '500',
                                family: 'Poppins',
                                size: 12
                            },
                            color: '#64748b',
                            padding: 10,
                            stepSize: 1
                        }
                    },
                    x: {
                        border: {
                            display: false
                        },
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { 
                                weight: '600',
                                family: 'Poppins',
                                size: 12
                            },
                            color: '#475569',
                            padding: 10
                        }
                    }
                }
            }
        });
    })();

    // Visitors by Room Bar Chart
    (function(){
        const ctx = document.getElementById('visitorsByRoom').getContext('2d');
        const visitorDetails = dashboardData.visitorDetails || {};
        new Chart(ctx, {
            type: 'bar',
            data: {
                labels: dashboardData.visitorsByRoom.labels,
                datasets: [{
                    label: 'Visitors',
                    data: dashboardData.visitorsByRoom.data,
                    backgroundColor: '#764ba2',
                    borderColor: '#ffffff',
                    borderWidth: 0,
                    borderRadius: 10,
                    barThickness: 40
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        padding: 15,
                        titleFont: { size: 15, weight: '600', family: 'Poppins' },
                        bodyFont: { size: 12, family: 'Poppins' },
                        cornerRadius: 8,
                        callbacks: {
                            afterBody: function(context) {
                                if (!context || !context[0]) return '';
                                const roomNumber = context[0].label;
                                const visitors = visitorDetails[roomNumber] || visitorDetails[String(roomNumber)] || [];
                                if (!visitors.length) return '';
                                const lines = ['─────────────', 'Visitors:'];
                                visitors.forEach(v => {
                                    const fname = (v.first_name || '').trim();
                                    const onames = (v.other_names || '').trim();
                                    const fullName = (fname + ' ' + onames).trim();
                                    lines.push('  • ' + (fullName || 'Unknown') + (v.phone ? ' (' + v.phone + ')' : ''));
                                });
                                return lines;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { 
                                weight: '500',
                                family: 'Poppins',
                                size: 12
                            },
                            color: '#64748b',
                            padding: 10,
                            stepSize: 1
                        }
                    },
                    x: {
                        border: {
                            display: false
                        },
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { 
                                weight: '600',
                                family: 'Poppins',
                                size: 12
                            },
                            color: '#475569',
                            padding: 10
                        }
                    }
                }
            }
        });
    })();

    // Daily Visitors Line Chart
    (function(){
        const canvas = document.getElementById('dailyVisitorsChart');
        if (!canvas) {
            console.error('dailyVisitorsChart canvas element not found!');
            return;
        }
        
        console.log('Daily Visitors Data:', dashboardData.dailyVisitors);
        
        const ctx = canvas.getContext('2d');
        new Chart(ctx, {
            type: 'line',
            data: {
                labels: dashboardData.dailyVisitors.labels,
                datasets: [{
                    label: 'Visitors',
                    data: dashboardData.dailyVisitors.data,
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
                maintainAspectRatio: true,
                plugins: {
                    legend: {
                        display: false
                    },
                    tooltip: {
                        backgroundColor: 'rgba(30, 41, 59, 0.95)',
                        padding: 15,
                        titleFont: { size: 15, weight: '600', family: 'Poppins' },
                        bodyFont: { size: 13, family: 'Poppins' },
                        cornerRadius: 8,
                        displayColors: false,
                        callbacks: {
                            label: function(context) {
                                return 'Visitors: ' + context.parsed.y;
                            }
                        }
                    }
                },
                scales: {
                    y: {
                        beginAtZero: true,
                        border: {
                            display: false
                        },
                        grid: {
                            color: 'rgba(148, 163, 184, 0.1)',
                            drawBorder: false
                        },
                        ticks: {
                            font: { 
                                weight: '500',
                                family: 'Poppins',
                                size: 12
                            },
                            color: '#64748b',
                            padding: 10,
                            stepSize: 1
                        }
                    },
                    x: {
                        border: {
                            display: false
                        },
                        grid: {
                            display: false
                        },
                        ticks: {
                            font: { 
                                weight: '600',
                                family: 'Poppins',
                                size: 12
                            },
                            color: '#475569',
                            padding: 10
                        }
                    }
                }
            }
        });
    })();
</script>

@endsection