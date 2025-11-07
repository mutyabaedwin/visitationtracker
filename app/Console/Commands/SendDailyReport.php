<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\Resident;
use App\Models\Visitor;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\DB;
use App\Mail\AdminDailyReport;

class SendDailyReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'report:daily {--to=}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Send daily visitation report to administrators';

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Gathering daily report data...');

        $date = today()->toDateString();

        $totalResidents = Resident::count();

        $visitorsToday = Visitor::whereDate('created_at', today());
        $visitorsCount = $visitorsToday->count();
        $verifiedVisitors = (clone $visitorsToday)->where('verified', true)->count();
        $unverifiedVisitors = $visitorsCount - $verifiedVisitors;

        $newResidents = Resident::whereDate('created_at', today())->get();

        // Top visited rooms today
        $topRooms = Visitor::select('visited_room_number', DB::raw('count(*) as total'))
            ->whereDate('created_at', today())
            ->groupBy('visited_room_number')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Rooms that reached or exceeded daily limit
        $roomsAtLimit = Visitor::select('visited_room_number', DB::raw('count(*) as total'))
            ->whereDate('created_at', today())
            ->groupBy('visited_room_number')
            ->having('total', '>=', Visitor::DAILY_VISITOR_LIMIT)
            ->get();

        $data = [
            'date' => $date,
            'subject' => "Daily Visitation Report: {$date}",
            'total_residents' => $totalResidents,
            'visitors_today' => $visitorsCount,
            'verified_visitors' => $verifiedVisitors,
            'unverified_visitors' => $unverifiedVisitors,
            'new_residents' => $newResidents,
            'top_rooms' => $topRooms,
            'rooms_at_limit' => $roomsAtLimit,
        ];

        $mailable = new AdminDailyReport($data);

        // Determine recipients: option --to or ADMIN_EMAILS env or mail.from.address
        $toOption = $this->option('to');
        $recipients = [];
        if ($toOption) {
            $recipients = array_map('trim', explode(',', $toOption));
        } else {
            $envList = env('ADMIN_EMAILS');
            if ($envList) {
                $recipients = array_map('trim', explode(',', $envList));
            } else {
                $defaultFrom = config('mail.from.address');
                if ($defaultFrom) {
                    $recipients = [$defaultFrom];
                }
            }
        }

        if (empty($recipients)) {
            $this->error('No admin recipients configured. Set ADMIN_EMAILS in .env or pass --to=2300700481@mubs.ac.ug');
            return 1;
        }

        foreach ($recipients as $email) {
            try {
                Mail::to($email)->send($mailable);
                $this->info("Sent report to {$email}");
            } catch (\Exception $e) {
                $this->error("Failed to send report to {$email}: " . $e->getMessage());
            }
        }

        $this->info('Daily report command completed.');
        return 0;
    }
}
