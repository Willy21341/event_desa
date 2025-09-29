<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FormTemplate extends Model
{
    protected $fillable = [
        'name',
        'type',
        'event_id',
        'description',
        'is_active',
        'is_paid',
        'payment_amount',
        'is_video_contest',
        'max_videos_per_submission',
        'allowed_video_categories',
        'video_submission_rules'
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'is_paid' => 'boolean',
        'payment_amount' => 'decimal:2',
        'is_video_contest' => 'boolean',
        'max_videos_per_submission' => 'integer',
        'allowed_video_categories' => 'array'
    ];

    /**
     * Get the event that owns the form template
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Get the form fields for the form template
     */
    public function fields()
    {
        return $this->hasMany(FormField::class)->orderBy('order');
    }

    /**
     * Get the form responses for the form template
     */
    public function responses()
    {
        return $this->hasMany(FormResponse::class);
    }

    /**
     * Get the dynamic table name for this form template
     */
    public function getDynamicTableName()
    {
        return 'form_template_' . $this->id . '_responses';
    }

    /**
     * Check if the dynamic table exists
     */
    public function dynamicTableExists()
    {
        return Schema::hasTable($this->getDynamicTableName());
    }

    /**
     * Create the dynamic table for this form template
     */
    public function createDynamicTable()
    {
        $tableName = $this->getDynamicTableName();

        if (!Schema::hasTable($tableName)) {
            Schema::create($tableName, function ($table) {
                $table->id();
                $table->foreignId('form_response_id')->constrained('form_responses')->onDelete('cascade');
                $table->timestamps();
            });

            // Add columns for each field
            foreach ($this->fields as $field) {
                $this->addFieldToTable($field);
            }

            return true;
        }

        return false;
    }

    /**
     * Add a field to the dynamic table
     */
    public function addFieldToTable(FormField $field)
    {
        $tableName = $this->getDynamicTableName();

        if (Schema::hasTable($tableName) && !Schema::hasColumn($tableName, $field->name)) {
            Schema::table($tableName, function ($table) use ($field) {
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
            });

            return true;
        }

        return false;
    }

    /**
     * Save form response to the dynamic table
     */
    public function saveResponseToDynamicTable(FormResponse $response)
    {
        $tableName = $this->getDynamicTableName();

        if (!$this->dynamicTableExists()) {
            $this->createDynamicTable();
        }

        // First check if this response already has an entry
        $existingResponse = DB::table($tableName)
            ->where('form_response_id', $response->id)
            ->first();

        $responseData = $response->response_data;

        $data = [
            'form_response_id' => $response->id,
            'updated_at' => now(),
        ];

        // Add fields from the response_data
        foreach ($responseData as $fieldName => $value) {
            // Only add fields that exist in the table
            if (Schema::hasColumn($tableName, $fieldName)) {
                // Handle special field types
                $field = $this->fields()->where('name', $fieldName)->first();
                if ($field && $field->type === 'checkbox' && is_array($value)) {
                    $data[$fieldName] = json_encode($value);
                } else {
                    $data[$fieldName] = $value;
                }
            }
        }

        if ($existingResponse) {
            // Update existing record
            return DB::table($tableName)
                ->where('form_response_id', $response->id)
                ->update($data);
        } else {
            // Add created_at for new records
            $data['created_at'] = now();

            // Insert new record
            return DB::table($tableName)->insert($data);
        }
    }

    /**
     * Get form responses from the dynamic table with additional data
     */
    public function getResponsesWithDynamicData()
    {
        $tableName = $this->getDynamicTableName();

        if (!$this->dynamicTableExists()) {
            return $this->responses;
        }

        return $this->responses()
            ->join($tableName, $tableName . '.form_response_id', '=', 'form_responses.id')
            ->select('form_responses.*', DB::raw('JSON_MERGE(form_responses.response_data, 
                (SELECT JSON_OBJECT(' . $this->getDynamicColumnsForSelect() . ') 
                FROM ' . $tableName . ' 
                WHERE ' . $tableName . '.form_response_id = form_responses.id)) 
                AS merged_data'))
            ->get();
    }

    /**
     * Get SQL fragment for selecting dynamic columns
     */
    private function getDynamicColumnsForSelect()
    {
        $columns = [];
        $tableName = $this->getDynamicTableName();

        if (!Schema::hasTable($tableName)) {
            return "''";
        }

        // Get all columns except id, form_response_id, created_at, updated_at
        $tableColumns = Schema::getColumnListing($tableName);
        foreach ($tableColumns as $column) {
            if (!in_array($column, ['id', 'form_response_id', 'created_at', 'updated_at'])) {
                $columns[] = "'$column', $tableName.$column";
            }
        }

        return empty($columns) ? "''" : implode(', ', $columns);
    }

    /**
     * Check if this form template is for video contest
     */
    public function isVideoContest(): bool
    {
        return $this->is_video_contest;
    }

    /**
     * Get allowed video categories
     */
    public function getAllowedVideoCategories(): array
    {
        return $this->allowed_video_categories ?? [];
    }

    /**
     * Get video submission rules
     */
    public function getVideoSubmissionRules(): string
    {
        return $this->video_submission_rules ?? '';
    }

    /**
     * Get youtube videos for this form template
     */
    public function youtubeVideos()
    {
        return $this->hasManyThrough(YoutubeVideo::class, FormResponse::class);
    }

    /**
     * Get approved youtube videos for this form template
     */
    public function approvedYoutubeVideos()
    {
        return $this->hasManyThrough(YoutubeVideo::class, FormResponse::class)
            ->where('youtube_videos.status', 'approved');
    }

    /**
     * Check if form template supports video submissions
     */
    public function supportsVideoSubmissions(): bool
    {
        return $this->isVideoContest() && $this->event && $this->event->isVideoContest();
    }

    /**
     * Get max videos per submission
     */
    public function getMaxVideosPerSubmission(): int
    {
        return $this->max_videos_per_submission ?? 1;
    }
}
