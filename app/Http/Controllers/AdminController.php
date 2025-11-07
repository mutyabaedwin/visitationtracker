<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use App\Models\Admin;

class AdminController extends Controller
{
    public function create()
    {
        return view('admins.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'username' => 'required|string',
            'email' => 'nullable|email|unique:admins,email',
            'password' => 'required|string|confirmed',
            'photo' => 'nullable|image|max:5120',
        ]);
        // store uploaded photo if provided
        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('admins', 'public');
        }

        // create admin in database
        Admin::create([
            'username' => $request->username,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'photo' => $photoPath,
        ]);

        // keep JSON file for backward compatibility (append)
        try {
            $adminsPath = storage_path('app/admins.json');
            $admins = [];
            if (file_exists($adminsPath)) {
                $admins = json_decode(file_get_contents($adminsPath), true) ?? [];
            }
            $admins[] = [
                'username' => $request->username,
                'email' => $request->email,
                'password' => Hash::make($request->password),
                'photo' => $photoPath,
            ];
            file_put_contents($adminsPath, json_encode($admins, JSON_PRETTY_PRINT));
        } catch (\Exception $e) {
            // ignore write failures
        }

        return redirect()->route('admin.create')->with('success', 'Administrator added.');
    }

    // list admins
    public function index()
    {
        $admins = Admin::orderBy('username')->get();
        return view('admins.index', compact('admins'));
    }

    public function edit(Admin $admin)
    {
        return view('admins.edit', compact('admin'));
    }

    public function update(Request $request, Admin $admin)
    {
        $request->validate([
            'username' => 'required|string',
            'password' => 'nullable|string|confirmed',
            'photo' => 'nullable|image|max:5120',
        ]);

        if ($request->hasFile('photo')) {
            $photoPath = $request->file('photo')->store('admins', 'public');
            $admin->photo = $photoPath;
        }

        $admin->username = $request->username;
        if ($request->filled('password')) {
            $admin->password = Hash::make($request->password);
        }
        $admin->save();

        return redirect()->route('admin.index')->with('success', 'Administrator updated.');
    }

    public function destroy(Admin $admin)
    {
        $admin->delete();
        return redirect()->route('admin.index')->with('success', 'Administrator removed.');
    }

    // list visitor notifications
    public function notifications()
    {
        $notifications = \App\Models\VisitorNotification::with('visitor')->orderByDesc('created_at')->get();
        return view('admins.notifications', compact('notifications'));
    }

    // resend a notification (email/SMS) for a given visitor notification id
    public function resendNotification($id)
    {
        $note = \App\Models\VisitorNotification::with('visitor')->findOrFail($id);
        $visitor = $note->visitor;

        // compute minutes remaining based on deadline
    $deadline = \Carbon\Carbon::createFromFormat('H:i', config('visitation.sign_out_deadline', '23:00'))->setDate(now()->year, now()->month, now()->day);
        $minutesRemaining = max(0, $deadline->diffInMinutes(now()));

        // resend mails
        try {
            $residents = \App\Models\Resident::where('room_number', $visitor->visited_room_number)->get();
            foreach ($residents as $resident) {
                if (!empty($resident->email)) {
                    \Illuminate\Support\Facades\Mail::to($resident->email)->send(new \App\Mail\ResidentVisitorTimeWarning($resident, $visitor, $minutesRemaining));
                }
            }

            if (!empty($visitor->email)) {
                \Illuminate\Support\Facades\Mail::to($visitor->email)->send(new \App\Mail\VisitorReminderMail($visitor, $minutesRemaining));
            }

            if (!empty($visitor->phone)) {
                (new \App\Services\SmsSender())->send($visitor->phone, "Reminder: you have {$minutesRemaining} minute(s) to sign out.");
            }

            // record a new notification entry
            \App\Models\VisitorNotification::create([
                'visitor_id' => $visitor->id,
                'message' => 'Manually resent: ' . $note->message,
            ]);
        } catch (\Exception $e) {
            return back()->with('error', 'Resend failed: ' . $e->getMessage());
        }

        return back()->with('success', 'Notification resent.');
    }
}
