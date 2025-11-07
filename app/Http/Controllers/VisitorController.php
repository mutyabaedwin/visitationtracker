<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreVisitorRequest;
use App\Models\Resident;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use App\Mail\VisitorRegistered;

class VisitorController extends Controller
{
    public function create()
    {
        return view('visitors.create');
    }

    public function store(StoreVisitorRequest $request)
    {
        $data = $request->validated();

        $first = trim(strtolower($data['visited_first_name']));
        $other = trim(strtolower($data['visited_other_names']));
        $room = trim(strtolower($data['visited_room_number']));

        $matches = Resident::whereRaw('LOWER(TRIM(first_name)) = ?', [$first])
            ->whereRaw('LOWER(TRIM(other_names)) = ?', [$other])
            ->whereRaw('LOWER(TRIM(room_number)) = ?', [$room])
            ->get();

        $data['verified'] = $matches->isNotEmpty();

        // If visitor is not verified, don't record them and show error
        if (!$data['verified']) {
            return back()
                ->withInput()
                ->withErrors(['verification' => 'This visitor cannot be registered as the resident information could not be verified.']);
        }

        // Check if room has reached daily visitor limit
        $visitorCount = Visitor::getTodayVisitorCount($data['visited_room_number']);
        if ($visitorCount >= Visitor::DAILY_VISITOR_LIMIT) {
            return back()
                ->withInput()
                ->withErrors(['limit' => "Room {$data['visited_room_number']} has reached the maximum limit of " . Visitor::DAILY_VISITOR_LIMIT . " visitors for today."]);
        }
        
        // Format the time and check if it's 9:00 AM or later
        $timeIn = \Carbon\Carbon::createFromFormat('H:i', $data['time_in']);
        
        // If time is before 9:00 AM, prevent registration
        if ($timeIn->format('H:i') < '09:00') {
            return back()
                ->withInput()
                ->withErrors(['time_in' => 'Visitors are not allowed to enter before 9:00 AM']);
        }

        $data['time_in'] = $timeIn->format('H:i:s');
        $data['on_time'] = true; // Since we're now enforcing 9:00 AM entry
        
        // create visitor (adjust to your model fields)
        $visitor = Visitor::create($data);

        // send email if email was provided
        if (!empty($visitor->email)) {
            try {
                Mail::to($visitor->email)->send(new VisitorRegistered($visitor));
                // optional: check for failures via Mail::failures() if needed
            } catch (\Exception $e) {
                // log and continue; do not block registration on mail failure
                return redirect()->route('visitors.create')
                    ->withInput()
                    ->with('warning', 'Registered but we could not send confirmation email.');
            }
        }

        return view('visitors.result', [
            'visitor' => $visitor, 
            'matches' => $matches,
            'visiting_hours_message' => !$data['on_time'] ? 'Note: Visiting hours start at 9:00 AM' : null
        ]);
    }
}
