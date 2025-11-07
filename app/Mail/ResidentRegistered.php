<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;
use App\Models\Resident;

class ResidentRegistered extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * @var Resident
     */
    public $resident;

    /**
     * Create a new message instance.
     *
     * @param Resident $resident
     */
    public function __construct(Resident $resident)
    {
        $this->resident = $resident;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        return $this->subject('Your registration details')
                    ->view('emails.resident_registered')
                    ->with(['resident' => $this->resident]);
    }
}
