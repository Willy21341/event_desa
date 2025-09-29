<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Event;
use App\Models\FormTemplate;

class FormTemplateController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $formTemplates = FormTemplate::with('event')->get();

        return view('dashboards.admin.form_templates.index', compact('formTemplates'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $events = Event::where('is_active', true)->get();
        $types = ['ticket' => 'Ticket', 'registration' => 'Registration', 'other' => 'Other'];

        return view('dashboards.admin.form_templates.create', compact('events', 'types'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|string|in:ticket,registration,other',
            'event_id' => 'required|exists:events,id',
            'description' => 'nullable|string',
            'is_active' => 'boolean',
            'is_paid' => 'boolean',
            'payment_amount' => 'required_if:is_paid,1|numeric|min:0'
        ]);

        // Get the event
        $event = Event::findOrFail($request->event_id);

        // Check if there's already a form of this type for this event
        $existingForm = FormTemplate::where('event_id', $request->event_id)
            ->where('type', $request->type)
            ->first();

        if ($existingForm) {
            return redirect()->back()
                ->withInput()
                ->with('error', "A " . ucfirst($request->type) . " form already exists for this event. Please edit the existing form.");
        }

        $formTemplate = FormTemplate::create([
            'name' => $request->name,
            'type' => $request->type,
            'event_id' => $request->event_id,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'is_paid' => $request->has('is_paid'),
            'payment_amount' => $request->has('is_paid') ? $request->payment_amount : 0
        ]);

        // Auto-create system required fields for ALL form templates (nama, email, no hp)
        $this->createSystemRequiredFields($formTemplate);

        // Auto-create additional required fields for video contest events
        if ($event->isVideoContest()) {
            $this->createRequiredVideoContestFields($formTemplate);
        }

        return redirect()->route('admin.form-templates.index')
            ->with('success', 'Form template created successfully! System required fields (Name, Email, Phone) have been added automatically.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        $formTemplate = FormTemplate::with(['event', 'fields'])->findOrFail($id);

        return view('dashboards.admin.form_templates.show', compact('formTemplate'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $formTemplate = FormTemplate::with(['event', 'fields'])->findOrFail($id);
        $events = Event::where('is_active', true)->get();
        $types = ['ticket' => 'Ticket', 'registration' => 'Registration', 'other' => 'Other'];

        $fields = $formTemplate->fields()->orderBy('order')->get();

        return view('dashboards.admin.form_templates.edit', compact('formTemplate', 'events', 'types', 'fields'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $formTemplate = FormTemplate::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'event_id' => 'required|exists:events,id',
            'description' => 'nullable|string',
            'is_paid' => 'boolean',
            'payment_amount' => 'required_if:is_paid,1|numeric|min:0'
        ]);

        // Get the event if it's a registration form
        if ($formTemplate->type === 'registration') {
            $event = Event::findOrFail($request->event_id);
        }

        // Check if changing the event and if there's already a form of this type for the new event
        if ($request->event_id != $formTemplate->event_id) {
            $existingForm = FormTemplate::where('event_id', $request->event_id)
                ->where('type', $formTemplate->type)
                ->where('id', '!=', $id)
                ->first();

            if ($existingForm) {
                return redirect()->back()
                    ->withInput()
                    ->with('error', "A " . ucfirst($formTemplate->type) . " form already exists for this event.");
            }
        }

        $formTemplate->update([
            'name' => $request->name,
            'event_id' => $request->event_id,
            'description' => $request->description,
            'is_active' => $request->has('is_active'),
            'is_paid' => $request->has('is_paid'),
            'payment_amount' => $request->has('is_paid') ? $request->payment_amount : 0
        ]);

        return redirect()->route('admin.form-templates.index')
            ->with('success', 'Form template updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $formTemplate = FormTemplate::findOrFail($id);

        // Count responses for informational message
        $responseCount = $formTemplate->responses()->count();
        $fieldCount = $formTemplate->fields()->count();

        // Begin a database transaction to ensure all related operations succeed or fail together
        \Illuminate\Support\Facades\DB::beginTransaction();

        try {
            // Drop the dynamic table if it exists
            if ($formTemplate->dynamicTableExists()) {
                \Illuminate\Support\Facades\Schema::dropIfExists($formTemplate->getDynamicTableName());
            }

            // Delete the form template - this will cascade delete fields and responses due to foreign key constraints
            $formTemplate->delete();

            // If everything succeeded, commit the transaction
            \Illuminate\Support\Facades\DB::commit();

            $message = 'Form template deleted successfully.';
            if ($responseCount > 0 || $fieldCount > 0) {
                $message .= " Also deleted: ";
                if ($fieldCount > 0) {
                    $message .= "{$fieldCount} form fields";
                    if ($responseCount > 0) {
                        $message .= " and ";
                    }
                }
                if ($responseCount > 0) {
                    $message .= "{$responseCount} form responses";
                }
                $message .= ".";
            }

            return redirect()->route('admin.form-templates.index')
                ->with('success', $message);
        } catch (\Exception $e) {
            // If anything failed, rollback the entire transaction
            \Illuminate\Support\Facades\DB::rollBack();

            return back()->with('error', "Failed to delete form template: " . $e->getMessage());
        }
    }

    /**
     * Get form template data in JSON format
     */
    public function getJson($id)
    {
        $formTemplate = FormTemplate::with('fields')->findOrFail($id);

        return response()->json($formTemplate);
    }

    /**
     * Create system required fields for ALL form templates
     * These fields are mandatory for notifications (email & WhatsApp) to work
     */
    private function createSystemRequiredFields(FormTemplate $formTemplate): void
    {
        // System required fields for notification functionality
        $systemFields = [
            [
                'name' => 'participant_name',
                'label' => 'Nama Lengkap Peserta',
                'type' => 'text',
                'is_required' => true,
                'order' => 1,
                'options' => null,
                'placeholder' => 'Masukkan nama lengkap Anda',
                'description' => 'Nama lengkap peserta (wajib untuk notifikasi)',
                'is_system_field' => true,
            ],
            [
                'name' => 'participant_email',
                'label' => 'Email Peserta',
                'type' => 'email',
                'is_required' => false,
                'order' => 2,
                'options' => null,
                'placeholder' => 'contoh@email.com',
                'description' => 'Email peserta',
                'is_system_field' => true,
            ],
            [
                'name' => 'participant_phone',
                'label' => 'No. WhatsApp Peserta',
                'type' => 'tel',
                'is_required' => false,
                'order' => 3,
                'options' => null,
                'placeholder' => '081234567890',
                'description' => 'Nomor WhatsApp aktif peserta',
                'is_system_field' => true,
            ]
        ];

        foreach ($systemFields as $fieldData) {
            $formTemplate->fields()->create($fieldData);
        }

        \Illuminate\Support\Facades\Log::info("Auto-created system required fields", [
            'form_template_id' => $formTemplate->id,
            'event_id' => $formTemplate->event_id,
            'fields_created' => count($systemFields)
        ]);
    }

    /**
     * Create required fields for video contest forms
     * These fields are mandatory and cannot be deleted
     */
    /**
     * Create additional required fields for video contest forms
     * Note: System fields (name, email, phone) are already created by createSystemRequiredFields()
     */
    private function createRequiredVideoContestFields(FormTemplate $formTemplate): void
    {
        // Additional fields specific to video contest (beyond the 3 system fields)
        $videoContestFields = [
            [
                'name' => 'participant_age',
                'label' => 'Usia Peserta',
                'type' => 'number',
                'is_required' => true,
                'order' => 4,
                'options' => null,
                'placeholder' => 'Masukkan usia Anda',
                'description' => 'Usia peserta dalam tahun',
                'is_system_field' => true,
            ],
            [
                'name' => 'participant_address',
                'label' => 'Alamat Peserta',
                'type' => 'textarea',
                'is_required' => true,
                'order' => 5,
                'options' => null,
                'placeholder' => 'Masukkan alamat lengkap Anda',
                'description' => 'Alamat lengkap peserta',
                'is_system_field' => true,
            ],
            [
                'name' => 'video_category_preference',
                'label' => 'Kategori Video yang Diminati',
                'type' => 'select',
                'is_required' => false,
                'order' => 6,
                'options' => ['Edukasi', 'Hiburan', 'Budaya', 'Teknologi', 'Umum'],
                'placeholder' => 'Pilih kategori',
                'description' => 'Kategori video yang paling diminati untuk lomba',
                'is_system_field' => true,
            ]
        ];

        foreach ($videoContestFields as $fieldData) {
            $formTemplate->fields()->create($fieldData);
        }

        \Illuminate\Support\Facades\Log::info("Auto-created additional video contest fields", [
            'form_template_id' => $formTemplate->id,
            'event_id' => $formTemplate->event_id,
            'additional_fields_created' => count($videoContestFields)
        ]);
    }
}
