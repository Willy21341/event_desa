<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class StandBookingsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $standBookings;

    public function __construct($standBookings)
    {
        $this->standBookings = $standBookings;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->standBookings;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Booking Number',
            'Event',
            'Stand Name',
            'Business Name',
            'Contact Name',
            'Email',
            'Phone',
            'Status',
            'Payment Status',
            'Amount Paid (Rp)',
            'Booking Date',
            'Description'
        ];
    }

    /**
     * @param mixed $row
     *
     * @return array
     */
    public function map($row): array
    {
        // Get event name with fallback handling
        $eventName = '';
        if ($row->event) {
            $eventName = $row->event->title ?? $row->event->name ?? '';
        } elseif ($row->stand && $row->stand->event) {
            $eventName = $row->stand->event->title ?? $row->stand->event->name ?? '';
        }

        return [
            $row->booking_number ?? '',
            $eventName,
            $row->stand->name ?? '',
            $row->business_name ?? '',
            $row->contact_name ?? '',
            $row->email ?? '',
            $row->phone ?? '',
            ucfirst($row->status ?? 'pending'),
            ucfirst($row->payment_status ?? 'pending'),
            number_format($row->amount_paid ?? 0, 0, ',', '.'),
            $row->created_at ? $row->created_at->format('Y-m-d H:i') : '',
            $row->description ?? ''
        ];
    }

    /**
     * @param Worksheet $sheet
     */
    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold
            1 => ['font' => ['bold' => true]],
        ];
    }
}
