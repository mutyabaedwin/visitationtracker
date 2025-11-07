<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Visitor Registration</title>
</head>
<body>
    <h2>Visitor Registration Confirmation</h2>
    <p>Dear {{ $visitor->first_name }} {{ $visitor->other_names ?? '' }},</p>

    <p>Thank you for registering your visit. Here are the details we received:</p>

    <ul>
        <li>Phone: {{ $visitor->phone ?? 'N/A' }}</li>
        <li>Address: {{ $visitor->address ?? 'N/A' }}</li>
        <li>Time In: {{ $visitor->time_in ?? 'N/A' }}</li>
        <li>Visiting: {{ $visitor->visited_first_name ?? '' }} {{ $visitor->visited_other_names ?? '' }} (Room {{ $visitor->visited_room_number ?? 'N/A' }})</li>
    </ul>

    <p>If you need to change anything please contact reception.</p>

    <p>Regards,<br>Visitation Team</p>
</body>
</html>
