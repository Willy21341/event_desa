<?php

namespace App\Rules;

use App\Models\Event;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class StandSalesEndBeforeEventEnd implements ValidationRule
{
    protected $eventId;

    public function __construct($eventId)
    {
        $this->eventId = $eventId;
    }

    /**
     * Run the validation rule.
     *
     * @param  \Closure(string, ?string=): \Illuminate\Translation\PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (!$value || !$this->eventId) {
            return;
        }

        $event = Event::find($this->eventId);
        if (!$event || !$event->end_date) {
            return;
        }

        $salesEnd = \Carbon\Carbon::parse($value);
        $eventEnd = \Carbon\Carbon::parse($event->end_date);

        if ($salesEnd->gt($eventEnd)) {
            $fail('Tanggal berakhir penjualan stand tidak boleh melebihi tanggal berakhir event (' . $eventEnd->format('d M Y, H:i') . ')');
        }
    }
}
