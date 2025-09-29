<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class FonteService
{
    protected $token;
    protected $baseUrl;
    protected $device;

    public function __construct()
    {
        $this->token = config('services.fonnte.token');
        $this->baseUrl = config('services.fonnte.base_url');
        $this->device = config('services.fonnte.device');
    }

    /**
     * Send WhatsApp message
     *
     * @param string $target Phone number with country code (e.g., 6281234567890)
     * @param string $message Message content
     * @param array $options Additional options
     * @return array
     */
    public function sendMessage($target, $message, $options = [])
    {
        try {
            $data = [
                'target' => $this->formatPhoneNumber($target),
                'message' => $message,
            ];

            // Add device if specified
            if ($this->device) {
                $data['device'] = $this->device;
            }

            // Merge additional options
            $data = array_merge($data, $options);

            $response = Http::timeout(30) // 30 detik timeout
                ->asForm()
                ->withHeaders([
                    'Authorization' => $this->token
                ])
                ->post($this->baseUrl . '/send', $data);

            $result = $response->json();

            if (!$response->successful()) {
                Log::warning('Fonnte WhatsApp failed', [
                    'target' => $this->formatPhoneNumber($target),
                    'status' => $response->status(),
                    'response' => $result
                ]);
            }

            return [
                'success' => $response->successful(),
                'data' => $result,
                'status_code' => $response->status(),
                'message' => $result['detail'] ?? $result['reason'] ?? 'Unknown error'
            ];
        } catch (\Illuminate\Http\Client\ConnectionException $e) {
            Log::error('Fonnte WhatsApp connection error', [
                'error' => $e->getMessage(),
                'target' => $target,
                'base_url' => $this->baseUrl
            ]);

            return [
                'success' => false,
                'error' => 'Connection timeout - Please check your internet connection and try again',
                'technical_error' => $e->getMessage()
            ];
        } catch (\Exception $e) {
            Log::error('Fonnte WhatsApp error', [
                'error' => $e->getMessage(),
                'target' => $target,
                'trace' => $e->getTraceAsString()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Send WhatsApp message with file/document
     *
     * @param string $target Phone number
     * @param string $message Message content
     * @param string $fileUrl URL to file
     * @param string $filename Optional filename
     * @return array
     */
    public function sendDocument($target, $message, $fileUrl, $filename = null)
    {
        $options = [
            'file' => $fileUrl
        ];

        if ($filename) {
            $options['filename'] = $filename;
        }

        return $this->sendMessage($target, $message, $options);
    }

    /**
     * Send WhatsApp message with image
     *
     * @param string $target Phone number
     * @param string $message Message content
     * @param string $imageUrl URL to image
     * @return array
     */
    public function sendImage($target, $message, $imageUrl)
    {
        return $this->sendMessage($target, $message, [
            'file' => $imageUrl
        ]);
    }

    /**
     * Send bulk WhatsApp messages
     *
     * @param array $targets Array of phone numbers
     * @param string $message Message content
     * @param int $delay Delay between messages in seconds
     * @return array
     */
    public function sendBulkMessage($targets, $message, $delay = 1)
    {
        $results = [];

        foreach ($targets as $target) {
            $result = $this->sendMessage($target, $message);
            $results[] = [
                'target' => $target,
                'result' => $result
            ];

            // Add delay between messages to avoid spam
            if ($delay > 0) {
                sleep($delay);
            }
        }

        return $results;
    }

    /**
     * Get device status
     *
     * @return array
     */
    public function getDeviceStatus()
    {
        try {
            $response = Http::asForm()->withHeaders([
                'Authorization' => $this->token
            ])->post($this->baseUrl . '/device');

            return [
                'success' => $response->successful(),
                'data' => $response->json(),
                'status_code' => $response->status()
            ];
        } catch (\Exception $e) {
            Log::error('Fonnte device status error', [
                'error' => $e->getMessage()
            ]);

            return [
                'success' => false,
                'error' => $e->getMessage()
            ];
        }
    }

    /**
     * Format phone number to international format with comprehensive validation
     *
     * @param string $phone
     * @return string
     */
    public function formatPhoneNumber($phone)
    {
        if (empty($phone)) {
            return '';
        }

        // Convert to string and trim
        $originalPhone = $phone;
        $phone = trim((string)$phone);

        // Remove all non-numeric characters except +
        $phone = preg_replace('/[^0-9\+]/', '', $phone);

        // Handle various input formats
        if (preg_match('/^\+62/', $phone)) {
            // Format: +628123456789
            $phone = substr($phone, 1); // Remove +, keep 628123456789
        } elseif (preg_match('/^62/', $phone)) {
            // Format: 628123456789 (already correct)
            // Do nothing
        } elseif (preg_match('/^08/', $phone)) {
            // Format: 08123456789 (Indonesian local format)
            $phone = '62' . substr($phone, 1); // Convert to 628123456789
        } elseif (preg_match('/^8[0-9]/', $phone)) {
            // Format: 8123456789 (missing country code and leading 0)
            $phone = '62' . $phone; // Convert to 628123456789
        } elseif (preg_match('/^0[1-9]/', $phone)) {
            // Format: 021123456 (landline, not mobile)
            $phone = '62' . substr($phone, 1);
        } else {
            // Unknown format, try to add 62 prefix
            if (!preg_match('/^62/', $phone)) {
                $phone = '62' . $phone;
            }
        }

        // Final validation
        $isValid = $this->isValidWhatsAppNumber($phone);

        return $phone;
    }

    /**
     * Enhanced validation for WhatsApp numbers
     *
     * @param string $phone
     * @return bool
     */
    public function isValidWhatsAppNumber($phone)
    {
        if (empty($phone)) return false;

        // Don't call formatPhoneNumber here to avoid infinite recursion
        // Just validate the phone as is
        $phone = trim((string)$phone);

        // Remove all non-numeric characters except +
        $cleanPhone = preg_replace('/[^0-9\+]/', '', $phone);

        // Convert to 62 format if needed
        if (preg_match('/^\+62/', $cleanPhone)) {
            $cleanPhone = substr($cleanPhone, 1); // Remove +, keep 628123456789
        } elseif (preg_match('/^08/', $cleanPhone)) {
            $cleanPhone = '62' . substr($cleanPhone, 1); // Convert to 628123456789
        } elseif (preg_match('/^8[0-9]/', $cleanPhone) && !preg_match('/^62/', $cleanPhone)) {
            $cleanPhone = '62' . $cleanPhone; // Convert to 628123456789
        }

        // Indonesian mobile numbers validation
        // Format: 62 + 8xx-xxxx-xxxx (8-13 digits after 62)
        $isValid = preg_match('/^628[0-9]{8,12}$/', $cleanPhone);

        return $isValid;
    }

    /**
     * Test connection to Fonnte API
     *
     * @return array
     */
    public function testConnection()
    {
        try {
            // Test with GET request to validate token
            $response = Http::withHeaders([
                'Authorization' => $this->token
            ])->get($this->baseUrl . '/validate-token');

            if ($response->status() === 404) {
                // If validate-token endpoint doesn't exist, try device endpoint
                $response = Http::asForm()->withHeaders([
                    'Authorization' => $this->token
                ])->post($this->baseUrl . '/device');
            }

            $responseData = $response->json();

            return [
                'success' => $response->successful(),
                'message' => $response->successful() ? 'Connection successful' : 'Connection failed',
                'data' => $responseData,
                'status_code' => $response->status(),
                'raw_response' => $response->body()
            ];
        } catch (\Exception $e) {
            return [
                'success' => false,
                'message' => 'Connection error: ' . $e->getMessage(),
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ];
        }
    }
}
