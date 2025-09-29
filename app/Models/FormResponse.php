<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class FormResponse extends Model
{
    protected $fillable = [
        'form_template_id',
        'event_id',
        'user_id',
        'registration_number',
        'response_data',
        'amount_paid',
        'video_quota',
        'video_quota_used',
        'status',
        'payment_status',
        'checked_in_at'
    ];

    protected $casts = [
        'response_data' => 'array',
        'amount_paid' => 'decimal:2',
        'checked_in_at' => 'datetime'
    ];

    /**
     * Get the form template that owns the response
     */
    public function formTemplate()
    {
        return $this->belongsTo(FormTemplate::class);
    }

    /**
     * Get the event that owns the response
     */
    public function event()
    {
        return $this->belongsTo(Event::class);
    }

    /**
     * Scope to find form responses by email
     */
    public function scopeByEmail($query, $email)
    {
        return $query->where(function ($q) use ($email) {
            $q->where('user_id', function ($subQuery) use ($email) {
                $subQuery->select('id')
                    ->from('users')
                    ->where('email', $email)
                    ->limit(1);
            })
                ->orWhereRaw("JSON_EXTRACT(response_data, '$.email') = ?", [$email])
                ->orWhereRaw("JSON_EXTRACT(response_data, '$.email_standard') = ?", [$email])
                ->orWhereRaw("JSON_EXTRACT(response_data, '$.participant_email') = ?", [$email])
                ->orWhereRaw("JSON_EXTRACT(response_data, '$.alamat_email') = ?", [$email])
                ->orWhereRaw("JSON_EXTRACT(response_data, '$.user_email') = ?", [$email]);
        });
    }

    /**
     * Get the user that owns the response
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Check if the payment has been successfully processed
     */
    public function isPaymentConfirmed(): bool
    {
        $isConfirmed = $this->status === 'success' ||
            $this->status === 'confirmed' ||
            $this->status === 'paid' ||
            $this->payment_status === 'success' ||
            $this->payment_status === 'paid' ||
            $this->payment_status === 'settlement';

        // Log payment status checks for debugging
        \Illuminate\Support\Facades\Log::debug('Payment confirmation check', [
            'form_response_id' => $this->id,
            'registration_number' => $this->registration_number,
            'status' => $this->status,
            'payment_status' => $this->payment_status,
            'is_confirmed' => $isConfirmed
        ]);

        return $isConfirmed;
    }

    /**
     * Get participant's name from form response data
     */
    public function getParticipantName(): string
    {
        $responseData = $this->response_data ?? [];

        // Log untuk debugging lebih detail
        \Illuminate\Support\Facades\Log::debug('Getting participant name from form response data', [
            'form_response_id' => $this->id,
            'registration_number' => $this->registration_number,
            'response_data_keys' => array_keys($responseData)
        ]);

        // Try common field names for name
        $nameFields = [
            'name',
            'full_name',
            'nama',
            'nama_lengkap',
            'participant_name',
            'fullname',
            'nama_peserta',
            'peserta',
            'participant',
            'first_name',
            'firstname',
            'nama_depan',
            'contact_name',
            'contact',
            'kontak',
            // Tambahkan field khusus jika diperlukan
            'name_standard',
            'nama_standard',
            'nama_peserta_standard'
        ];

        // Coba cari dengan pencocokan exact nama field
        foreach ($nameFields as $field) {
            if (isset($responseData[$field]) && is_string($responseData[$field]) && !empty(trim($responseData[$field]))) {
                $name = trim($responseData[$field]);
                \Illuminate\Support\Facades\Log::info('Found exact name field in form response', [
                    'field' => $field,
                    'name' => $name
                ]);
                return $name;
            }
        }

        // Jika tidak ketemu exact match, coba dengan pencocokan case-insensitive
        foreach ($nameFields as $field) {
            foreach ($responseData as $key => $value) {
                if (strtolower($key) === strtolower($field) && is_string($value) && !empty(trim($value))) {
                    $name = trim($value);
                    \Illuminate\Support\Facades\Log::info('Found case-insensitive name field in form response', [
                        'field' => $key,
                        'name' => $name
                    ]);
                    return $name;
                }
            }
        }

        // Cari fields yang mengandung kata "name" atau "nama"
        foreach ($responseData as $key => $value) {
            $keyLower = strtolower($key);
            if ((strpos($keyLower, 'name') !== false || strpos($keyLower, 'nama') !== false)
                && is_string($value) && !empty(trim($value))
            ) {
                $name = trim($value);
                \Illuminate\Support\Facades\Log::info('Found partial name field in form response', [
                    'field' => $key,
                    'name' => $name
                ]);
                return $name;
            }
        }

        // If user is logged in, try to get their name
        if ($this->user) {
            return $this->user->name;
        }

        // If no name field is found, return a default value
        return "Participant #" . $this->registration_number;
    }

    /**
     * Get participant's email from form response data
     */
    public function getParticipantEmail(): string
    {
        $responseData = $this->response_data ?? [];

        // Debug log untuk melihat response_data
        \Illuminate\Support\Facades\Log::debug('Form response data for email detection', [
            'form_response_id' => $this->id,
            'registration_number' => $this->registration_number,
            'response_data' => $responseData
        ]);

        // Cek field email_standard terlebih dahulu (field khusus yang selalu ada)
        if (isset($responseData['email_standard']) && is_string($responseData['email_standard']) && !empty($responseData['email_standard'])) {
            $email = trim($responseData['email_standard']);
            if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                \Illuminate\Support\Facades\Log::info('Found standard email field in form response', [
                    'field' => 'email_standard',
                    'email' => $email
                ]);
                return $email;
            }
        }

        // Cek apa ada kunci 'email' langsung (case insensitive)
        foreach ($responseData as $key => $value) {
            if (strtolower($key) === 'email' && is_string($value) && !empty($value)) {
                // Force validate dan fix common issues
                $email = trim($value);
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    \Illuminate\Support\Facades\Log::info('Found direct email field in form response', [
                        'field' => $key,
                        'email' => $email
                    ]);
                    return $email;
                }
            }
        }

        // Try common field names for email
        $emailFields = [
            'email',
            'email_address',
            'alamat_email',
            'participant_email',
            'contact_email',
            'e-mail',
            'e_mail',
            'emailaddress',
            'mail',
            'alamat',
            'surel',
            'kontak',
            'contact',
            'user_email'
        ];

        foreach ($emailFields as $field) {
            foreach ($responseData as $key => $value) {
                // Case insensitive matching untuk field name
                if (strtolower($key) === strtolower($field) && is_string($value) && !empty($value)) {
                    $email = trim($value);
                    if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                        \Illuminate\Support\Facades\Log::info('Found valid email in form response', [
                            'field' => $key,
                            'email' => $email
                        ]);
                        return $email;
                    }
                }
            }
        }

        // Loop through all fields and look for anything that might be an email
        foreach ($responseData as $key => $value) {
            if (is_string($value) && !empty($value)) {
                $email = trim($value);
                if (filter_var($email, FILTER_VALIDATE_EMAIL)) {
                    \Illuminate\Support\Facades\Log::info('Found email-like value in form response', [
                        'field' => $key,
                        'email' => $email
                    ]);
                    return $email;
                }

                // Also try to find email-like strings in longer texts
                if (strlen($value) > 10 && strpos($value, '@') !== false) {
                    preg_match('/[\w.+-]+@[\w-]+\.[\w.-]+/', $value, $matches);
                    if (!empty($matches[0]) && filter_var($matches[0], FILTER_VALIDATE_EMAIL)) {
                        \Illuminate\Support\Facades\Log::info('Extracted email from text field in form response', [
                            'field' => $key,
                            'text' => substr($value, 0, 30) . '...',
                            'extracted_email' => $matches[0]
                        ]);
                        return $matches[0];
                    }
                }
            }
        }

        // If user is logged in, try to get their email
        if ($this->user && $this->user->email) {
            \Illuminate\Support\Facades\Log::info('Using user email for form response', [
                'user_id' => $this->user->id,
                'email' => $this->user->email
            ]);
            return $this->user->email;
        }

        // Check if form template has contact_email_required field
        if ($this->formTemplate && $this->formTemplate->event && $this->formTemplate->event->contact_email) {
            \Illuminate\Support\Facades\Log::info('Using event contact email as fallback', [
                'event_id' => $this->formTemplate->event->id,
                'email' => $this->formTemplate->event->contact_email
            ]);
            return $this->formTemplate->event->contact_email;
        }

        // If no email field is found, return a default value but log this issue
        $defaultEmail = config('mail.from.address', 'noreply@example.com');
        \Illuminate\Support\Facades\Log::warning('No valid email found for form response, using default', [
            'form_response_id' => $this->id,
            'registration_number' => $this->registration_number,
            'default_email' => $defaultEmail
        ]);

        return $defaultEmail;
    }

    /**
     * Get participant's phone from form response data
     */
    public function getParticipantPhone(): string
    {
        $responseData = $this->response_data ?? [];

        // Log untuk debugging lebih detail
        \Illuminate\Support\Facades\Log::debug('Getting participant phone from form response data', [
            'form_response_id' => $this->id,
            'registration_number' => $this->registration_number,
            'response_data_keys' => array_keys($responseData),
            'response_data_sample' => array_slice($responseData, 0, 10, true)
        ]);

        // Expanded list of possible phone field names (case-sensitive exact match first)
        $phoneFields = [
            // Common exact matches
            'phone',
            'phone_number',
            'telepon',
            'nomor_telepon',
            'hp',
            'no_hp',
            'nohp',
            'nomor_hp',
            'nomor_handphone',
            'mobile',
            'mobile_phone',
            'mobile_number',
            'whatsapp',
            'wa',
            'no_wa',
            'nomor_wa',
            'no_whatsapp',
            'contact',
            'contact_phone',
            'contact_number',
            'kontak',
            'telephone',
            'tel',
            'no_telp',
            'no_telepon',
            'telp',
            'handphone',
            'ponsel',
            'cellular',

            // Indonesian variations
            'nomor_handphone',
            'nomor_kontak',
            'nomor_selular',
            'telp_hp',
            'telpon',
            'tlpn',
            'hp_number',

            // Field names with prefix/suffix
            'participant_phone',
            'user_phone',
            'customer_phone',
            'phone_standard',
            'telepon_standard',
            'hp_standard',
            'primary_phone',
            'main_phone'
        ];

        // STEP 1: Exact case-sensitive match
        foreach ($phoneFields as $field) {
            if (isset($responseData[$field]) && !empty($responseData[$field])) {
                $phone = $this->cleanPhoneNumber($responseData[$field]);
                if (!empty($phone) && $this->isValidPhoneNumber($phone)) {
                    \Illuminate\Support\Facades\Log::info('Found exact phone field match', [
                        'field' => $field,
                        'original_value' => $responseData[$field],
                        'cleaned_phone' => $phone
                    ]);
                    return $phone;
                }
            }
        }

        // STEP 2: Case-insensitive match
        foreach ($phoneFields as $targetField) {
            foreach ($responseData as $key => $value) {
                if (strtolower($key) === strtolower($targetField) && !empty($value)) {
                    $phone = $this->cleanPhoneNumber($value);
                    if (!empty($phone) && $this->isValidPhoneNumber($phone)) {
                        \Illuminate\Support\Facades\Log::info('Found case-insensitive phone field match', [
                            'target_field' => $targetField,
                            'actual_field' => $key,
                            'original_value' => $value,
                            'cleaned_phone' => $phone
                        ]);
                        return $phone;
                    }
                }
            }
        }

        // STEP 3: Partial keyword match (contains phone-related words)
        $phoneKeywords = ['phone', 'telepon', 'telp', 'hp', 'mobile', 'wa', 'whatsapp', 'contact', 'kontak'];
        foreach ($responseData as $key => $value) {
            if (empty($value)) continue;

            $keyLower = strtolower($key);
            foreach ($phoneKeywords as $keyword) {
                if (strpos($keyLower, $keyword) !== false) {
                    $phone = $this->cleanPhoneNumber($value);
                    if (!empty($phone) && $this->isValidPhoneNumber($phone)) {
                        \Illuminate\Support\Facades\Log::info('Found partial keyword phone field match', [
                            'field' => $key,
                            'keyword' => $keyword,
                            'original_value' => $value,
                            'cleaned_phone' => $phone
                        ]);
                        return $phone;
                    }
                }
            }
        }

        // STEP 4: Type-based search (look for tel input fields from form template)
        try {
            $telFields = $this->formTemplate->fields()->where('type', 'tel')->pluck('name');
            foreach ($telFields as $fieldName) {
                if (isset($responseData[$fieldName]) && !empty($responseData[$fieldName])) {
                    $phone = $this->cleanPhoneNumber($responseData[$fieldName]);
                    if (!empty($phone) && $this->isValidPhoneNumber($phone)) {
                        \Illuminate\Support\Facades\Log::info('Found phone via tel field type', [
                            'field' => $fieldName,
                            'original_value' => $responseData[$fieldName],
                            'cleaned_phone' => $phone
                        ]);
                        return $phone;
                    }
                }
            }
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::debug('Could not check tel fields from form template', [
                'error' => $e->getMessage()
            ]);
        }

        // If no phone field is found, log comprehensive debug info
        \Illuminate\Support\Facades\Log::warning('No phone field found in form response', [
            'form_response_id' => $this->id,
            'registration_number' => $this->registration_number,
            'form_template_id' => $this->form_template_id,
            'response_data_keys' => array_keys($responseData),
            'response_data_values_sample' => array_map(function ($v) {
                return is_string($v) ? substr($v, 0, 50) : $v;
            }, array_slice($responseData, 0, 5, true)),
            'searched_phone_fields' => $phoneFields,
            'searched_keywords' => $phoneKeywords
        ]);

        return "";
    }

    /**
     * Clean and format phone number
     */
    private function cleanPhoneNumber($phone): string
    {
        if (empty($phone)) return "";

        // Convert to string and trim
        $phone = trim((string)$phone);

        // Remove common separators and formatting
        $phone = preg_replace('/[\s\-\(\)\+\.]/i', '', $phone);

        // Remove non-numeric characters except +
        $phone = preg_replace('/[^0-9\+]/', '', $phone);

        // Handle different formats
        if (preg_match('/^\+?62/', $phone)) {
            // Already has country code
            $phone = preg_replace('/^\+?62/', '62', $phone);
        } elseif (preg_match('/^0/', $phone)) {
            // Indonesian format starting with 0
            $phone = '62' . substr($phone, 1);
        } elseif (preg_match('/^8[0-9]/', $phone)) {
            // Indonesian format without 0
            $phone = '62' . $phone;
        }

        // Validate final format (should be 62 + 8-13 digits)
        if (preg_match('/^62[0-9]{8,13}$/', $phone)) {
            return $phone;
        }

        // If validation fails, log it but still return the cleaned phone
        \Illuminate\Support\Facades\Log::debug('Phone number format validation failed', [
            'original_phone' => $phone,
            'expected_format' => '62xxxxxxxxxx (8-13 digits after 62)'
        ]);

        return $phone;
    }

    /**
     * Validate if phone number looks valid
     */
    private function isValidPhoneNumber($phone): bool
    {
        if (empty($phone)) {
            return false;
        }

        // Phone number should be between 8-15 digits
        if (!preg_match('/^[0-9]{8,15}$/', $phone)) {
            return false;
        }

        // Reject obviously invalid numbers
        if (in_array($phone, ['0', '00', '000', '0000', '00000', '123456789', '987654321'])) {
            return false;
        }

        // Additional validation for Indonesian numbers
        if (preg_match('/^62/', $phone)) {
            // Should be 62 + 8-13 digits (total 10-15)
            return preg_match('/^628[0-9]{8,12}$/', $phone);
        }

        return true;
    }

    /**
     * Save response data to dynamic table
     */
    public function saveResponseToDynamicTable()
    {
        if ($this->formTemplate) {
            return $this->formTemplate->saveResponseToDynamicTable($this);
        }

        return false;
    }

    /**
     * Get dynamic table data for this response
     */
    public function getDynamicTableData()
    {
        if (!$this->formTemplate) {
            return [];
        }

        $tableName = $this->formTemplate->getDynamicTableName();

        if (!Schema::hasTable($tableName)) {
            return [];
        }
        return DB::table($tableName)
            ->where('form_response_id', $this->id)
            ->first();
    }

    /**
     * Gets the merged data from both response_data and dynamic table
     */
    protected function mergedData(): Attribute
    {
        return Attribute::make(
            get: function () {
                $dynamicData = $this->getDynamicTableData();

                if (!$dynamicData) {
                    return $this->response_data;
                }

                // Convert object to array and remove system columns
                $dynamicArray = get_object_vars($dynamicData);
                unset($dynamicArray['id']);
                unset($dynamicArray['form_response_id']);
                unset($dynamicArray['created_at']);
                unset($dynamicArray['updated_at']);

                // Merge with response_data, with dynamic data taking precedence
                return array_merge($this->response_data ?? [], $dynamicArray);
            }
        );
    }

    /**
     * Generate a unique registration number
     */
    public static function generateRegistrationNumber()
    {
        $prefix = 'FORM-';
        $date = now()->format('Ymd');
        $randomPart = strtoupper(substr(md5(microtime()), 0, 6));

        $baseNumber = $prefix . $date . '-' . $randomPart;

        // Check if this number already exists
        $exists = self::where('registration_number', $baseNumber)->exists();

        if ($exists) {
            // Add a random suffix to make it unique
            return $prefix . $date . '-' . $randomPart . strtoupper(substr(md5(rand()), 0, 3));
        }

        return $baseNumber;
    }

    /**
     * Get the QR code for this form response
     */
    public function getQrCodeAttribute()
    {
        // Generate QR code using the registration number
        $qrCode = \SimpleSoftwareIO\QrCode\Facades\QrCode::size(200)
            ->format('svg')
            ->generate($this->registration_number);

        return $qrCode;
    }

    /**
     * Get QR code as URL
     */
    public function getQrCodeUrlAttribute()
    {
        $svg = $this->qr_code;
        return 'data:image/svg+xml;base64,' . base64_encode($svg);
    }

    /**
     * Boot function to handle events
     */
    protected static function boot()
    {
        parent::boot();

        // After update, update dynamic table
        static::updated(function ($formResponse) {
            if ($formResponse->isDirty('response_data')) {
                $formResponse->saveResponseToDynamicTable();
            }

            // Check if status changed to confirmed
            if ($formResponse->isDirty('status') && $formResponse->status === 'confirmed') {
                // Add 1 video quota every time status becomes confirmed (for both paid and free)
                $formResponse->video_quota = ($formResponse->video_quota ?? 0) + 1;
                $formResponse->saveQuietly(); // Save without triggering events again

                \Illuminate\Support\Facades\Log::info('Form response video quota incremented by 1 on confirmation', [
                    'form_response_id' => $formResponse->id,
                    'registration_number' => $formResponse->registration_number,
                    'previous_quota' => ($formResponse->video_quota ?? 0) - 1,
                    'new_quota' => $formResponse->video_quota,
                    'increment' => 1
                ]);
            }
        });

        // After creation, handle immediate confirmation for free forms
        static::created(function ($formResponse) {
            $formResponse->saveResponseToDynamicTable();

            // If created with confirmed status (free form), add quota immediately
            if ($formResponse->status === 'confirmed') {
                $formResponse->video_quota = ($formResponse->video_quota ?? 0) + 1;
                $formResponse->saveQuietly();

                \Illuminate\Support\Facades\Log::info('Video quota assigned on free form response creation', [
                    'form_response_id' => $formResponse->id,
                    'registration_number' => $formResponse->registration_number,
                    'quota' => $formResponse->video_quota
                ]);
            }
        });

        // Before create, generate registration number if not provided
        static::creating(function ($formResponse) {
            if (empty($formResponse->registration_number)) {
                $formResponse->registration_number = self::generateRegistrationNumber();
            }
        });
    }

    /**
     * Get the youtube videos for this response
     */
    public function youtubeVideos()
    {
        return $this->hasMany(YoutubeVideo::class);
    }

    /**
     * Get approved youtube videos for this response
     */
    public function approvedYoutubeVideos()
    {
        return $this->hasMany(YoutubeVideo::class)->where('status', 'approved');
    }

    /**
     * Check if this response is for video contest
     */
    public function isVideoContest(): bool
    {
        return $this->formTemplate && $this->formTemplate->isVideoContest();
    }

    /**
     * Get video submission count for this response
     */
    public function getVideoSubmissionCount(): int
    {
        return $this->youtubeVideos()->count();
    }

    /**
     * Check if can submit more videos
     */
    public function canSubmitMoreVideos(): bool
    {
        if (!$this->isVideoContest()) {
            return false;
        }

        $maxVideos = $this->formTemplate->getMaxVideosPerSubmission();
        $currentCount = $this->getVideoSubmissionCount();

        return $currentCount < $maxVideos;
    }

    /**
     * Get video submission URLs from response data
     */
    public function getVideoUrlsFromResponseData(): array
    {
        $urls = [];

        if ($this->response_data && is_array($this->response_data)) {
            foreach ($this->response_data as $key => $value) {
                if (strpos($key, 'youtube_url') !== false || strpos($key, 'video_url') !== false) {
                    if (is_string($value) && YoutubeVideo::validateYouTubeUrl($value)) {
                        $urls[] = $value;
                    }
                }
            }
        }

        return $urls;
    }
}
