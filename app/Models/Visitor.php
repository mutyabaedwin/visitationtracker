<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Visitor extends Model
{
    use HasFactory;

    const DAILY_VISITOR_LIMIT = 5;

    public static function getTodayVisitorCount($roomNumber)
    {
        return static::where('visited_room_number', $roomNumber)
            ->whereDate('created_at', today())
            ->count();
    }

    protected $fillable = [
        'first_name',
        'other_names',
        'phone',
        'address',
        'visited_first_name',
        'visited_other_names',
        'visited_room_number',
        'verified',
        'time_in',
        'time_out',
        'on_time',
    ];

    protected $casts = [
        'verified' => 'boolean',
    ];

    public function notifications()
    {
        return $this->hasMany(VisitorNotification::class);
    }
}
