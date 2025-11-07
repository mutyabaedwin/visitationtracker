<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class ResidentVisitorTimeWarning extends Mailable
{
    use Queueable, SerializesModels;

    public $resident;
    public $visitor;
    public $minutesRemaining;

    public function __construct($resident, $visitor, $minutesRemaining)
    {
        $this->resident = $resident;
        $this->visitor = $visitor;
        $this->minutesRemaining = $minutesRemaining;
    }

    public function build()
    {
        return $this->subject('Visitor Time Warning')
            ->view('emails.resident_visitor_warning')
            ->with([
                'resident' => $this->resident,
                'visitor' => $this->visitor,
                'minutesRemaining' => $this->minutesRemaining,
            ]);
    }
}
