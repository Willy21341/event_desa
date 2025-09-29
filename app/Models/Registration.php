<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Registration extends Model
{
    protected $fillable = [
        'event_id',
        'ticket_id',
        'user_id',
        'registration_number',
        'full_name',
        'email',
        'phone',
        'amount_paid',
        'status',
        'payment_status',
        'video_quota',
        'video_quota_used',
        'additional_info',
        'checked_in_at'
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'checked_in_at' => 'datetime',
    ];

    /**
     * Get the event that owns the registration.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the ticket that owns the registration.
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * Get the user that owns the registration.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the payment has been successfully processed
     */
    public function isPaymentConfirmed(): bool
    {
        return $this->status === 'success' ||
            $this->status === 'confirmed' ||
            $this->payment_status === 'success' ||
            $this->payment_status === 'paid' ||
            $this->payment_status === 'settlement' ||
            $this->payment_status === 'capture';
    }

    /**
     * Generate a unique registration number
     */
    public static function generateRegistrationNumber(): string
    {
        $prefix = 'REG-';
        $unique = strtoupper(substr(uniqid(), -6));
        $datetime = date('Ymd');

        return $prefix . $datetime . '-' . $unique;
    }

    /**
     * Get the QR code for this registration
     */
    public function getQrCodeAttribute()
    {
        // Generate QR code using the registration number
        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)
            ->format('svg')
            ->generate($this->registration_number);

        return $qrCode;
    }

    /**
     * Check if the registration is checked in
     */
    public function getIsCheckedInAttribute()
    {
        return $this->checked_in_at !== null;
    }

    /**
     * Check if has available video quota
     */
    public function hasVideoQuota(): bool
    {
        return ($this->video_quota - $this->video_quota_used) > 0;
    }

    /**
     * Get remaining video quota
     */
    public function getRemainingVideoQuota(): int
    {
        return max(0, $this->video_quota - $this->video_quota_used);
    }

    /**
     * Use one video quota
     */
    public function useVideoQuota(): bool
    {
        if (!$this->hasVideoQuota()) {
            return false;
        }

        $this->increment('video_quota_used');
        return true;
    }

    /**
     * Return one video quota (if video is deleted/rejected)
     */
    public function returnVideoQuota(): bool
    {
        if ($this->video_quota_used > 0) {
            $this->decrement('video_quota_used');
            return true;
        }

        return false;
    }

    /**
     * Get the status color for display
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'confirmed' => 'success',
            'cancelled' => 'danger',
            'pending' => 'warning',
            default => 'secondary',
        };
    }

    protected static function boot()
    {
        parent::boot();

        // Listen for model updates
        static::updated(function ($registration) {
            // Check if status changed to confirmed
            if ($registration->isDirty('status') && $registration->status === 'confirmed') {
                // Add 1 video quota every time status becomes confirmed (for both paid and free)
                $registration->video_quota = ($registration->video_quota ?? 0) + 1;
                $registration->saveQuietly(); // Save without triggering events again

                \Illuminate\Support\Facades\Log::info('Video quota incremented by 1 on confirmation', [
                    'registration_id' => $registration->id,
                    'email' => $registration->email,
                    'previous_quota' => ($registration->video_quota ?? 0) - 1,
                    'new_quota' => $registration->video_quota,
                    'increment' => 1
                ]);
            }
        });

        // Listen for model creation (for free registrations that are immediately confirmed)
        static::created(function ($registration) {
            // If created with confirmed status (free registration), add quota immediately
            if ($registration->status === 'confirmed') {
                $registration->video_quota = ($registration->video_quota ?? 0) + 1;
                $registration->saveQuietly();

                \Illuminate\Support\Facades\Log::info('Video quota assigned on free registration creation', [
                    'registration_id' => $registration->id,
                    'email' => $registration->email,
                    'quota' => $registration->video_quota
                ]);
            }
        });
    }
}
