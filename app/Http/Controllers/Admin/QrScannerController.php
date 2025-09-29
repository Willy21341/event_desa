<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Registration;
use App\Models\FormResponse;
use App\Models\StandBooking;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class QrScannerController extends Controller
{
    public function showQrScanner()
    {
        return view('dashboards.admin.qr_scanner.index');
    }

    public function showTicketQrScanner()
    {
        return view('dashboards.admin.qr_scanner.ticket_scanner');
    }

    public function showFormQrScanner()
    {
        return view('dashboards.admin.qr_scanner.form_scanner');
    }

    public function showStandQrScanner()
    {
        return view('dashboards.admin.qr_scanner.stand_scanner');
    }

    /**
     * Process a universal QR code
     */
    public function process(Request $request)
    {
        $code = $request->code;

        // Special case: If the input is just "confirmation" or contains only route info, try to get the latest booking
        if ($code === 'confirmation' || $code === 'booking/confirmation' || $code === 'stands/booking/confirmation') {
            // Get the total number of bookings
            $totalBookings = StandBooking::count();

            // If there's only one booking in the system, use that one (useful for testing/development)
            if ($totalBookings === 1) {
                $booking = StandBooking::with(['stand', 'event'])->first();

                if ($booking) {
                    return response()->json([
                        'success' => true,
                        'type' => 'stand',
                        'message' => 'Stand booking found (only booking in system)',
                        'data' => [
                            'booking' => $booking,
                            'stand' => $booking->stand,
                            'event' => $booking->event,
                            'redirect' => route('admin.stand-bookings.show', $booking->id)
                        ]
                    ]);
                }
            } else if ($totalBookings > 0) {
                // If there are multiple bookings, get the most recent one
                $booking = StandBooking::with(['stand', 'event'])
                    ->orderBy('created_at', 'desc')
                    ->first();

                if ($booking) {
                    // Check if already verified
                    $alreadyVerified = $booking->verified_at !== null;
                    $message = $alreadyVerified ? 'Already verified' : 'Verification successful';

                    // Update verification status if not already verified
                    if (!$alreadyVerified) {
                        $booking->verified_at = now();
                        $booking->save();
                    }

                    return response()->json([
                        'success' => true,
                        'message' => $message . ' (most recent booking)',
                        'data' => [
                            'booking' => $booking,
                            'stand' => $booking->stand,
                            'event' => $booking->event,
                            'verification_time' => $alreadyVerified ? $booking->verified_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                        ]
                    ]);
                }
            }

            // If no bookings were found
            return response()->json([
                'success' => false,
                'message' => 'No stand bookings found in the system'
            ]);
        }

        // Check if it's a registration/ticket code
        if (preg_match('/^REG-\d{8}-[A-Z0-9]+$/i', $code) || preg_match('/^REG-\d+-\d+$/i', $code)) {
            $registration = Registration::with(['event', 'ticket'])->where('registration_number', $code)->first();

            // If not found, try to search with LIKE to find similar registration codes
            if (!$registration && strpos($code, 'REG-') === 0) {
                $parts = explode('-', $code);
                if (count($parts) >= 3) {
                    // Try matching on the unique parts (last part)
                    $uniquePart = end($parts);
                    $registration = Registration::with(['event', 'ticket'])
                        ->where('registration_number', 'like', '%' . $uniquePart . '%')
                        ->first();
                }
            }

            if ($registration) {
                // Get properties for the JSON response (not added to model)
                $eventName = $registration->event ? $registration->event->title : 'N/A';
                $ticketName = $registration->ticket ? $registration->ticket->name : 'N/A';
                $ticketPrice = $registration->ticket ? number_format($registration->ticket->price, 0, ',', '.') : 'N/A';

                // Create a new response object with the virtual properties
                $responseData = $registration->toArray();
                $responseData['event_name'] = $eventName;
                $responseData['ticket_name'] = $ticketName;
                $responseData['ticket_price'] = $ticketPrice;

                return response()->json([
                    'success' => true,
                    'type' => 'ticket',
                    'data' => [
                        'registration' => $responseData,
                        'redirect' => route('admin.ticket-bookings.show', $registration->id)
                    ]
                ]);
            }
        }

        // Check if it's a form response code
        if (preg_match('/^FORM-\d{8}-[A-Z0-9]+$/i', $code) || preg_match('/^FORM-\d+-\d+$/i', $code)) {
            $response = FormResponse::with(['formTemplate.event'])->where('registration_number', $code)->first();

            // If not found, try to search with LIKE to find similar form codes
            if (!$response && strpos($code, 'FORM-') === 0) {
                $parts = explode('-', $code);
                if (count($parts) >= 3) {
                    // Try matching on the unique parts (last part)
                    $uniquePart = end($parts);
                    $response = FormResponse::with(['formTemplate.event'])
                        ->where('registration_number', 'like', '%' . $uniquePart . '%')
                        ->first();
                }
            }

            if ($response) {
                // Get form template name and event name as separate variables (not assigned to model)
                $formTemplateName = $response->formTemplate ? $response->formTemplate->name : 'N/A';
                $eventName = $response->formTemplate && $response->formTemplate->event ? $response->formTemplate->event->title : 'N/A';

                // Create a new response object with the virtual properties for the JSON response
                $responseData = $response->toArray();
                $responseData['form_template_name'] = $formTemplateName;
                $responseData['event_name'] = $eventName;

                return response()->json([
                    'success' => true,
                    'type' => 'form',
                    'data' => [
                        'response' => $responseData,
                        'redirect' => route('admin.form-responses.show', $response->id)
                    ]
                ]);
            }
        }

        // Check if it's a stand booking code
        if (preg_match('/^STAND-\d{8}-[A-Z0-9]+$/i', $code) || preg_match('/^STD-\d{8}-[A-Z0-9]+$/i', $code)) {
            $booking = StandBooking::with(['stand', 'event'])->where('booking_number', $code)->first();

            // If not found, try to search with LIKE to find similar stand booking codes
            if (!$booking && strpos($code, 'STAND-') === 0) {
                $parts = explode('-', $code);
                if (count($parts) >= 3) {
                    // Try matching on the unique parts (last part)
                    $uniquePart = end($parts);
                    $booking = StandBooking::with(['stand', 'event'])
                        ->where('booking_number', 'like', '%' . $uniquePart . '%')
                        ->first();
                }
            }

            if ($booking) {
                // Get properties for the JSON response (not added to model)
                $standName = $booking->stand ? $booking->stand->name : 'N/A';
                $eventName = $booking->event ? $booking->event->title : 'N/A';

                // Create a new response object with the virtual properties
                $responseData = $booking->toArray();
                $responseData['stand_name'] = $standName;
                $responseData['event_name'] = $eventName;

                return response()->json([
                    'success' => true,
                    'type' => 'stand',
                    'data' => [
                        'booking' => $responseData,
                        'stand' => $booking->stand,
                        'event' => $booking->event,
                        'redirect' => route('admin.stand-bookings.show', $booking->id)
                    ]
                ]);
            }
        }

        // Last attempt: Try with a completely raw approach for problematic QR codes
        // This is especially for REG codes like REG2506136167 -> REG-25061361-67
        if (strlen($code) >= 6) {
            $prefixes = ['REG', 'FORM', 'STAND', 'STD'];

            foreach ($prefixes as $prefix) {
                if (stripos($code, $prefix) === 0) {
                    // Found a matching prefix, try to normalize the code
                    $withoutPrefix = substr($code, strlen($prefix));

                    // Try to make dashed format for direct matching
                    // For example: REG2506136167 -> REG-25061361-67
                    if (is_numeric($withoutPrefix) && strlen($withoutPrefix) >= 8) {
                        // Try different splits for numeric parts
                        $splits = [];

                        // Split in half
                        $middle = ceil(strlen($withoutPrefix) / 2);
                        $splits[] = $prefix . '-' . substr($withoutPrefix, 0, $middle) . '-' . substr($withoutPrefix, $middle);

                        // Split at 8 digits then remainder (REG-xxxxxxxx-xxx)
                        if (strlen($withoutPrefix) > 8) {
                            $splits[] = $prefix . '-' . substr($withoutPrefix, 0, 8) . '-' . substr($withoutPrefix, 8);
                        }

                        // Common 8-2 split for many systems (REG-xxxxxxxx-xx)
                        if (strlen($withoutPrefix) >= 10) {
                            $splits[] = $prefix . '-' . substr($withoutPrefix, 0, 8) . '-' . substr($withoutPrefix, 8);
                        }

                        // Try each split pattern
                        foreach ($splits as $normalizedCode) {
                            // Try different models based on prefix
                            if (in_array($prefix, ['REG', 'TICKET'])) {
                                $item = Registration::with(['event', 'ticket'])->where('registration_number', $normalizedCode)->first();
                                if ($item) {
                                    // Get properties for the JSON response (not added to model)
                                    $eventName = $item->event ? $item->event->title : 'N/A';
                                    $ticketName = $item->ticket ? $item->ticket->name : 'N/A';
                                    $ticketPrice = $item->ticket ? number_format($item->ticket->price, 0, ',', '.') : 'N/A';

                                    // Create a new response object with the virtual properties
                                    $responseData = $item->toArray();
                                    $responseData['event_name'] = $eventName;
                                    $responseData['ticket_name'] = $ticketName;
                                    $responseData['ticket_price'] = $ticketPrice;

                                    return response()->json([
                                        'success' => true,
                                        'type' => 'ticket',
                                        'data' => [
                                            'registration' => $responseData,
                                            'redirect' => route('admin.ticket-bookings.show', $item->id)
                                        ]
                                    ]);
                                }
                            } else if ($prefix === 'FORM') {
                                $item = FormResponse::with(['formTemplate.event'])->where('registration_number', $normalizedCode)->first();
                                if ($item) {
                                    // Add form template name and event name for easy access in frontend
                                    $item->form_template_name = $item->formTemplate ? $item->formTemplate->name : 'N/A';
                                    $item->event_name = $item->formTemplate && $item->formTemplate->event ? $item->formTemplate->event->title : 'N/A';

                                    return response()->json([
                                        'success' => true,
                                        'type' => 'form',
                                        'data' => [
                                            'response' => $item,
                                            'redirect' => route('admin.form-responses.show', $item->id)
                                        ]
                                    ]);
                                }
                            } else if (in_array($prefix, ['STAND', 'STD'])) {
                                $item = StandBooking::with(['stand', 'event'])->where('booking_number', $normalizedCode)->first();
                                if ($item) {
                                    // Add stand name and event name for easy access in frontend
                                    $item->stand_name = $item->stand ? $item->stand->name : 'N/A';
                                    $item->event_name = $item->event ? $item->event->title : 'N/A';

                                    return response()->json([
                                        'success' => true,
                                        'type' => 'stand',
                                        'data' => [
                                            'booking' => $item,
                                            'redirect' => route('admin.stand-bookings.show', $item->id)
                                        ]
                                    ]);
                                }
                            }
                        }
                    }
                }
            }
        }

        // If we reach here, no valid QR code was found
        return response()->json([
            'success' => false,
            'message' => 'QR code not recognized'
        ]);
    }

    /**
     * Process a ticket QR code
     */
    public function processTicketQrCode(Request $request)
    {
        try {
            $registrationNumber = $request->registration_number;

            // Check if the registration number format is valid
            if (empty($registrationNumber)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration number is required'
                ]);
            }

            // Try to find the registration with exact match
            try {
                $registration = Registration::with(['event', 'ticket'])->where('registration_number', $registrationNumber)->first();
            } catch (\Exception $e) {
                Log::error('Error querying Registration:', [
                    'registration_number' => $registrationNumber,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Database query error: ' . $e->getMessage()
                ]);
            }

            // If not found, try a series of more flexible searches
            if (!$registration) {
                // 1. Check for prefix match (case insensitive)
                if (stripos($registrationNumber, 'REG') === 0 || stripos($registrationNumber, 'TICKET') === 0) {
                    try {
                        // Try to match without dashes or with different formatting
                        $searchTerm = str_replace('-', '', $registrationNumber);

                        $registration = Registration::with(['event', 'ticket'])
                            ->whereRaw("REPLACE(registration_number, '-', '') LIKE ?", [$searchTerm . '%'])
                            ->first();
                    } catch (\Exception $e) {
                        Log::error('Error in no_dash_search:', [
                            'search_term' => $searchTerm ?? 'unknown',
                            'error' => $e->getMessage()
                        ]);
                    }

                    // If still not found, try searching by just the last part of the code
                    if (!$registration && strpos($registrationNumber, '-') !== false) {
                        $parts = explode('-', $registrationNumber);
                        $uniquePart = end($parts);

                        if (strlen($uniquePart) >= 3) {
                            try {
                                $registration = Registration::with(['event', 'ticket'])
                                    ->where('registration_number', 'like', '%' . $uniquePart . '%')
                                    ->first();
                            } catch (\Exception $e) {
                                Log::error('Error in unique_part_search:', [
                                    'unique_part' => $uniquePart,
                                    'error' => $e->getMessage()
                                ]);
                            }
                        }
                    }
                }
            }

            if (!$registration) {
                return response()->json([
                    'success' => false,
                    'message' => 'Ticket registration not found'
                ]);
            }

            try {
                // Get properties as variables for the JSON response (not saved to model)
                $eventName = $registration->event ? $registration->event->title : 'N/A';
                $ticketName = $registration->ticket ? $registration->ticket->name : 'N/A';
                $ticketPrice = $registration->ticket ? number_format($registration->ticket->price, 0, ',', '.') : 'N/A';

                // Check if already checked in
                $alreadyCheckedIn = $registration->checked_in_at !== null;
                $message = $alreadyCheckedIn ? 'Already checked in' : 'Check-in successful';

                // Update check-in status if not already checked in
                if (!$alreadyCheckedIn) {
                    $registration->checked_in_at = now();
                    $registration->save(); // Only save the checked_in_at field
                }

                // Create a new response object with the virtual properties for the JSON response
                $responseData = $registration->toArray();
                $responseData['event_name'] = $eventName;
                $responseData['ticket_name'] = $ticketName;
                $responseData['ticket_price'] = $ticketPrice;

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'registration' => $responseData,
                        'check_in_time' => $alreadyCheckedIn ? $registration->checked_in_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                    ]
                ]);
            } catch (\Exception $e) {
                Log::error('Error processing ticket after retrieval:', [
                    'registration_id' => $registration->id ?? 'unknown',
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Error updating ticket: ' . $e->getMessage()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Uncaught error in processTicketQrCode:', [
                'registration_number' => $request->registration_number ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Process a form response QR code
     */
    public function processFormResponseQrCode(Request $request)
    {
        try {
            // Get registration number from either qr_code or registration_number field
            $registrationNumber = $request->qr_code ?? $request->registration_number;

            // Check if the registration number format is valid
            if (empty($registrationNumber)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Registration number is required'
                ]);
            }

            // Try to find the form response with exact match
            try {
                $response = FormResponse::with(['formTemplate.event'])->where('registration_number', $registrationNumber)->first();
            } catch (\Exception $e) {
                Log::error('Error querying FormResponse:', [
                    'registration_number' => $registrationNumber,
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Database query error: ' . $e->getMessage()
                ]);
            }

            // If not found, try a series of more flexible searches
            if (!$response) {
                // 1. Check for prefix match (case insensitive)
                if (stripos($registrationNumber, 'FORM') === 0) {
                    // Try to match without dashes or with different formatting
                    $searchTerm = str_replace('-', '', $registrationNumber);

                    try {
                        $response = FormResponse::with(['formTemplate.event'])
                            ->whereRaw("REPLACE(registration_number, '-', '') LIKE ?", [$searchTerm . '%'])
                            ->first();
                    } catch (\Exception $e) {
                        Log::error('Error in no_dash_search:', [
                            'search_term' => $searchTerm,
                            'error' => $e->getMessage()
                        ]);
                    }

                    // If still not found, try searching by just the last part of the code
                    if (!$response && strpos($registrationNumber, '-') !== false) {
                        $parts = explode('-', $registrationNumber);
                        $uniquePart = end($parts);

                        if (strlen($uniquePart) >= 3) {
                            try {
                                $response = FormResponse::with(['formTemplate.event'])
                                    ->where('registration_number', 'like', '%' . $uniquePart . '%')
                                    ->first();
                            } catch (\Exception $e) {
                                Log::error('Error in unique_part_search:', [
                                    'unique_part' => $uniquePart,
                                    'error' => $e->getMessage()
                                ]);
                            }
                        }
                    }
                }
            }

            if (!$response) {
                return response()->json([
                    'success' => false,
                    'message' => 'Form response not found'
                ]);
            }

            try {
                // Get form template name and event name for display purposes only (don't save to model)
                $formTemplateName = $response->formTemplate ? $response->formTemplate->name : 'N/A';
                $eventName = $response->formTemplate && $response->formTemplate->event ? $response->formTemplate->event->title : 'N/A';

                // Check if already checked in
                $alreadyCheckedIn = $response->checked_in_at !== null;
                $message = $alreadyCheckedIn ? 'Already checked in' : 'Check-in successful';

                // Update check-in status if not already checked in
                if (!$alreadyCheckedIn) {
                    $response->checked_in_at = now();
                    $response->save(); // Save ONLY the checked_in_at field
                }

                // Create a new response object with the virtual properties for the JSON response
                $responseData = $response->toArray();
                $responseData['form_template_name'] = $formTemplateName;
                $responseData['event_name'] = $eventName;

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'registration_number' => $registrationNumber,
                    'form_template' => $formTemplateName,
                    'event_name' => $eventName,
                    'additional_info' => 'Check-in processed at ' . now()->format('Y-m-d H:i:s'),
                    'data' => [
                        'response' => $responseData,
                        'check_in_time' => $alreadyCheckedIn ? $response->checked_in_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                    ]
                ]);
            } catch (\Exception $e) {
                Log::error('Error processing form response after retrieval:', [
                    'response_id' => $response->id ?? 'unknown',
                    'error' => $e->getMessage(),
                    'trace' => $e->getTraceAsString()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Error updating form response: ' . $e->getMessage()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Uncaught error in processFormResponseQrCode:', [
                'qr_code' => $request->qr_code ?? 'unknown',
                'registration_number' => $request->registration_number ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }

    /**
     * Process a stand booking QR code
     */
    public function processStandBookingQrCode(Request $request)
    {
        try {
            $bookingNumber = $request->booking_number ?? $request->code;

            if (empty($bookingNumber)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Booking number is required'
                ]);
            }

            // Special case: If the input is just "confirmation" or contains confirmation in the path, try to get the latest booking
            if ($bookingNumber === 'confirmation' || $bookingNumber === 'booking/confirmation' || $bookingNumber === 'stands/booking/confirmation') {
                // Get the total number of bookings
                $totalBookings = StandBooking::count();

                // If there's only one booking in the system, use that one
                if ($totalBookings === 1) {
                    $booking = StandBooking::with(['stand', 'event'])->first();

                    if ($booking) {
                        // Check if already verified
                        $alreadyVerified = $booking->verified_at !== null;
                        $message = $alreadyVerified ? 'Already verified' : 'Verification successful';

                        // Update verification status if not already verified
                        if (!$alreadyVerified) {
                            $booking->verified_at = now();
                            $booking->save();
                        }

                        // Get properties for the JSON response (not added to model)
                        $standName = $booking->stand ? $booking->stand->name : 'N/A';
                        $eventName = $booking->event ? $booking->event->title : 'N/A';

                        // Create a new response object with the virtual properties
                        $responseData = $booking->toArray();
                        $responseData['stand_name'] = $standName;
                        $responseData['event_name'] = $eventName;

                        return response()->json([
                            'success' => true,
                            'message' => $message . ' (only booking in system)',
                            'data' => [
                                'booking' => $responseData,
                                'stand' => $booking->stand,
                                'event' => $booking->event,
                                'verification_time' => $alreadyVerified ? $booking->verified_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                            ]
                        ]);
                    }
                } else if ($totalBookings > 0) {
                    // If there are multiple bookings, get the most recent one
                    $booking = StandBooking::with(['stand', 'event'])
                        ->orderBy('created_at', 'desc')
                        ->first();

                    if ($booking) {
                        // Check if already verified
                        $alreadyVerified = $booking->verified_at !== null;
                        $message = $alreadyVerified ? 'Already verified' : 'Verification successful';

                        // Update verification status if not already verified
                        if (!$alreadyVerified) {
                            $booking->verified_at = now();
                            $booking->save();
                        }

                        // Get properties for the JSON response (not added to model)
                        $standName = $booking->stand ? $booking->stand->name : 'N/A';
                        $eventName = $booking->event ? $booking->event->title : 'N/A';

                        // Create a new response object with the virtual properties
                        $responseData = $booking->toArray();
                        $responseData['stand_name'] = $standName;
                        $responseData['event_name'] = $eventName;

                        return response()->json([
                            'success' => true,
                            'message' => $message . ' (most recent booking)',
                            'data' => [
                                'booking' => $responseData,
                                'stand' => $booking->stand,
                                'event' => $booking->event,
                                'verification_time' => $alreadyVerified ? $booking->verified_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                            ]
                        ]);
                    }
                }

                // If no bookings were found
                return response()->json([
                    'success' => false,
                    'message' => 'No stand bookings found in the system'
                ]);
            }

            try {
                $booking = StandBooking::with(['stand', 'event'])->where('booking_number', $bookingNumber)->first();

                if (!$booking) {
                    // Try some alternative search methods
                    if (stripos($bookingNumber, 'STD-') === 0 || stripos($bookingNumber, 'STAND-') === 0) {
                        // Try without dashes
                        $searchTerm = str_replace('-', '', $bookingNumber);

                        $booking = StandBooking::with(['stand', 'event'])
                            ->whereRaw("REPLACE(booking_number, '-', '') LIKE ?", [$searchTerm . '%'])
                            ->first();

                        // If still not found and has dashes, try just the last part (unique identifier)
                        if (!$booking && strpos($bookingNumber, '-') !== false) {
                            $parts = explode('-', $bookingNumber);
                            $uniquePart = end($parts);

                            if (strlen($uniquePart) >= 3) {
                                $booking = StandBooking::with(['stand', 'event'])
                                    ->where('booking_number', 'like', '%' . $uniquePart . '%')
                                    ->first();
                            }
                        }
                    }
                }

                if (!$booking) {
                    return response()->json([
                        'success' => false,
                        'message' => 'Stand booking not found'
                    ]);
                }

                // Get properties for the JSON response (not added to model)
                $standName = $booking->stand ? $booking->stand->name : 'N/A';
                $eventName = $booking->event ? $booking->event->title : 'N/A';

                // Check if already verified
                $alreadyVerified = $booking->verified_at !== null;
                $message = $alreadyVerified ? 'Already verified' : 'Verification successful';

                // Update verification status if not already verified
                if (!$alreadyVerified) {
                    $booking->verified_at = now();
                    $booking->save();
                }

                // Create a new response object with the virtual properties
                $responseData = $booking->toArray();
                $responseData['stand_name'] = $standName;
                $responseData['event_name'] = $eventName;

                return response()->json([
                    'success' => true,
                    'message' => $message,
                    'data' => [
                        'booking' => $responseData,
                        'stand' => $booking->stand,
                        'event' => $booking->event,
                        'verification_time' => $alreadyVerified ? $booking->verified_at->format('Y-m-d H:i:s') : now()->format('Y-m-d H:i:s')
                    ]
                ]);
            } catch (\Exception $e) {
                Log::error('Error processing stand booking verification: ' . $e->getMessage(), [
                    'booking_number' => $bookingNumber,
                    'trace' => $e->getTraceAsString()
                ]);

                return response()->json([
                    'success' => false,
                    'message' => 'Error processing stand booking: ' . $e->getMessage()
                ]);
            }
        } catch (\Exception $e) {
            Log::error('Uncaught error in processStandBookingQrCode:', [
                'booking_number' => $request->booking_number ?? $request->code ?? 'unknown',
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return response()->json([
                'success' => false,
                'message' => 'Server error: ' . $e->getMessage()
            ]);
        }
    }
}
