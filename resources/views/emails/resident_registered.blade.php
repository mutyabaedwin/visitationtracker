<!doctype html>
<html>
<head>
    <meta charset="utf-8">
    <title>Registration Details</title>
    <style>
        body { font-family: Arial, Helvetica, sans-serif; color: #222; }
        .container { max-width: 640px; margin: 0 auto; padding: 16px; }
        .header { background:#222;color:#fff;padding:12px;border-radius:4px }
        .content { background:#f8f8f8;padding:16px;border-radius:4px;margin-top:8px }
        .field { margin-bottom:8px }
        .label { font-weight:700 }
    </style>
</head>
<body>
<div class="container">
    <div class="header">
        <h2 style="margin:0">Registration Confirmation</h2>
    </div>

    <div class="content">
        <p>Dear {{ $resident->first_name }} {{ $resident->other_names }},</p>

        <p>Your account has been created by the administrator. Below are your registered details:</p>

        <div class="field"><span class="label">Full name:</span> {{ $resident->first_name }} {{ $resident->other_names }}</div>
        <div class="field"><span class="label">Room:</span> {{ $resident->room_number ?? $resident->room ?? 'N/A' }}</div>
        <div class="field"><span class="label">Phone:</span> {{ $resident->phone ?? 'N/A' }}</div>
        <div class="field"><span class="label">Email:</span> {{ $resident->email ?? 'N/A' }}</div>
        <div class="field"><span class="label">National ID:</span> {{ $resident->national_id ?? 'N/A' }}</div>
        <div class="field"><span class="label">Registered at:</span> {{ optional($resident->created_at)->toDateTimeString() ?? now()->toDateTimeString() }}</div>

        @if(!empty($resident->photo_path))
            <div class="field"><span class="label">Photo:</span> Attached to your account (accessed via the app).</div>
        @endif

        <p>If any information is incorrect, please contact the administration.</p>

        <p>Best regards,<br>Administration</p>
    </div>
</div>
</body>
</html>
