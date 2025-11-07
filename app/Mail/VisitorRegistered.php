<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
// use Illuminate\Contracts\Queue\ShouldQueue; // optionally implement for queues

class VisitorRegistered extends Mailable
{
    use Queueable, SerializesModels;

    public $visitor;

    /**
     * Create a new message instance.
     */
    public function __construct($visitor)
    {
        $this->visitor = $visitor;
    }

    /**
     * Build the message.
     */
    public function build()
    {
        return $this->subject('Visitor Registration Confirmation')
                    ->view('emails.visitor_registered')
                    ->with([
                        'visitor' => $this->visitor,
                    ]);
    }
}
