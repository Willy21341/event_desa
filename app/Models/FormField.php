<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FormField extends Model
{
    protected $fillable = [
        'form_template_id',
        'name',
        'label',
        'type',
        'options',
        'is_required',
        'placeholder',
        'description',
        'order',
        'is_system_field'
    ];

    protected $casts = [
        'is_required' => 'boolean',
        'is_system_field' => 'boolean',
        'options' => 'array'
    ];

    /**
     * Get the form template that owns the form field
     */
    public function formTemplate()
    {
        return $this->belongsTo(FormTemplate::class);
    }

    /**
     * Get the available field types
     */
    public static function getFieldTypes()
    {
        return [
            'text' => 'Text',
            'textarea' => 'Textarea',
            'number' => 'Number',
            'email' => 'Email',
            'tel' => 'Phone',
            'select' => 'Dropdown',
            'radio' => 'Radio Buttons',
            'checkbox' => 'Checkboxes',
            'date' => 'Date',
            'time' => 'Time',
            'file' => 'File Upload'
        ];
    }

    /**
     * Check if this field is a system field (cannot be deleted/modified)
     */
    public function isSystemField(): bool
    {
        // Core notification fields are always considered system fields
        $coreNotificationFields = ['participant_name', 'participant_email', 'participant_phone'];

        if (in_array($this->name, $coreNotificationFields)) {
            return true;
        }

        // Original system field logic
        return $this->is_system_field;
    }

    /**
     * Check if this field is a core notification field (required for email/WhatsApp)
     */
    public function isCoreNotificationField(): bool
    {
        $coreNotificationFields = ['participant_name', 'participant_email', 'participant_phone'];
        return in_array($this->name, $coreNotificationFields);
    }

    /**
     * Check if this field is required for video contest quota system
     */
    public function isVideoContestRequiredField(): bool
    {
        $requiredFields = ['participant_email', 'participant_phone', 'participant_name'];
        return $this->is_system_field && in_array($this->name, $requiredFields);
    }
}
