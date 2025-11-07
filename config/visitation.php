<?php

return [
    // Time to warn visitors (24-hour H:i format)
    'sign_out_warning_time' => env('VISITATION_SIGN_OUT_WARNING_TIME', '22:00'),

    // Sign-out deadline time (24-hour H:i format). Minutes remaining are calculated against this.
    'sign_out_deadline' => env('VISITATION_SIGN_OUT_DEADLINE', '23:00'),

    // Reminder behavior
    // How many minutes between repeated reminders (only applies if visitor still signed in)
    'reminder_interval_minutes' => env('VISITATION_REMINDER_INTERVAL_MINUTES', 10),
    // Maximum number of reminders to send per visitor
    'max_reminders' => env('VISITATION_MAX_REMINDERS', 3),

    // SMS settings (driver: 'log' or 'twilio')
    'sms' => [
        'driver' => env('VISITATION_SMS_DRIVER', 'log'),
        'twilio' => [
            'sid' => env('TWILIO_SID'),
            'token' => env('TWILIO_TOKEN'),
            'from' => env('TWILIO_FROM'),
        ],
    ],
];
