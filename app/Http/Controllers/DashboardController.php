<?php

namespace App\Http\Controllers;

use App\Models\Resident;
use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller
{
    public function index()
    {
        // Basic counts
        $residentsCount = Resident::count();
        $visitorsCount = Visitor::whereDate('created_at', today())->count();

        // Verified vs unverified visitors for today only
        $verifiedCount = Visitor::whereDate('created_at', today())
            ->where('verified', true)
            ->count();
        $unverifiedCount = $visitorsCount - $verifiedCount;

        // Get unverified visitors details for today
        $unverifiedVisitors = Visitor::whereDate('created_at', today())
            ->where('verified', false)
            ->orWhereNull('verified')
            ->select('first_name', 'other_names', 'phone', 'visited_room_number', 'time_in', 'created_at')
            ->orderBy('created_at', 'desc')
            ->get();

        // Residents per room (top 10)
        $residentsByRoom = Resident::select('room_number', DB::raw('count(*) as total'))
            ->groupBy('room_number')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Get rooms that have reached the daily limit
        $roomsAtLimit = DB::table('visitors')
            ->select('visited_room_number')
            ->whereDate('created_at', today())
            ->groupBy('visited_room_number')
            ->havingRaw('COUNT(*) >= ?', [Visitor::DAILY_VISITOR_LIMIT])
            ->pluck('visited_room_number')
            ->toArray();

        // Visitors by visited room (top 10) with visitor details - Today only
        $visitorsByRoom = Visitor::select('visited_room_number as room_number', DB::raw('count(*) as total'))
            ->whereDate('created_at', today())
            ->groupBy('visited_room_number')
            ->orderByDesc('total')
            ->limit(10)
            ->get();

        // Get visitor details for each room - Today only
        $visitorDetails = Visitor::select('visited_room_number', 'first_name', 'other_names', 'phone')
            ->whereDate('created_at', today())
            ->orderBy('visited_room_number')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('visited_room_number');

        // Daily visitors for the last 7 days
        $dailyVisitors = [];
        $dailyVisitorDates = [];
        for ($i = 6; $i >= 0; $i--) {
            $date = today()->copy()->subDays($i);
            $dailyVisitorDates[] = $date->format('M d');
            $dailyVisitors[] = Visitor::whereDate('created_at', $date)->count();
        }

        // Get resident details per room (names and counts)
        $residentDetailsRaw = Resident::select('room_number', 'first_name', 'other_names')
            ->orderBy('room_number')
            ->orderBy('created_at', 'desc')
            ->get()
            ->groupBy('room_number');

        // Derive a summary structure for the view with count, names, and capacity status
        // Capacity inference rules (simple heuristic):
        // - If room number contains 'D' or starts with 'D' -> Double room (capacity 2)
        // - If room number contains 'S' or starts with 'S' -> Single room (capacity 1)
        // - Otherwise assume single room (capacity 1). This can be changed later or driven
        //   by a dedicated rooms table.
        $residentDetails = [];
        foreach ($residentDetailsRaw as $room => $collection) {
            $names = $collection->map(function($r) {
                return trim($r->first_name . ' ' . $r->other_names);
            })->values()->all();

            $count = count($names);

            $capacity = 1; // default single
            $upper = strtoupper($room);
            if (strpos($upper, 'D') !== false) {
                $capacity = 2;
            } elseif (strpos($upper, 'S') !== false) {
                $capacity = 1;
            }

            $status = 'Single';
            if ($capacity === 2) {
                $status = $count > 2 ? 'Overbooked' : ($count === 2 ? 'Full (Double)' : 'Available (Double)');
            } else {
                $status = $count > 1 ? 'Overbooked' : ($count === 1 ? 'Full (Single)' : 'Available (Single)');
            }

            $residentDetails[$room] = [
                'names' => $names,
                'count' => $count,
                'capacity' => $capacity,
                'status' => $status,
            ];
        }

        return view('dashboard', compact(
            'residentsCount',
            'visitorsCount',
            'verifiedCount',
            'unverifiedCount',
            'unverifiedVisitors',
            'residentsByRoom',
            'visitorsByRoom',
            'visitorDetails',
            'residentDetails',
            'roomsAtLimit',
            'dailyVisitors',
            'dailyVisitorDates'
        ));
    }
}
