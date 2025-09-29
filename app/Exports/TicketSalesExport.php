<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;

class TicketSalesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $ticketSales;

    public function __construct($ticketSales)
    {
        $this->ticketSales = $ticketSales;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->ticketSales;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Registration Number',
            'Event',
            'Ticket Type',
            'Customer Name',
            'Purchase Date',
            'Price (Rp)',
            'Payment Status'
        ];
    }

    /**
     * @param mixed $row
     *
     * @return array
     */
    public function map($row): array
    {
        return [
            $row->registration_number,
            $row->event->title,
            $row->ticket->name,
            $row->name,
            $row->created_at->format('Y-m-d H:i'),
            number_format($row->amount_paid, 0, ',', '.'),
            ucfirst($row->payment_status)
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
