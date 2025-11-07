<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Carbon\Carbon;
use Illuminate\Http\Request;

class VisitorSignOutController extends Controller
{
    public function showSignOut()
    {
        // Get visitors who haven't signed out yet (time_out is null)
        $activeVisitors = Visitor::whereNull('time_out')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('visitors.sign-out', compact('activeVisitors'));
    }

    public function signOut(Request $request)
    {
        $request->validate([
            'visitor_id' => 'required|exists:visitors,id',
            'time_out' => [
                'required',
                'date_format:H:i',
                function ($attribute, $value, $fail) {
                    // Convert to 24-hour format for comparison
                    if ($value > '23:59') {
                        $fail('Sign-out time cannot be after 11:59 PM');
                    }
                }
            ]
        ]);

        $visitor = Visitor::findOrFail($request->visitor_id);

        // Don't allow signing out if already signed out
        if ($visitor->time_out) {
            return back()->withErrors(['visitor_id' => 'This visitor has already signed out.']);
        }

        // Ensure sign-out time is not before the recorded check-in (created_at)
        $checkIn = Carbon::parse($visitor->created_at);
        // Build a DateTime for sign-out on the same day as check-in
        $signOutDt = Carbon::createFromFormat('Y-m-d H:i', $checkIn->format('Y-m-d') . ' ' . $request->time_out);

        if ($signOutDt->lt($checkIn)) {
            return back()->withErrors(['time_out' => 'Sign-out time cannot be before the recorded check-in time.']);
        }

        // Ensure sign-out is not after 23:59 of the check-in day
        $endOfDay = Carbon::createFromFormat('Y-m-d H:i:s', $checkIn->format('Y-m-d') . ' 23:59:59');
        if ($signOutDt->gt($endOfDay)) {
            return back()->withErrors(['time_out' => 'Sign-out time cannot be after 11:59 PM']);
        }

        $visitor->time_out = $request->time_out;
        $visitor->save();

        return redirect()->route('visitors.sign-out')
            ->with('success', 'Successfully signed out at ' . Carbon::parse($request->time_out)->format('h:i A'));
    }
}