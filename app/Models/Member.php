<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Member extends Model
{
    use SoftDeletes;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'membership_number',
        'first_name',
        'last_name',
        'middle_name',
        'national_id',
        'date_of_birth',
        'phone_number',
        'email',
        'county',
        'sub_county',
        'ward',
        'village',
        'occupation',
        'marital_status',
        'number_of_children',
        'next_of_kin_name',
        'next_of_kin_phone',
        'next_of_kin_relationship',
        'education_level',
        'disability_status',
        'special_skills',
        'photo_path',
        'id_card_path',
        'registration_fee',
        'mpesa_transaction_code',
        'status',
        'membership_type',
        'registration_date',
        'approval_date',
        'approved_by',
        'rejection_reason',
        'notes',
        'approved_at',
        'rejected_at',
        'rejected_by',
        'suspension_reason',
        'suspended_at',
        'suspended_by',
        'suspension_end_at',
        'activated_at',
        'activated_by',
        'last_activity_at',
        'verification_token',
        'verification_token_expires_at',
        'id_card_number',
        'id_card_issued_at',
        'id_card_expires_at',
        'emergency_contact_name',
        'emergency_contact_phone',
        'emergency_contact_relationship',
        'membership_fee',
        'payment_frequency',
        'next_payment_due',
        'last_payment_date',
        'payment_reminder_sent_at',
        'tags',
        'custom_fields',
        'source',
        'source_details',
    ];

    /**
     * The attributes that should be cast.
     *
     * @var array<string, string>
     */
    protected $casts = [
        'date_of_birth' => 'date',
        'registration_date' => 'date',
        'approval_date' => 'date',
        'approved_at' => 'datetime',
        'rejected_at' => 'datetime',
        'suspended_at' => 'datetime',
        'suspension_end_at' => 'datetime',
        'activated_at' => 'datetime',
        'last_activity_at' => 'datetime',
        'id_card_issued_at' => 'datetime',
        'id_card_expires_at' => 'datetime',
        'next_payment_due' => 'datetime',
        'last_payment_date' => 'datetime',
        'payment_reminder_sent_at' => 'datetime',
        'verification_token_expires_at' => 'datetime',
        'registration_fee' => 'decimal:2',
        'membership_fee' => 'decimal:2',
        'number_of_children' => 'integer',
        'tags' => 'json',
        'custom_fields' => 'json',
        'source_details' => 'json',
    ];

    /**
     * The model's default values for attributes.
     *
     * @var array
     */
    protected $attributes = [
        'status' => 'pending',
        'membership_type' => 'regular',
        'membership_number' => null,
    ];

    /**
     * Boot the model.
     */
    protected static function boot()
    {
        parent::boot();

        static::creating(function ($member) {
            if (empty($member->membership_number)) {
                $member->membership_number = static::generateMembershipNumber();
            }
            if (empty($member->registration_date)) {
                $member->registration_date = now();
            }
        });
    }

    /**
     * Generate a unique membership number.
     */
    public static function generateMembershipNumber(): string
    {
        $prefix = 'AMV';
        $year = date('Y');
        $month = date('m');
        
        $lastMember = static::whereYear('created_at', $year)
            ->whereMonth('created_at', $month)
            ->orderBy('id', 'desc')
            ->first();

        if ($lastMember && preg_match('/(\d+)$/', $lastMember->membership_number, $matches)) {
            $sequence = intval($matches[1]) + 1;
        } else {
            $sequence = 1;
        }

        return sprintf('%s-%s%s-%04d', $prefix, $year, $month, $sequence);
    }

    /**
     * Get the member's full name.
     */
    public function getFullNameAttribute(): string
    {
        return trim($this->first_name . ' ' . $this->middle_name . ' ' . $this->last_name);
    }

    /**
     * Get the member's age.
     */
    public function getAgeAttribute(): ?int
    {
        return $this->date_of_birth?->age;
    }

    /**
     * Get the payments for the member.
     */
    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    /**
     * Get the contributions for the member.
     */
    public function contributions(): HasMany
    {
        return $this->hasMany(Contribution::class);
    }

    /**
     * Get the user who approved this member.
     */
    public function approvedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Get the user who rejected this member.
     */
    public function rejectedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rejected_by');
    }

    /**
     * Get the user who suspended this member.
     */
    public function suspendedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'suspended_by');
    }

    /**
     * Get the user who activated this member.
     */
    public function activatedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'activated_by');
    }

    /**
     * Scope a query to only include active members.
     */
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    /**
     * Scope a query to only include pending members.
     */
    public function scopePending($query)
    {
        return $query->where('status', 'pending');
    }

    /**
     * Scope a query to only include suspended members.
     */
    public function scopeSuspended($query)
    {
        return $query->where('status', 'suspended');
    }

    /**
     * Scope a query to only include inactive members.
     */
    public function scopeInactive($query)
    {
        return $query->where('status', 'inactive');
    }

    /**
     * Scope a query to search members.
     */
    public function scopeSearch($query, $search)
    {
        return $query->where(function ($q) use ($search) {
            $q->where('first_name', 'like', "%{$search}%")
              ->orWhere('last_name', 'like', "%{$search}%")
              ->orWhere('middle_name', 'like', "%{$search}%")
              ->orWhere('membership_number', 'like', "%{$search}%")
              ->orWhere('phone_number', 'like', "%{$search}%")
              ->orWhere('national_id', 'like', "%{$search}%")
              ->orWhere('email', 'like', "%{$search}%");
        });
    }

    /**
     * Scope a query to filter by county.
     */
    public function scopeInCounty($query, $county)
    {
        return $query->where('county', $county);
    }

    /**
     * Scope a query to filter by membership type.
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('membership_type', $type);
    }
}