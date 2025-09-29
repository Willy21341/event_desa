<?php

namespace App\Exports;

use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;
use Maatwebsite\Excel\Concerns\WithMapping;
use Maatwebsite\Excel\Concerns\ShouldAutoSize;
use Maatwebsite\Excel\Concerns\WithStyles;
use PhpOffice\PhpSpreadsheet\Worksheet\Worksheet;
use Illuminate\Support\Facades\Log;

class FormResponsesExport implements FromCollection, WithHeadings, WithMapping, ShouldAutoSize, WithStyles
{
    protected $formResponses;

    public function __construct($formResponses)
    {
        $this->formResponses = $formResponses;
    }

    /**
     * @return \Illuminate\Support\Collection
     */
    public function collection()
    {
        return $this->formResponses;
    }

    /**
     * @return array
     */
    public function headings(): array
    {
        return [
            'Registration Number',
            'Event',
            'Form Type',
            'Participant Name',
            'Submission Date',
            'Amount Paid (Rp)',
            'Payment Status',
            'Check-in Status'
        ];
    }

    /**
     * @param mixed $row
     *
     * @return array
     */
    public function map($row): array
    {
        try {
            return [
                $row->registration_number ?? '',
                $row->event ? $row->event->title : '',
                $row->formTemplate ? $row->formTemplate->name : '',
                method_exists($row, 'getParticipantName') ? $row->getParticipantName() : 'N/A',
                $row->created_at->format('Y-m-d H:i'),
                number_format($row->amount_paid ?? 0, 0, ',', '.'),
                ucfirst($row->payment_status ?? 'unknown'),
                $row->checked_in_at ? 'Checked In' : 'Not Checked In'
            ];
        } catch (\Exception $e) {
            Log::error('Error mapping form response row: ' . $e->getMessage(), [
                'response_id' => $row->id ?? 'unknown',
                'error' => $e->getMessage()
            ]);

            return [
                $row->registration_number ?? '',
                'Error loading event',
                'Error loading form',
                'Error loading name',
                $row->created_at ? $row->created_at->format('Y-m-d H:i') : '',
                '0',
                'unknown',
                'Unknown'
            ];
        }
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
