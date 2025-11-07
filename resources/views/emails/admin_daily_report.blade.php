<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>{{ $data['subject'] ?? 'Daily Visitation Report' }}</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color:#222 }
        .container { max-width: 800px; margin: 0 auto; padding: 16px }
        .header { background:#222;color:#fff;padding:12px;border-radius:4px }
        .section { background:#f8f8f8;padding:12px;border-radius:4px;margin-top:8px }
        table { width:100%; border-collapse:collapse }
        th, td { text-align:left; padding:6px; border-bottom:1px solid #e1e1e1 }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="margin:0">{{ $data['subject'] ?? 'Daily Visitation Report' }}</h2>
        <div style="font-size:12px;margin-top:6px">Date: {{ $data['date'] ?? now()->toDateString() }}</div>
    </div>

    <div class="section">
        <h3>Summary</h3>
        <table>
            <tr><th>Total residents</th><td>{{ $data['total_residents'] ?? 0 }}</td></tr>
            <tr><th>Visitors today</th><td>{{ $data['visitors_today'] ?? 0 }}</td></tr>
            <tr><th>Verified visitors (today)</th><td>{{ $data['verified_visitors'] ?? 0 }}</td></tr>
            <tr><th>Unverified visitors (today)</th><td>{{ $data['unverified_visitors'] ?? 0 }}</td></tr>
            <tr><th>New residents (today)</th><td>{{ count($data['new_residents'] ?? []) }}</td></tr>
        </table>
    </div>

    <div class="section">
        <h3>New residents</h3>
        @if(empty($data['new_residents']))
            <div>No new residents today.</div>
        @else
            <table>
                <thead><tr><th>Name</th><th>Room</th><th>Email</th><th>Phone</th></tr></thead>
                <tbody>
                @foreach($data['new_residents'] as $r)
                    <tr>
                        <td>{{ $r->first_name }} {{ $r->other_names }}</td>
                        <td>{{ $r->room_number ?? 'N/A' }}</td>
                        <td>{{ $r->email ?? 'N/A' }}</td>
                        <td>{{ $r->phone ?? 'N/A' }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="section">
        <h3>Top visited rooms (today)</h3>
        @if(empty($data['top_rooms']))
            <div>No visitor activity today.</div>
        @else
            <table>
                <thead><tr><th>Room</th><th>Visitors</th></tr></thead>
                <tbody>
                @foreach($data['top_rooms'] as $row)
                    <tr>
                        <td>{{ $row->visited_room_number }}</td>
                        <td>{{ $row->total }}</td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        @endif
    </div>

    <div class="section">
        <h3>Rooms at daily visitor limit</h3>
        @if(empty($data['rooms_at_limit']))
            <div>No rooms have reached the daily visitor limit.</div>
        @else
            <ul>
                @foreach($data['rooms_at_limit'] as $room)
                    <li>Room {{ $room->visited_room_number }} ({{ $room->total }} visitors)</li>
                @endforeach
            </ul>
        @endif
    </div>

    <p style="margin-top:12px;font-size:13px;color:#666">This is an automated report. Reply to the administration if you need help.</p>
</div>
</body>
</html>
