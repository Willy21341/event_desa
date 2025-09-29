<?php

namespace App\Http\Controllers;

use App\Models\FormTemplate;
use App\Models\FormField;
use Illuminate\Http\Request;

class FormFieldController extends Controller
{    /**
     * Get fields in JSON format for a form template - public version
     */
    public function getFieldsJson($formTemplateId)
    {
        $fields = FormField::where('form_template_id', $formTemplateId)
            ->orderBy('order')
            ->get();

        // Make sure options are properly formatted for the frontend
        $fields = $fields->map(function ($field) {
            // Make sure options is properly handled
            if (is_null($field->options)) {
                $field->options = [];
            }

            // Ensure all expected properties are present
            return [
                'id' => $field->id,
                'form_template_id' => $field->form_template_id,
                'name' => $field->name,
                'label' => $field->label,
                'type' => $field->type,
                'options' => $field->options,
                'is_required' => $field->is_required,
                'placeholder' => $field->placeholder,
                'description' => $field->description,
                'order' => $field->order
            ];
        });

        return response()->json($fields);
    }
}
