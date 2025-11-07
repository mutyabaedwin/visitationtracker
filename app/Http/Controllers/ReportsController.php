<?php

namespace App\Http\Controllers;

use App\Models\Visitor;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller
{
    public function __construct()
    {
        $this->middleware('admin');
    }

    public function weekly()
    {
        // Get visitors for the last 7 days with details
        $weeklyVisitors = Visitor::select(
                'first_name',
                'other_names',
                'phone',
                'visited_first_name',
                'visited_other_names',
                'visited_room_number',
                'time_in',
                'on_time',
                'created_at'
            )
            ->whereBetween('created_at', [Carbon::now()->subDays(6)->startOfDay(), Carbon::now()->endOfDay()])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group by date for the chart
        $dailyTotals = $weeklyVisitors->groupBy(function($visit) {
            return Carbon::parse($visit->created_at)->format('Y-m-d');
        })->map->count();

        // Get most visited rooms this week
        $topRooms = Visitor::select('visited_room_number', DB::raw('count(*) as visits'))
            ->whereBetween('created_at', [Carbon::now()->subDays(6)->startOfDay(), Carbon::now()->endOfDay()])
            ->groupBy('visited_room_number')
            ->orderByDesc('visits')
            ->limit(5)
            ->get();

            // Format dates for display
        $labels = collect(range(6, 0))->map(function($day) {
            return Carbon::now()->subDays($day)->format('M d');
        });

        // Map visitor counts to dates (fill missing dates with 0)
        $counts = $labels->map(function($date) use ($dailyTotals) {
            $key = Carbon::parse($date)->format('Y-m-d');
            return $dailyTotals[$key] ?? 0;
        });

        return view('reports.weekly', compact('labels', 'counts', 'topRooms', 'weeklyVisitors'));
    }

    public function monthly()
    {
        // Get visitors for the last 30 days with details
        $monthlyVisitors = Visitor::select(
                'first_name',
                'other_names',
                'phone',
                'visited_first_name',
                'visited_other_names',
                'visited_room_number',
                'time_in',
                'on_time',
                'created_at'
            )
            ->whereBetween('created_at', [Carbon::now()->subDays(29)->startOfDay(), Carbon::now()->endOfDay()])
            ->orderBy('created_at', 'desc')
            ->get();

        // Group by date for summary
        $dailyTotals = $monthlyVisitors->groupBy(function($visit) {
            return Carbon::parse($visit->created_at)->format('Y-m-d');
        });

        // Get most visited rooms this month
        $topRooms = Visitor::select('visited_room_number', DB::raw('count(*) as visits'))
            ->whereBetween('created_at', [Carbon::now()->subDays(29)->startOfDay(), Carbon::now()->endOfDay()])
            ->groupBy('visited_room_number')
            ->orderByDesc('visits')
            ->limit(5)
            ->get();

        // Get total visits by week number
        $weeklyTotals = Visitor::select(DB::raw('WEEK(created_at) as week'), DB::raw('count(*) as total'))
            ->whereBetween('created_at', [Carbon::now()->subDays(29)->startOfDay(), Carbon::now()->endOfDay()])
            ->groupBy('week')
            ->orderBy('week')
            ->get();

        // Format dates for weekly labels
        $weekLabels = collect(range(3, 0))->map(function($week) {
            $start = Carbon::now()->subWeeks($week)->startOfWeek()->format('M d');
            $end = Carbon::now()->subWeeks($week)->endOfWeek()->format('M d');
            return "$start - $end";
        });

        // Map weekly totals (fill missing weeks with 0)
        $weekCounts = $weekLabels->map(function($label, $index) use ($weeklyTotals) {
            $weekNum = Carbon::now()->subWeeks(3 - $index)->week;
            $match = $weeklyTotals->firstWhere('week', $weekNum);
            return $match ? $match->total : 0;
        });

        return view('reports.monthly', compact('monthlyVisitors', 'topRooms', 'weekLabels', 'weekCounts'));
    }
}