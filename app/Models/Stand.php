<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Stand extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'description',
        'price',
        'quantity',
        'booked',
        'size',
        'location',
        'is_active',
        'sales_start',
        'sales_end',
        'facilities',
        'map_coordinates',
        'image'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'sales_start' => 'datetime',
        'sales_end' => 'datetime'
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        static::creating(function ($stand) {
            static::validateSalesEndDate($stand);
        });

        static::updating(function ($stand) {
            static::validateSalesEndDate($stand);
        });
    }

    /**
     * Validate that sales_end doesn't exceed event end date
     */
    protected static function validateSalesEndDate($stand)
    {
        if ($stand->sales_end && $stand->event_id) {
            $event = Event::find($stand->event_id);
            if ($event && $event->end_date && $stand->sales_end > $event->end_date) {
                throw new \InvalidArgumentException('Tanggal berakhir penjualan stand tidak boleh melebihi tanggal berakhir event');
            }
        }
    }

    /**
     * Get the event that owns the stand
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the bookings for the stand
     */
    public function bookings()
    {
        return $this->hasMany(StandBooking::class);
    }

    /**
     * Check if the stand is available
     */
    public function isAvailable(): bool
    {
        // Check if stand is active
        if (!$this->is_active) {
            return false;
        }

        // Check if stand is fully booked
        if ($this->quantity > 0 && $this->booked >= $this->quantity) {
            return false;
        }

        // Check if sales have started
        if ($this->sales_start && now() < $this->sales_start) {
            return false;
        }

        // Check if sales have ended
        if ($this->sales_end && now() > $this->sales_end) {
            return false;
        }

        return true;
    }

    /**
     * Get available stands count
     */
    public function getAvailableCount(): int
    {
        if ($this->quantity === 0) { // Unlimited stands
            return PHP_INT_MAX;
        }

        return max(0, $this->quantity - $this->booked);
    }

    /**
     * Get the is_available attribute (alias for isAvailable method)
     */
    public function getIsAvailableAttribute(): bool
    {
        return $this->isAvailable();
    }
}
