<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Carbon\Carbon;
use App\Models\Visitor;
use App\Models\Resident;
use App\Models\VisitorNotification;
use Illuminate\Support\Facades\Mail;
use App\Mail\ResidentVisitorTimeWarning;
use App\Mail\VisitorReminderMail;
use App\Services\SmsSender;

class NotifyVisitors extends Command
{
    protected $signature = 'notify:visitors';
    protected $description = 'Notify visitors who are still signed-in at the sign-out warning time (e.g., 22:00).';

    public function handle()
    {
        $this->info('Running NotifyVisitors check...');

        $warningTime = config('visitation.sign_out_warning_time', '22:00');
        $deadlineTime = config('visitation.sign_out_deadline', '23:00');

        $now = Carbon::now();
        $warning = Carbon::createFromFormat('H:i', $warningTime)->setDate($now->year, $now->month, $now->day);
        $deadline = Carbon::createFromFormat('H:i', $deadlineTime)->setDate($now->year, $now->month, $now->day);

        // Only run when current time is at or after the warning time
        if ($now->lt($warning)) {
            $this->info('Current time before warning time. Skipping.');
            return 0;
        }

        $reminderInterval = config('visitation.reminder_interval_minutes', 10);
        $maxReminders = config('visitation.max_reminders', 3);

        // For each visitor who has no time_out and either hasn't been notified yet, or the last notification
        // was at least $reminderInterval minutes ago, and hasn't exceeded max reminders
        $visitors = Visitor::whereNull('time_out')
            ->get()
            ->filter(function ($v) use ($reminderInterval, $maxReminders) {
                $sentCount = \App\Models\VisitorNotification::where('visitor_id', $v->id)->count();
                if ($sentCount >= $maxReminders) return false;
                if (empty($v->notified_at)) return true;
                return $v->notified_at->lte(now()->subMinutes($reminderInterval));
            });

        foreach ($visitors as $visitor) {
            // compute minutes remaining until deadline
            $minutesRemaining = max(0, $deadline->diffInMinutes($now));

            $message = "Dear {$visitor->first_name} {$visitor->other_names}, you have approximately {$minutesRemaining} minute(s) remaining to sign out. Please sign out promptly.";

            // create a visitor notification record
            try {
                VisitorNotification::create([
                    'visitor_id' => $visitor->id,
                    'message' => $message,
                ]);
            } catch (\Exception $e) {
                // ignore DB write failure
            }

            // update visitor as notified (timestamp) to control reminder cadence
            $visitor->notified_at = Carbon::now();
            $visitor->save();

            // Email resident(s) of the room
            $residents = Resident::where('room_number', $visitor->visited_room_number)->get();
            foreach ($residents as $resident) {
                if (!empty($resident->email)) {
                    try {
                        Mail::to($resident->email)->send(new ResidentVisitorTimeWarning($resident, $visitor, $minutesRemaining));
                    } catch (\Exception $e) {
                        // don't fail the loop if mail sending fails
                        $this->error('Failed to send email to ' . $resident->email . ': ' . $e->getMessage());
                    }
                }
            }

            // If visitor has an email address, send them an email reminder as well
            if (!empty($visitor->email)) {
                try {
                    Mail::to($visitor->email)->send(new VisitorReminderMail($visitor, $minutesRemaining));
                } catch (\Exception $e) {
                    $this->error('Failed to send email to visitor: ' . $e->getMessage());
                }
            }

            // If visitor has a phone number and SMS driver configured, send SMS reminder
            if (!empty($visitor->phone)) {
                try {
                    $sms = new SmsSender();
                    $smsMessage = "Hi {$visitor->first_name}, you have {$minutesRemaining} minute(s) left to sign out for room {$visitor->visited_room_number}.";
                    $sms->send($visitor->phone, $smsMessage);
                } catch (\Exception $e) {
                    $this->error('Failed to send SMS to visitor: ' . $e->getMessage());
                }
            }

            // log to console
            $this->info("Notified visitor {$visitor->id} ({$visitor->first_name} {$visitor->other_names}) and emailed residents.");
        }

        $this->info('NotifyVisitors finished.');
        return 0;
    }
}
