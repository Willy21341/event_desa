<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Ticket extends Model
{
    protected $fillable = [
        'event_id',
        'name',
        'description',
        'price',
        'quantity',
        'sold',
        'type',
        'sales_start',
        'sales_end',
        'is_active'
    ];

    protected $casts = [
        'price' => 'decimal:2',
        'is_active' => 'boolean',
        'sales_start' => 'datetime',
        'sales_end' => 'datetime',
    ];

    /**
     * The "booted" method of the model.
     */
    protected static function booted()
    {
        static::creating(function ($ticket) {
            static::validateSalesEndDate($ticket);
        });

        static::updating(function ($ticket) {
            static::validateSalesEndDate($ticket);
        });
    }

    /**
     * Validate that sales_end doesn't exceed event end date
     */
    protected static function validateSalesEndDate($ticket)
    {
        if ($ticket->sales_end && $ticket->event_id) {
            $event = Event::find($ticket->event_id);
            if ($event && $event->end_date && $ticket->sales_end > $event->end_date) {
                throw new \InvalidArgumentException('Tanggal berakhir penjualan tiket tidak boleh melebihi tanggal berakhir event');
            }
        }
    }

    /**
     * Get the event that owns the ticket.
     */
    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the registrations for the ticket.
     */
    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class);
    }

    /**
     * Check if the ticket is available.
     */
    public function isAvailable(): bool
    {
        // Check if ticket is active
        if (!$this->is_active) {
            return false;
        }

        // Check if ticket is sold out
        if ($this->quantity > 0 && $this->sold >= $this->quantity) {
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
     * Get available tickets count
     */
    public function getAvailableCount(): int
    {
        if ($this->quantity === 0) { // Unlimited tickets
            return PHP_INT_MAX;
        }

        return max(0, $this->quantity - $this->sold);
    }
}
