<?php

namespace App\Exports;

use App\Models\Registration;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TicketBookingsExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $eventId;
    protected $ticketId;

    public function __construct($eventId = null, $ticketId = null)
    {
        $this->eventId = $eventId;
        $this->ticketId = $ticketId;
    }

    public function collection()
    {
        $query = Registration::with(['event', 'ticket', 'user']);

        if ($this->eventId) {
            $query->where('event_id', $this->eventId);
        }

        if ($this->ticketId) {
            $query->where('ticket_id', $this->ticketId);
        }

        return $query->latest()->get();
    }

    public function headings(): array
    {
        return [
            'ID',
            'Registration Number',
            'Event',
            'Ticket',
            'Full Name',
            'Email',
            'Phone',
            'Status',
            'Amount Paid',
            'Payment Status',
            'Created At',
            'Updated At'
        ];
    }

    public function map($registration): array
    {
        try {
            return [
                $registration->id ?? 'N/A',
                $registration->registration_number ?? 'N/A',
                $registration->event->title ?? 'N/A',
                $registration->ticket->name ?? 'N/A',
                $registration->full_name ?? 'N/A',
                $registration->email ?? 'N/A',
                $registration->phone ?? 'N/A',
                ucfirst($registration->status ?? 'unknown'),
                'Rp ' . number_format($registration->amount_paid ?? 0, 0, ',', '.'),
                ucfirst($registration->payment_status ?? 'N/A'),
                $registration->created_at ? $registration->created_at->format('Y-m-d H:i:s') : 'N/A',
                $registration->updated_at ? $registration->updated_at->format('Y-m-d H:i:s') : 'N/A'
            ];
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error mapping registration data for export', [
                'registration_id' => $registration->id ?? 'unknown',
                'error' => $e->getMessage()
            ]);

            return [
                $registration->id ?? 'N/A',
                'Error mapping data',
                'N/A',
                'N/A',
                'N/A',
                'N/A',
                'N/A',
                'N/A',
                'N/A',
                'N/A',
                'N/A',
                'N/A'
            ];
        }
    }

    public function styles(Worksheet $sheet)
    {
        return [
            // Style the first row as bold text.
            1 => ['font' => ['bold' => true]],
        ];
    }
}
