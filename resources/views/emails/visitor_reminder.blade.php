<p>Dear {{ $visitor->first_name }} {{ $visitor->other_names }},</p>

<p>This is a reminder that you are still signed in for room <strong>{{ $visitor->visited_room_number }}</strong>.</p>

<p>You have approximately <strong>{{ $minutesRemaining }}</strong> minute(s) remaining to sign out. Please proceed to sign out promptly.</p>

<p>— Visitation Tracking System</p>
