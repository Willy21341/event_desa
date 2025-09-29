<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use App\Models\FormField;
use App\Models\FormTemplate;

class FormFieldController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($formTemplateId)
    {
        $formTemplate = FormTemplate::with('fields')->findOrFail($formTemplateId);
        $fields = $formTemplate->fields()->orderBy('order')->get();

        return view('dashboards.admin.form_fields.index', compact('formTemplate', 'fields'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create($formTemplateId)
    {
        $formTemplate = FormTemplate::findOrFail($formTemplateId);

        $fieldTypes = [
            'text' => 'Text',
            'textarea' => 'Text Area',
            'number' => 'Number',
            'email' => 'Email',
            'tel' => 'Phone',
            'date' => 'Date',
            'time' => 'Time',
            'select' => 'Dropdown',
            'radio' => 'Radio Buttons',
            'checkbox' => 'Checkbox',
            'file' => 'File Upload'
        ];

        return view('dashboards.admin.form_fields.create', compact('formTemplate', 'fieldTypes'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $request->validate([
            'form_template_id' => 'required|exists:form_templates,id',
            'label' => 'required|string|max:255',
            'type' => 'required|string',
            'options' => 'nullable|string',
            'is_required' => 'boolean',
            'placeholder' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:1'
        ]);

        // Generate field name from label
        $fieldName = $this->generateFieldName($request->label);

        // Ensure field name is unique within this template
        $originalFieldName = $fieldName;
        $counter = 1;
        while (FormField::where('form_template_id', $request->form_template_id)
            ->where('name', $fieldName)
            ->exists()
        ) {
            $fieldName = $originalFieldName . '_' . $counter;
            $counter++;
        }

        // Get the highest order value for the current form template
        $maxOrder = FormField::where('form_template_id', $request->form_template_id)
            ->max('order') ?? 0;

        // Process options for select, radio and checkbox fields
        $options = null;
        if (in_array($request->type, ['select', 'radio', 'checkbox']) && !empty($request->options)) {
            // Split by newline and remove empty lines
            $options = array_filter(explode("\n", $request->options), function ($line) {
                return trim($line) !== '';
            });
            // Trim each option
            $options = array_map('trim', $options);
        }

        // Create the field
        $field = FormField::create([
            'form_template_id' => $request->form_template_id,
            'name' => $fieldName,
            'label' => $request->label,
            'type' => $request->type,
            'options' => $options,
            'is_required' => $request->is_required ?? false,
            'placeholder' => $request->placeholder,
            'description' => $request->description,
            'order' => $request->order ?? ($maxOrder + 1)
        ]);

        // Add the field to the dynamic form responses table
        $this->updateDynamicFormTable($request->form_template_id);

        return redirect()->route('admin.form-templates.fields.index', $request->form_template_id)
            ->with('success', 'Field added successfully.');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $formField = FormField::findOrFail($id);
        $formTemplate = $formField->formTemplate;

        $fieldTypes = [
            'text' => 'Text',
            'textarea' => 'Text Area',
            'number' => 'Number',
            'email' => 'Email',
            'tel' => 'Phone',
            'date' => 'Date',
            'time' => 'Time',
            'select' => 'Dropdown',
            'radio' => 'Radio Buttons',
            'checkbox' => 'Checkbox',
            'file' => 'File Upload'
        ];

        return view('dashboards.admin.form_fields.edit', compact('formField', 'formTemplate', 'fieldTypes'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        $field = FormField::findOrFail($id);

        // Prevent editing core field names for notification fields
        $coreNotificationFields = ['participant_name', 'participant_email', 'participant_phone'];
        if (in_array($field->name, $coreNotificationFields) && $request->name !== $field->name) {
            return back()->withInput()->withErrors(['name' => 'Cannot change the field name for core notification fields. Field name "' . $field->name . '" is required for email and WhatsApp notifications.']);
        }

        $request->validate([
            'name' => 'required|string|max:255|regex:/^[a-zA-Z0-9_]+$/',
            'label' => 'required|string|max:255',
            'type' => 'required|string',
            'options' => 'nullable|string',
            'is_required' => 'boolean',
            'placeholder' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'order' => 'nullable|integer|min:1'
        ]);

        // Check if the name is already used by another field in the same template
        $existingField = FormField::where('form_template_id', $field->form_template_id)
            ->where('name', $request->name)
            ->where('id', '!=', $id)
            ->first();

        if ($existingField) {
            return back()->withInput()->withErrors(['name' => 'This field name is already used in this form template.']);
        }

        $oldName = $field->name;
        $oldType = $field->type;

        // Process options for select, radio and checkbox fields
        $options = null;
        if (in_array($request->type, ['select', 'radio', 'checkbox']) && !empty($request->options)) {
            // Split by newline and remove empty lines
            $options = array_filter(explode("\n", $request->options), function ($line) {
                return trim($line) !== '';
            });
            // Trim each option
            $options = array_map('trim', $options);
        }

        $field->update([
            'name' => $request->name,
            'label' => $request->label,
            'type' => $request->type,
            'options' => $options,
            'is_required' => $request->is_required ?? false,
            'placeholder' => $request->placeholder,
            'description' => $request->description,
            'order' => $request->order ?? $field->order
        ]);

        // Update the dynamic table if field name or type changed
        if ($oldName !== $request->name || $oldType !== $request->type) {
            $this->updateDynamicFormTable($field->form_template_id, $oldName, $request->name);
        }

        return redirect()->route('admin.form-templates.fields.index', $field->form_template_id)
            ->with('success', 'Field updated successfully.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $field = FormField::findOrFail($id);
        $formTemplateId = $field->form_template_id;

        // Prevent deletion of system fields (required for notifications)
        if ($field->isSystemField()) {
            return back()->with('error', 'Cannot delete system required field. This field is mandatory for notification functionality.');
        }

        // Also prevent deletion of core notification fields by name
        $coreNotificationFields = ['participant_name', 'participant_email', 'participant_phone'];
        if (in_array($field->name, $coreNotificationFields)) {
            return back()->with('error', 'Cannot delete core notification field (' . $field->label . '). This field is required for email and WhatsApp notifications to work properly.');
        }

        // Check if form has any responses
        $responseCount = $field->formTemplate->responses()->count();

        if ($responseCount > 0) {
            return back()->with('error', "Cannot delete this field as the form already has {$responseCount} responses.");
        }

        // Get field name before deleting
        $fieldName = $field->name;

        $field->delete();

        // Update the order of remaining fields
        $fields = FormField::where('form_template_id', $formTemplateId)
            ->orderBy('order')
            ->get();

        $order = 1;
        foreach ($fields as $field) {
            $field->update(['order' => $order]);
            $order++;
        }

        // Remove the field from the dynamic table
        $this->updateDynamicFormTable($formTemplateId, $fieldName);

        return redirect()->route('admin.form-templates.fields.index', $formTemplateId)
            ->with('success', 'Field deleted successfully.');
    }

    /**
     * Get fields in JSON format for a form template
     */
    public function getFieldsJson($formTemplateId)
    {
        $fields = FormField::where('form_template_id', $formTemplateId)
            ->orderBy('order')
            ->get();

        return response()->json($fields);
    }

    /**
     * Create or update the dynamic table for form responses
     *
     * @param int $formTemplateId
     * @param string|null $oldFieldName Field name to be removed or renamed
     * @param string|null $newFieldName New field name if renaming
     */
    private function updateDynamicFormTable($formTemplateId, $oldFieldName = null, $newFieldName = null)
    {
        $formTemplate = FormTemplate::findOrFail($formTemplateId);
        $tableName = 'form_template_' . $formTemplateId . '_responses';

        // Check if the table exists
        if (!Schema::hasTable($tableName)) {
            // Create the table
            Schema::create($tableName, function (Blueprint $table) {
                $table->id();
                $table->foreignId('form_response_id')->constrained('form_responses')->onDelete('cascade');
                $table->timestamps();
            });
        }

        // If we're deleting a field, drop the column
        if ($oldFieldName && !$newFieldName) {
            if (Schema::hasColumn($tableName, $oldFieldName)) {
                Schema::table($tableName, function (Blueprint $table) use ($oldFieldName) {
                    $table->dropColumn($oldFieldName);
                });
            }
            return;
        }

        // If we're renaming a field, rename the column
        if ($oldFieldName && $newFieldName && $oldFieldName !== $newFieldName) {
            if (Schema::hasColumn($tableName, $oldFieldName)) {
                Schema::table($tableName, function (Blueprint $table) use ($oldFieldName, $newFieldName) {
                    $table->renameColumn($oldFieldName, $newFieldName);
                });
            }
            return;
        }

        // Get all fields for the form template
        $fields = FormField::where('form_template_id', $formTemplateId)->get();

        // Add columns for each field if they don't exist
        Schema::table($tableName, function (Blueprint $table) use ($fields, $tableName) {
            foreach ($fields as $field) {
                if (!Schema::hasColumn($tableName, $field->name)) {
                    switch ($field->type) {
                        case 'number':
                            $table->decimal($field->name, 15, 2)->nullable();
                            break;
                        case 'checkbox':
                            $table->json($field->name)->nullable();
                            break;
                        case 'date':
                            $table->date($field->name)->nullable();
                            break;
                        case 'time':
                            $table->time($field->name)->nullable();
                            break;
                        case 'textarea':
                            $table->text($field->name)->nullable();
                            break;
                        case 'file':
                            $table->string($field->name, 512)->nullable();
                            break;
                        default:
                            $table->string($field->name)->nullable();
                            break;
                    }
                }
            }
        });
    }

    /**
     * Generate field name from label
     */
    private function generateFieldName($label)
    {
        $cleanedLabel = strtolower(
            substr(
                preg_replace('/[^a-zA-Z0-9\s]/', '', trim($label)),
                0,
                50
            )
        );

        return str_replace(' ', '_', $cleanedLabel);
    }
}
