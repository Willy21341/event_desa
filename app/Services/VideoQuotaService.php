<?php

namespace App\Services;

use App\Models\Registration;
use App\Models\FormResponse;
use App\Models\Event;
use Illuminate\Support\Facades\Log;

class VideoQuotaService
{
    /**
     * Check if email/phone has video quota for specific event
     *
     * @param string $emailOrPhone
     * @param Event $event
     * @return array
     */
    public function checkQuota(string $emailOrPhone, Event $event): array
    {
        // First check ticket registrations
        $registration = Registration::where('event_id', $event->id)
            ->where(function ($query) use ($emailOrPhone) {
                $query->where('email', $emailOrPhone)
                    ->orWhere('phone', $emailOrPhone);
            })
            ->where(function ($query) {
                $query->where('payment_status', 'success')
                    ->orWhere('payment_status', 'paid')
                    ->orWhere('payment_status', 'settlement')
                    ->orWhere('status', 'success')
                    ->orWhere('status', 'confirmed');
            })
            ->first();

        if ($registration) {
            $hasQuota = $registration->hasVideoQuota();
            $remaining = $registration->getRemainingVideoQuota();

            return [
                'has_quota' => $hasQuota,
                'message' => $hasQuota
                    ? "Kuota video tersedia: {$remaining} video"
                    : 'Kuota video sudah habis',
                'registration' => $registration,
                'form_response' => null,
                'quota_remaining' => $remaining
            ];
        }

        // If no ticket registration found, check form responses
        // Now using standardized field names (participant_email, participant_phone)
        $formResponse = FormResponse::where('event_id', $event->id)
            ->where(function ($query) use ($emailOrPhone) {
                $query->whereJsonContains('response_data->participant_email', $emailOrPhone)
                    ->orWhereJsonContains('response_data->participant_phone', $emailOrPhone);
            })
            ->where(function ($query) {
                $query->where('payment_status', 'success')
                    ->orWhere('payment_status', 'paid')
                    ->orWhere('payment_status', 'settlement')
                    ->orWhere('payment_status', 'free')
                    ->orWhere('status', 'success')
                    ->orWhere('status', 'confirmed');
            })
            ->first();

        if (!$formResponse) {
            return [
                'has_quota' => false,
                'message' => 'Email/No HP tidak ditemukan atau belum melakukan pembayaran untuk event ini.',
                'registration' => null,
                'form_response' => null,
                'quota_remaining' => 0
            ];
        }

        $hasQuota = ($formResponse->video_quota ?? 0) > ($formResponse->video_quota_used ?? 0);
        $remaining = ($formResponse->video_quota ?? 0) - ($formResponse->video_quota_used ?? 0);

        return [
            'has_quota' => $hasQuota,
            'message' => $hasQuota
                ? "Kuota video tersedia: {$remaining} video"
                : 'Kuota video sudah habis',
            'registration' => null,
            'form_response' => $formResponse,
            'quota_remaining' => $remaining
        ];
    }

    /**
     * Use quota for video upload (works with both Registration and FormResponse)
     *
     * @param Registration|FormResponse $record
     * @return bool
     */
    public function useQuota($record): bool
    {
        if ($record instanceof Registration) {
            if (!$record->hasVideoQuota()) {
                return false;
            }

            $success = $record->useVideoQuota();

            if ($success) {
                Log::info("Video quota used for registration", [
                    'registration_id' => $record->id,
                    'email' => $record->email,
                    'phone' => $record->phone,
                    'remaining_quota' => $record->getRemainingVideoQuota()
                ]);
            }

            return $success;
        }

        if ($record instanceof FormResponse) {
            $hasQuota = ($record->video_quota ?? 0) > ($record->video_quota_used ?? 0);
            if (!$hasQuota) {
                return false;
            }

            $record->video_quota_used = ($record->video_quota_used ?? 0) + 1;
            $success = $record->save();

            if ($success) {
                Log::info("Video quota used for form response", [
                    'form_response_id' => $record->id,
                    'remaining_quota' => ($record->video_quota ?? 0) - ($record->video_quota_used ?? 0)
                ]);
            }

            return $success;
        }

        return false;
    }

    /**
     * Return quota (when video is deleted/rejected)
     *
     * @param Registration|FormResponse $record
     * @return bool
     */
    public function returnQuota($record): bool
    {
        if ($record instanceof Registration) {
            $success = $record->returnVideoQuota();

            if ($success) {
                Log::info("Video quota returned for registration", [
                    'registration_id' => $record->id,
                    'email' => $record->email,
                    'phone' => $record->phone,
                    'remaining_quota' => $record->getRemainingVideoQuota()
                ]);
            }

            return $success;
        }

        if ($record instanceof FormResponse) {
            if (($record->video_quota_used ?? 0) > 0) {
                $record->video_quota_used = max(0, ($record->video_quota_used ?? 0) - 1);
                $success = $record->save();

                if ($success) {
                    Log::info("Video quota returned for form response", [
                        'form_response_id' => $record->id,
                        'remaining_quota' => ($record->video_quota ?? 0) - ($record->video_quota_used ?? 0)
                    ]);
                }

                return $success;
            }
        }

        return false;
    }

    /**
     * Set initial quota when payment is confirmed
     *
     * @param Registration $registration
     * @return void
     */
    public function setInitialQuota(Registration $registration): void
    {
        if ($registration->ticket && $registration->ticket->video_quota > 0) {
            $registration->update([
                'video_quota' => $registration->ticket->video_quota
            ]);

            Log::info("Initial video quota set", [
                'registration_id' => $registration->id,
                'email' => $registration->email,
                'phone' => $registration->phone,
                'quota' => $registration->ticket->video_quota
            ]);
        }
    }

    /**
     * Enhanced field detection with flexible naming support
     */
    private function findEmailInResponseData($responseData, $emailOrPhone): bool
    {
        if (!is_array($responseData)) {
            return false;
        }

        // Exact matches (current system)
        $exactEmailFields = ['participant_email', 'email'];
        $exactPhoneFields = ['participant_phone', 'phone'];

        foreach ($exactEmailFields as $field) {
            if (isset($responseData[$field]) && $responseData[$field] === $emailOrPhone) {
                return true;
            }
        }

        foreach ($exactPhoneFields as $field) {
            if (isset($responseData[$field]) && $responseData[$field] === $emailOrPhone) {
                return true;
            }
        }

        // Flexible matching for custom field names
        $emailKeywords = ['email', 'mail', 'surel'];
        $phoneKeywords = ['phone', 'hp', 'telepon', 'whatsapp', 'wa', 'nomor'];

        foreach ($responseData as $key => $value) {
            $lowerKey = strtolower($key);

            // Check if field name contains email keywords
            foreach ($emailKeywords as $keyword) {
                if (strpos($lowerKey, $keyword) !== false && $value === $emailOrPhone) {
                    return true;
                }
            }

            // Check if field name contains phone keywords  
            foreach ($phoneKeywords as $keyword) {
                if (strpos($lowerKey, $keyword) !== false && $value === $emailOrPhone) {
                    return true;
                }
            }
        }

        return false;
    }
}
