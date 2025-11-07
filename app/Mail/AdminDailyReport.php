<?php

namespace App\Mail;

use Illuminate\Bus\Queueable;
use Illuminate\Mail\Mailable;
use Illuminate\Queue\SerializesModels;

class AdminDailyReport extends Mailable
{
    use Queueable, SerializesModels;

    /**
     * Report data array
     * @var array
     */
    public $data;

    /**
     * Create a new message instance.
     *
     * @param array $data
     */
    public function __construct(array $data = [])
    {
        $this->data = $data;
    }

    /**
     * Build the message.
     *
     * @return $this
     */
    public function build()
    {
        $subject = $this->data['subject'] ?? 'Daily Visitation Report';
        return $this->subject($subject)
                    ->view('emails.admin_daily_report')
                    ->with(['data' => $this->data]);
    }
}
