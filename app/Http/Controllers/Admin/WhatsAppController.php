<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Services\FonteService;
use App\Services\NotificationService;
use App\Models\Event;
use App\Models\Registration;
use App\Models\FormResponse;
use App\Models\StandBooking;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class WhatsAppController extends Controller
{
    protected $fonteService;
    protected $notificationService;

    public function __construct(FonteService $fonteService, NotificationService $notificationService)
    {
        $this->fonteService = $fonteService;
        $this->notificationService = $notificationService;
    }

    /**
     * Show WhatsApp management dashboard
     */
    public function index()
    {
        $deviceStatus = $this->fonteService->getDeviceStatus();

        return view('dashboards.admin.whatsapp.index', [
            'deviceStatus' => $deviceStatus
        ]);
    }

    /**
     * Test WhatsApp connection
     */
    public function testConnection()
    {
        $result = $this->fonteService->testConnection();

        return response()->json([
            'success' => $result['success'],
            'message' => $result['message'],
            'data' => $result['data'] ?? null
        ]);
    }

    /**
     * Send test WhatsApp message
     */
    public function sendTestMessage(Request $request)
    {
        $request->validate([
            'phone' => 'required|string',
            'message' => 'required|string|max:1000'
        ]);

        $result = $this->fonteService->sendMessage(
            $request->phone,
            $request->message
        );

        return response()->json([
            'success' => $result['success'],
            'message' => $result['success'] ? 'Test message sent successfully!' : 'Failed to send test message',
            'data' => $result['data'] ?? null,
            'error' => $result['error'] ?? null
        ]);
    }

    /**
     * Send event reminders via WhatsApp
     */
    public function sendEventReminders(Request $request)
    {
        $request->validate([
            'event_id' => 'required|exists:events,id',
            'hours_before' => 'integer|min:1|max:168' // Max 1 week
        ]);

        $event = Event::findOrFail($request->event_id);
        $hoursBefore = $request->hours_before ?? 24;

        $results = $this->notificationService->sendEventWhatsAppReminder($event, $hoursBefore);

        $successCount = is_array($results) ? count(array_filter($results, function ($r) {
            return $r['success'] ?? false;
        })) : 0;

        $totalCount = is_array($results) ? count($results) : 0;

        return response()->json([
            'success' => true,
            'message' => "Event reminders sent: {$successCount}/{$totalCount} successful",
            'results' => $results
        ]);
    }

    /**
     * Send payment reminders via WhatsApp
     */
    public function sendPaymentReminders()
    {
        $results = [];

        // Get pending payments from last 3 days
        $pendingRegistrations = Registration::where('payment_status', 'pending')
            ->where('created_at', '>=', now()->subDays(3))
            ->with(['event', 'ticket'])
            ->get();

        $pendingFormResponses = FormResponse::where('payment_status', 'pending')
            ->where('created_at', '>=', now()->subDays(3))
            ->with(['event', 'formTemplate'])
            ->get();

        $pendingStandBookings = StandBooking::where('payment_status', 'pending')
            ->where('created_at', '>=', now()->subDays(3))
            ->with(['event', 'stand'])
            ->get();

        // Send reminders for ticket registrations
        foreach ($pendingRegistrations as $registration) {
            $result = $this->notificationService->sendWhatsAppPaymentReminder('ticket', $registration);
            $results[] = [
                'type' => 'ticket',
                'number' => $registration->registration_number,
                'success' => $result['success'] ?? false
            ];
        }

        // Send reminders for form responses
        foreach ($pendingFormResponses as $formResponse) {
            $result = $this->notificationService->sendWhatsAppPaymentReminder('form', $formResponse);
            $results[] = [
                'type' => 'form',
                'number' => $formResponse->registration_number,
                'success' => $result['success'] ?? false
            ];
        }

        // Send reminders for stand bookings
        foreach ($pendingStandBookings as $standBooking) {
            $result = $this->notificationService->sendWhatsAppPaymentReminder('stand', $standBooking);
            $results[] = [
                'type' => 'stand',
                'number' => $standBooking->booking_number,
                'success' => $result['success'] ?? false
            ];
        }

        $successCount = count(array_filter($results, function ($r) {
            return $r['success'];
        }));
        $totalCount = count($results);

        return response()->json([
            'success' => true,
            'message' => "Payment reminders sent: {$successCount}/{$totalCount} successful",
            'results' => $results
        ]);
    }

    /**
     * Send bulk WhatsApp messages
     */
    public function sendBulkMessage(Request $request)
    {
        $request->validate([
            'phones' => 'required|array',
            'phones.*' => 'required|string',
            'message' => 'required|string|max:1000',
            'delay' => 'integer|min:0|max:10'
        ]);

        $delay = $request->delay ?? 1;
        $results = $this->fonteService->sendBulkMessage(
            $request->phones,
            $request->message,
            $delay
        );

        $successCount = count(array_filter($results, function ($r) {
            return $r['result']['success'] ?? false;
        }));

        return response()->json([
            'success' => true,
            'message' => "Bulk messages sent: {$successCount}/" . count($results) . " successful",
            'results' => $results
        ]);
    }

    /**
     * Get WhatsApp statistics
     */
    public function getStatistics()
    {
        // Count recent registrations with phone numbers
        $recentRegistrations = Registration::where('created_at', '>=', now()->subDays(7))
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->count();

        // Count recent form responses with phone numbers
        $recentFormResponses = FormResponse::where('created_at', '>=', now()->subDays(7))
            ->whereHas('formTemplate', function ($q) {
                // This would need to be adjusted based on how you store phone in form responses
            })
            ->count();

        // Count recent stand bookings with phone numbers
        $recentStandBookings = StandBooking::where('created_at', '>=', now()->subDays(7))
            ->whereNotNull('phone')
            ->where('phone', '!=', '')
            ->count();

        return response()->json([
            'recent_registrations_with_phone' => $recentRegistrations,
            'recent_form_responses_with_phone' => $recentFormResponses,
            'recent_stand_bookings_with_phone' => $recentStandBookings,
            'total_with_phone' => $recentRegistrations + $recentFormResponses + $recentStandBookings
        ]);
    }

    /**
     * Validate phone number format
     */
    public function validatePhone(Request $request)
    {
        $request->validate([
            'phone' => 'required|string'
        ]);

        $isValid = $this->fonteService->isValidWhatsAppNumber($request->phone);
        $formatted = $this->fonteService->formatPhoneNumber($request->phone);

        return response()->json([
            'is_valid' => $isValid,
            'original' => $request->phone,
            'formatted' => $formatted
        ]);
    }
}
