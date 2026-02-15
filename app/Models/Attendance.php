<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Carbon\Carbon;

class Attendance extends Model
{
    use HasFactory;

    protected $fillable = [
        'activity_id',
        'member_id',
        'status',
        'checked_in_at',
        'checked_out_at',
        'remarks',
        'recorded_by'
    ];

    protected $casts = [
        'checked_in_at' => 'datetime',
        'checked_out_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime'
    ];

    protected $dates = [
        'checked_in_at',
        'checked_out_at',
        'created_at',
        'updated_at'
    ];

    /**
     * Get the activity that owns the attendance.
     */
    public function activity(): BelongsTo
    {
        return $this->belongsTo(Activity::class);
    }

    /**
     * Get the member that owns the attendance.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the user who recorded the attendance.
     */
    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Scope a query to only include today's attendance.
     */
    public function scopeToday($query)
    {
        return $query->whereDate('created_at', Carbon::today());
    }

    /**
     * Scope a query to only include this week's attendance.
     */
    public function scopeThisWeek($query)
    {
        return $query->whereBetween('created_at', [Carbon::now()->startOfWeek(), Carbon::now()->endOfWeek()]);
    }

    /**
     * Scope a query to only include this month's attendance.
     */
    public function scopeThisMonth($query)
    {
        return $query->whereMonth('created_at', Carbon::now()->month)
                     ->whereYear('created_at', Carbon::now()->year);
    }

    /**
     * Scope a query to filter by activity.
     */
    public function scopeForActivity($query, $activityId)
    {
        return $query->where('activity_id', $activityId);
    }

    /**
     * Scope a query to filter by member.
     */
    public function scopeForMember($query, $memberId)
    {
        return $query->where('member_id', $memberId);
    }

    /**
     * Scope a query to filter by status.
     */
    public function scopeWithStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include present members.
     */
    public function scopePresent($query)
    {
        return $query->where('status', 'present');
    }

    /**
     * Scope a query to only include absent members.
     */
    public function scopeAbsent($query)
    {
        return $query->where('status', 'absent');
    }

    /**
     * Get the status badge class.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'present' => 'success',
            'absent' => 'danger',
            'late' => 'warning',
            'excused' => 'info',
            default => 'secondary'
        };
    }

    /**
     * Get the status icon.
     */
    public function getStatusIconAttribute(): string
    {
        return match($this->status) {
            'present' => 'check-circle',
            'absent' => 'times-circle',
            'late' => 'clock',
            'excused' => 'calendar-check',
            default => 'circle'
        };
    }

    /**
     * Get formatted check-in time.
     */
    public function getFormattedCheckInAttribute(): string
    {
        return $this->checked_in_at ? $this->checked_in_at->format('H:i') : '-';
    }

    /**
     * Get formatted check-out time.
     */
    public function getFormattedCheckOutAttribute(): string
    {
        return $this->checked_out_at ? $this->checked_out_at->format('H:i') : '-';
    }

    /**
     * Get duration of attendance.
     */
    public function getDurationAttribute(): ?string
    {
        if ($this->checked_in_at && $this->checked_out_at) {
            $duration = $this->checked_in_at->diffInMinutes($this->checked_out_at);
            $hours = floor($duration / 60);
            $minutes = $duration % 60;
            return $hours > 0 ? "{$hours}h {$minutes}m" : "{$minutes}m";
        }
        return null;
    }

    /**
     * Check if member checked in.
     */
    public function getIsCheckedInAttribute(): bool
    {
        return !is_null($this->checked_in_at);
    }

    /**
     * Check if member checked out.
     */
    public function getIsCheckedOutAttribute(): bool
    {
        return !is_null($this->checked_out_at);
    }
}