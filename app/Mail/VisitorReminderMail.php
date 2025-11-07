<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class VisitorReminderMail extends Mailable
{
    use Queueable, SerializesModels;

    public $visitor;
    public $minutesRemaining;

    public function __construct($visitor, $minutesRemaining)
    {
        $this->visitor = $visitor;
        $this->minutesRemaining = $minutesRemaining;
    }

    public function build()
    {
        return $this->subject('Sign-out reminder')
            ->view('emails.visitor_reminder')
            ->with([
                'visitor' => $this->visitor,
                'minutesRemaining' => $this->minutesRemaining,
            ]);
    }
}
