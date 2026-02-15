<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Builder;

class Contribution extends Model
{
    use HasFactory;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'member_id',
        'contribution_type',
        'amount',
        'month',
        'year',
        'due_date',
        'payment_date',
        'status',
        'transaction_reference',
        'notes',
        'recorded_by',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'amount' => 'decimal:2',
        'due_date' => 'date',
        'payment_date' => 'date',
        'year' => 'integer',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'status' => 'pending',
    ];

    /**
     * Get the member that owns the contribution.
     */
    public function member(): BelongsTo
    {
        return $this->belongsTo(Member::class);
    }

    /**
     * Get the user who recorded the contribution.
     */
    public function recorder(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by');
    }

    /**
     * Get the payment associated with this contribution.
     */
    public function payment()
    {
        return $this->hasOne(Payment::class, 'reference', 'transaction_reference')
            ->where('payment_method', 'contribution');
    }

    /**
     * Scope a query to only include pending contributions.
     */
    public function scopePending(Builder $query): Builder
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include paid contributions.
     */
    public function scopePaid(Builder $query): Builder
    {
        return $query->where('status', 'paid');
    }

    /**
     * Scope a query to only include overdue contributions.
     */
    public function scopeOverdue(Builder $query): Builder
    {
        return $query->where('status', 'overdue')
            ->orWhere(function ($q) {
                $q->where('status', 'pending')
                  ->where('due_date', '<', now());
            });
    }

    /**
     * Scope a query to only include waived contributions.
     */
    public function scopeWaived(Builder $query): Builder
    {
        return $query->where('status', 'waived');
    }

    /**
     * Scope a query to filter by member.
     */
    public function scopeForMember(Builder $query, $memberId): Builder
    {
        return $query->where('member_id', $memberId);
    }

    /**
     * Scope a query to filter by month and year.
     */
    public function scopeForPeriod(Builder $query, $month, $year): Builder
    {
        return $query->where('month', $month)->where('year', $year);
    }

    /**
     * Scope a query to filter by contribution type.
     */
    public function scopeOfType(Builder $query, $type): Builder
    {
        return $query->where('contribution_type', $type);
    }

    /**
     * Get the month name attribute.
     */
    public function getMonthNameAttribute(): string
    {
        return date('F', mktime(0, 0, 0, (int)$this->month, 1));
    }

    /**
     * Get the formatted amount attribute.
     */
    public function getFormattedAmountAttribute(): string
    {
        return 'KSh ' . number_format($this->amount, 2);
    }

    /**
     * Get the status badge class attribute.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match($this->status) {
            'paid' => 'bg-success',
            'pending' => 'bg-warning',
            'overdue' => 'bg-danger',
            'waived' => 'bg-secondary',
            default => 'bg-info'
        };
    }

    /**
     * Mark contribution as paid.
     */
    public function markAsPaid($reference = null, $paymentDate = null): bool
    {
        $this->status = 'paid';
        $this->payment_date = $paymentDate ?? now();
        
        if ($reference) {
            $this->transaction_reference = $reference;
        }
        
        return $this->save();
    }

    /**
     * Mark contribution as waived.
     */
    public function markAsWaived($notes = null): bool
    {
        $this->status = 'waived';
        
        if ($notes) {
            $this->notes = $this->notes . "\nWaived: " . $notes;
        }
        
        return $this->save();
    }

    /**
     * Check if contribution is overdue.
     */
    public function isOverdue(): bool
    {
        return $this->status === 'pending' && $this->due_date->isPast();
    }

    /**
     * Update overdue status.
     */
    public function updateOverdueStatus(): bool
    {
        if ($this->isOverdue()) {
            $this->status = 'overdue';
            return $this->save();
        }
        
        return false;
    }

    /**
     * Get contribution types.
     */
    public static function getTypes(): array
    {
        return [
            'monthly' => 'Monthly Contribution',
            'special' => 'Special Contribution',
            'welfare' => 'Welfare Contribution',
            'development' => 'Development Contribution',
        ];
    }

    /**
     * Get months list.
     */
    public static function getMonths(): array
    {
        return [
            '1' => 'January',
            '2' => 'February',
            '3' => 'March',
            '4' => 'April',
            '5' => 'May',
            '6' => 'June',
            '7' => 'July',
            '8' => 'August',
            '9' => 'September',
            '10' => 'October',
            '11' => 'November',
            '12' => 'December',
        ];
    }

    /**
     * Get statuses list.
     */
    public static function getStatuses(): array
    {
        return [
            'pending' => 'Pending',
            'paid' => 'Paid',
            'overdue' => 'Overdue',
            'waived' => 'Waived',
        ];
    }
}