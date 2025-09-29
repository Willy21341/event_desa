<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class StandBooking extends Model
{
    protected $fillable = [
        'stand_id',
        'event_id',
        'user_id',
        'booking_number',
        'business_name',
        'contact_name',
        'email',
        'phone',
        'description',
        'amount_paid',
        'status',
        'payment_status',
        'additional_info'
    ];

    protected $casts = [
        'amount_paid' => 'decimal:2',
        'additional_info' => 'array',
        'verified_at' => 'datetime'
    ];

    /**
     * Check if the payment has been successfully processed
     */
    public function isPaymentConfirmed(): bool
    {
        return $this->status === 'success' ||
            $this->status === 'confirmed' ||
            $this->payment_status === 'success' ||
            $this->payment_status === 'paid' ||
            $this->payment_status === 'settlement';
    }

    /**
     * Get the stand that owns the booking
     */
    public function stand()
    {
        return $this->belongsTo(Stand::class);
    }

    /**
     * Get the event that owns the booking
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the user that owns the booking
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Generate a unique booking number
     */
    public static function generateBookingNumber(): string
    {
        $prefix = 'STD-';
        $unique = strtoupper(substr(uniqid(), -6));
        $datetime = date('Ymd');

        return $prefix . $datetime . '-' . $unique;
    }

    /**
     * Get the QR code for this stand booking
     */
    public function getQrCodeAttribute()
    {
        // Generate QR code using the booking number
        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)
            ->format('svg')
            ->generate($this->booking_number);

        return $qrCode;
    }

    /**
     * Get QR code as URL
     */
    public function getQrCodeUrlAttribute()
    {
        $svg = $this->qr_code;
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Get payment proof URL
     */
    public function getPaymentProofAttribute()
    {
        if (!$this->additional_info) {
            return null;
        }

        $additionalInfo = $this->additional_info;
        if (is_string($additionalInfo)) {
            $additionalInfo = json_decode($additionalInfo, true);
        }

        return $additionalInfo['payment_proof'] ?? null;
    }



    /**
     * Get reference number (alias for booking number)
     */
    public function getReferenceNumberAttribute()
    {
        return $this->booking_number;
    }

    /**
     * Get status color
     */
    public function getStatusColorAttribute()
    {
        return match ($this->status) {
            'pending' => 'warning',
            'pending_verification' => 'info',
            'confirmed' => 'success',
            'cancelled' => 'danger',
            'completed' => 'primary',
            default => 'secondary',
        };
    }

    /**
     * Get payment status
     */
    public function getPaymentStatusAttribute($value)
    {
        // If the value is already set in the database, return it
        if (!empty($value)) {
            return $value;
        }

        // Otherwise, calculate it based on status and amount_paid (legacy behavior)
        if ($this->status === 'pending') {
            return 'pending';
        } else if ($this->status === 'pending_verification') {
            return 'verification_pending';
        } else if ($this->status === 'cancelled') {
            return 'cancelled';
        } else if ($this->amount_paid >= ($this->stand->price ?? 0)) {
            return 'paid';
        } else {
            return 'partial';
        }
    }

    /**
     * Get payment status color
     */
    public function getPaymentStatusColorAttribute()
    {
        return match ($this->payment_status) {
            'paid' => 'success',
            'partial' => 'warning',
            'unpaid' => 'danger',
            'verification_pending' => 'info',
            'cancelled' => 'secondary',
            default => 'secondary',
        };
    }

    /**
     * Get the business type from additional_info.
     */
    public function getBusinessTypeAttribute()
    {
        if (!$this->additional_info) {
            return null;
        }

        if (is_string($this->additional_info)) {
            $info = json_decode($this->additional_info, true);
        } else {
            $info = $this->additional_info;
        }

        return $info['business_type'] ?? null;
    }

    /**
     * Get notes from additional_info.
     */
    public function getNotesAttribute()
    {
        if (!$this->additional_info) {
            return null;
        }

        if (is_string($this->additional_info)) {
            $info = json_decode($this->additional_info, true);
        } else {
            $info = $this->additional_info;
        }

        return $info['notes'] ?? null;
    }

    /**
     * Get payment method from additional_info.
     */
    public function getPaymentMethodAttribute()
    {
        if (!$this->additional_info) {
            return null;
        }

        if (is_string($this->additional_info)) {
            $info = json_decode($this->additional_info, true);
        } else {
            $info = $this->additional_info;
        }

        return $info['payment_method'] ?? null;
    }

    /**
     * Get business name with special handling
     */
    public function getBusinessNameAttribute($value)
    {
        // If the value is null or empty, try to get from additional_info
        if (empty($value) && !empty($this->additional_info)) {
            $additionalInfo = $this->additional_info;
            if (is_string($additionalInfo)) {
                $additionalInfo = json_decode($additionalInfo, true);
            }
            return $additionalInfo['business_name'] ?? '[No Business Name]';
        }

        return $value ?: '[No Business Name]';
    }

    /**
     * Alias for business_name for backward compatibility
     */
    public function getCompanyNameAttribute()
    {
        return $this->business_name;
    }

    /**
     * Get participant email
     */
    public function getParticipantEmail()
    {
        return $this->email;
    }
}
