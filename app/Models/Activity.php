<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Activity extends Model
{
    /**
 * Sync attendance with the attendance JSON field.
 */
public function syncAttendance()
{
    $attendances = $this->attendances()
        ->get()
        ->map(function($attendance) {
            return [
                'member_id' => $attendance->member_id,
                'status' => $attendance->status,
                'checked_in_at' => $attendance->checked_in_at,
                'checked_out_at' => $attendance->checked_out_at,
                'remarks' => $attendance->remarks
            ];
        })
        ->values()
        ->toArray();

    $this->attendance = $attendances;
    $this->saveQuietly();
}

/**
 * Get the attendances for the activity.
 */
public function attendances()
{
    return $this->hasMany(Attendance::class);
}
}
