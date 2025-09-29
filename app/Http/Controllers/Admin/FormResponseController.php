<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\FormResponse;
use App\Models\FormTemplate;
use App\Models\Event;
use App\Models\User;
use App\Exports\FormResponsesExport;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Schema;
use Maatwebsite\Excel\Facades\Excel;

class FormResponseController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $query = FormResponse::with(['formTemplate', 'event', 'user']);

        // Filter by form template
        if ($request->has('form_template_id')) {
            $query->where('form_template_id', $request->form_template_id);
        }

        // Filter by event
        if ($request->has('event_id')) {
            $query->where('event_id', $request->event_id);
        }

        // Filter by status
        if ($request->has('status')) {
            $query->where('status', $request->status);
        }

        $formResponses = $query->latest()->paginate(15);
        $formTemplates = FormTemplate::all();
        $events = Event::all();
        $statuses = ['pending', 'paid', 'cancelled'];

        return view('dashboards.admin.form_responses.index', compact('formResponses', 'formTemplates', 'events', 'statuses'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $events = Event::where('is_active', true)->get();
        $users = User::all();

        return view('dashboards.admin.form_responses.create', compact('events', 'users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'form_template_id' => 'required|exists:form_templates,id',
            'event_id' => 'required|exists:events,id',
            'user_id' => 'nullable|exists:users,id',
            'response_data' => 'required|array',
            'amount_paid' => 'nullable|numeric|min:0',
            'status' => 'required|in:pending,paid,cancelled'
        ]);

        // Create the form response
        $formResponse = FormResponse::create([
            'form_template_id' => $request->form_template_id,
            'event_id' => $request->event_id,
            'user_id' => $request->user_id,
            'registration_number' => FormResponse::generateRegistrationNumber(),
            'response_data' => $request->response_data,
            'amount_paid' => $request->amount_paid ?? 0,
            'status' => $request->status
        ]);

        // Dynamic table is automatically handled through FormResponse model events

        return redirect()->route('admin.form-responses.index')
            ->with('success', 'Form response created successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $formResponse = FormResponse::with(['formTemplate', 'formTemplate.fields', 'event', 'user'])
            ->findOrFail($id);

        // Get merged data from both response_data and dynamic table
        $responseData = $formResponse->mergedData;

        return view('dashboards.admin.form_responses.show', compact('formResponse', 'responseData'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $formResponse = FormResponse::with(['formTemplate', 'formTemplate.fields', 'event', 'user'])
            ->findOrFail($id);

        $formTemplates = FormTemplate::where('is_active', true)->get();
        $events = Event::where('is_active', true)->get();
        $users = User::all();
        $statuses = ['pending', 'paid', 'cancelled']; // Added the statuses variable

        // Get merged data
        $responseData = $formResponse->mergedData;

        return view(
            'dashboards.admin.form_responses.edit',
            compact('formResponse', 'formTemplates', 'events', 'users', 'responseData', 'statuses')
        );
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $formResponse = FormResponse::findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,paid,cancelled',
            'amount_paid' => 'nullable|numeric|min:0',
            'response_data' => 'required|array'
        ]);

        // Get the existing form template and event IDs
        $formTemplateId = $formResponse->form_template_id;
        $eventId = $formResponse->event_id;
        $userId = $formResponse->user_id;

        // Make sure response_data is properly formatted as an array
        $responseData = $request->input('response_data', []);

        // Update the form response
        $formResponse->update([
            'form_template_id' => $formTemplateId,
            'event_id' => $eventId,
            'user_id' => $userId,
            'response_data' => $responseData,
            'amount_paid' => $request->amount_paid ?? 0,
            'status' => $request->status
        ]);

        // Dynamic table is automatically updated through FormResponse model events

        return redirect()->route('admin.form-responses.show', $formResponse->id)
            ->with('success', 'Form response updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $formResponse = FormResponse::findOrFail($id);

        // When the FormResponse is deleted, the associated dynamic table row
        // will be automatically deleted due to the foreign key constraint

        $formResponse->delete();

        return redirect()->route('admin.form-responses.index')
            ->with('success', 'Form response deleted successfully.');
    }

    /**
     * Check in a participant
     */
    public function checkIn(Request $request, $id)
    {
        $formResponse = FormResponse::findOrFail($id);

        if ($formResponse->checked_in_at) {
            return back()->with('error', 'Participant already checked in at ' . $formResponse->checked_in_at->format('Y-m-d H:i:s'));
        }

        if ($formResponse->status !== 'paid' && !$request->has('force_checkin')) {
            return back()->with('warning', 'This registration is not paid. Check in anyway?')
                ->with('checkin_id', $id);
        }

        $formResponse->update([
            'checked_in_at' => now()
        ]);

        return back()->with('success', 'Participant checked in successfully.');
    }

    /**
     * Export form responses to Excel
     */
    public function export(Request $request)
    {
        // Apply the same filters as the index page
        $query = FormResponse::with(['formTemplate', 'event', 'user']);

        // Filter by form template
        if ($request->has('form_template_id') && $request->form_template_id) {
            $query->where('form_template_id', $request->form_template_id);
        }

        // Filter by event
        if ($request->has('event_id') && $request->event_id) {
            $query->where('event_id', $request->event_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $formResponses = $query->latest()->get();

        // Export to Excel
        try {
            return Excel::download(
                new FormResponsesExport($formResponses),
                'form_responses_' . now()->format('Y-m-d_His') . '.xlsx'
            );
        } catch (\Exception $e) {
            Log::error('Excel export failed: ' . $e->getMessage());
            Log::error('Excel export failed: ' . $e->getMessage());
            return back()->with('error', 'Export failed. Please try again or contact administrator.');
        }
    }

    /**
     * Export form responses to CSV (backup method)
     */
    public function exportCsv(Request $request)
    {
        // Apply the same filters as the index page
        $query = FormResponse::with(['formTemplate', 'event', 'user']);

        // Filter by form template
        if ($request->has('form_template_id') && $request->form_template_id) {
            $query->where('form_template_id', $request->form_template_id);
        }

        // Filter by event
        if ($request->has('event_id') && $request->event_id) {
            $query->where('event_id', $request->event_id);
        }

        // Filter by status
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        $formResponses = $query->latest()->get();

        $filename = 'form_responses_' . now()->format('Y-m-d_His') . '.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ];

        $callback = function () use ($formResponses) {
            $file = fopen('php://output', 'w');

            // Add header row
            $headers = [
                'Registration Number',
                'Event',
                'Form Type',
                'Participant Name',
                'Submission Date',
                'Amount Paid (Rp)',
                'Payment Status',
                'Check-in Status'
            ];

            fputcsv($file, $headers);

            foreach ($formResponses as $response) {
                $data = [
                    $response->registration_number ?? '',
                    $response->event ? $response->event->title : '',
                    $response->formTemplate ? $response->formTemplate->name : '',
                    $response->getParticipantName(),
                    $response->created_at->format('Y-m-d H:i'),
                    number_format($response->amount_paid ?? 0, 0, ',', '.'),
                    ucfirst($response->payment_status ?? 'unknown'),
                    $response->checked_in_at ? 'Checked In' : 'Not Checked In'
                ];

                fputcsv($file, $data);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    /**
     * Get form responses in JSON format for testing
     */
    public function getJson(Request $request)
    {
        $query = FormResponse::with(['formTemplate', 'event'])
            ->latest()
            ->limit(50); // Limit to 50 most recent for performance

        $formResponses = $query->get()->map(function ($response) {
            return [
                'id' => $response->id,
                'registration_number' => $response->registration_number,
                'event' => [
                    'id' => $response->event->id ?? null,
                    'title' => $response->event->title ?? 'Unknown Event'
                ],
                'form_template' => [
                    'id' => $response->formTemplate->id ?? null,
                    'name' => $response->formTemplate->name ?? 'Unknown Form'
                ],
                'participant_name' => $response->getParticipantName(),
                'participant_phone' => $response->getParticipantPhone(),
                'status' => $response->status,
                'created_at' => $response->created_at->format('Y-m-d H:i:s')
            ];
        });

        return response()->json($formResponses);
    }
}
