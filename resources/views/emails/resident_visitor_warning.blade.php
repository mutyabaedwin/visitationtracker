<p>Dear {{ $resident->first_name }} {{ $resident->other_names }},</p>

<p>This is to inform you that your visitor <strong>{{ $visitor->first_name }} {{ $visitor->other_names }}</strong> (phone: {{ $visitor->phone }}) who visited room <strong>{{ $visitor->visited_room_number }}</strong> is still signed in.</p>

<p>They have approximately <strong>{{ $minutesRemaining }}</strong> minute(s) remaining to sign out.</p>

<p>Please remind your visitor to sign out promptly. Thank you.</p>

<p>— Visitation Tracking System</p>
