<?php

namespace App\Http\Controllers;

use App\Services\MidtransService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class StandController extends Controller
{
    /**
     * Display all available stands for an event
     */
    public function index(string $slug)
    {
        $event = \App\Models\Event::where('slug', $slug)->where('is_active', true)->firstOrFail();

        // Check if event has ended
        $eventEnded = now() > $event->end_date;

        $stands = \App\Models\Stand::where('event_id', $event->id)
            ->where('is_active', true)
            ->whereRaw('quantity > booked OR quantity = 0')
            ->get();

        return view('pages.events.stands.index', compact('event', 'stands', 'eventEnded'));
    }

    /**
     * Display details of a specific stand
     */
    public function show(string $id)
    {
        $stand = \App\Models\Stand::findOrFail($id);
        $event = \App\Models\Event::findOrFail($stand->event_id);

        // Check if event has ended
        $eventEnded = now() > $event->end_date;

        return view('pages.events.stands.show', compact('event', 'stand', 'eventEnded'));
    }

    /**
     * Show stand booking form
     */
    public function showBookingForm(string $slug, string $standId)
    {
        $event = \App\Models\Event::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $stand = \App\Models\Stand::where('id', $standId)
            ->where('event_id', $event->id)
            ->where('is_active', true)
            ->firstOrFail();

        // Check if event has ended
        if (now() > $event->end_date) {
            return redirect()->route('events.stands.index', $slug)
                ->with('error', 'Event sudah berakhir, pemesanan stand tidak tersedia.');
        }

        if (!$stand->isAvailable()) {
            return redirect()->route('events.stands.index', $slug)
                ->with('error', 'This stand is no longer available.');
        }

        return view('pages.events.stands.booking_form', compact('event', 'stand'));
    }

    /**
     * Show booking form for a stand by ID
     */
    public function bookingForm(string $id)
    {
        $stand = \App\Models\Stand::findOrFail($id);
        $event = \App\Models\Event::findOrFail($stand->event_id);

        // Check if event has ended
        if (now() > $event->end_date) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event sudah berakhir, pemesanan stand tidak tersedia.');
        }

        if (!$stand->isAvailable()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'This stand is no longer available.');
        }

        return view('pages.events.stands.booking_form', compact('event', 'stand'));
    }

    /**
     * Process stand booking
     */
    public function book(Request $request, string $id)
    {
        // First check if the stand ID was provided in the form
        if (!$id && $request->has('stand_id')) {
            $id = $request->stand_id;
        }

        $stand = \App\Models\Stand::findOrFail($id);
        $event = \App\Models\Event::findOrFail($stand->event_id);

        // Check if event has ended
        if (now() > $event->end_date) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'Event sudah berakhir, pemesanan stand tidak tersedia.');
        }

        if (!$stand->isAvailable()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'This stand is no longer available.');
        }

        $request->validate([
            'business_name' => 'required|string|max:255',
            'contact_name' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'phone' => 'required|string|max:20',
            'description' => 'nullable|string'
        ]);

        // Create stand booking
        $standBooking = \App\Models\StandBooking::create([
            'stand_id' => $stand->id,
            'event_id' => $event->id,  // Add the event_id
            'user_id' => Auth::id(),
            'booking_number' => \App\Models\StandBooking::generateBookingNumber(),
            'business_name' => $request->business_name,
            'contact_name' => $request->contact_name,
            'email' => $request->email,
            'phone' => $request->phone,
            'description' => $request->description,
            'amount_paid' => $stand->price,
            'status' => $stand->price > 0 ? 'pending' : 'confirmed',
            'payment_status' => $stand->price > 0 ? 'pending' : 'not_required',
        ]);

        // Update the stand's booked count
        $stand->increment('booked');

        // Kirim email notifikasi
        $notificationService = new \App\Services\NotificationService();

        if ($stand->price > 0) {
            // Kirim email konfirmasi pembayaran untuk stand berbayar
            $notificationService->sendStandPaymentConfirmation($standBooking);

            // Kirim WhatsApp konfirmasi pembayaran
            try {
                $notificationService->sendStandWhatsAppConfirmation($standBooking);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Failed to send WhatsApp stand confirmation', [
                    'booking_number' => $standBooking->booking_number,
                    'error' => $e->getMessage()
                ]);
            }
        } else {
            // Kirim email sukses untuk stand gratis
            $notificationService->sendStandPaymentSuccess($standBooking);

            // Kirim WhatsApp sukses untuk stand gratis
            try {
                $notificationService->sendStandWhatsAppConfirmation($standBooking);
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::warning('Failed to send WhatsApp stand success notification', [
                    'booking_number' => $standBooking->booking_number,
                    'error' => $e->getMessage()
                ]);
            }
        }

        // Redirect to the booking confirmation page
        return redirect()->route('stands.booking-confirmation', $standBooking->booking_number)
            ->with('success', 'Your stand booking has been submitted successfully.');
    }

    /**
     * Show booking details
     */
    public function showBooking(Request $request, string $bookingNumber)
    {
        $booking = \App\Models\StandBooking::with(['stand', 'event'])
            ->where('booking_number', $bookingNumber)
            ->firstOrFail();

        // Check for update request parameter (backup method if AJAX fails)
        if ($request->query('update') === 'success' || ($request->query('payment') === 'success' && $request->query('manual_update') === 'needed')) {
            // Update status if it's not already successful
            if (!$booking->isPaymentConfirmed()) {
                $booking->status = 'confirmed';
                $booking->payment_status = 'paid';
                $booking->save();

                // Send invoice email
                $notificationService = new \App\Services\NotificationService();
                try {
                    $notificationService->sendStandPaymentSuccess($booking);
                } catch (\Exception $e) {
                    \Illuminate\Support\Facades\Log::error('Failed to send stand booking invoice email', [
                        'booking_number' => $booking->booking_number,
                        'error' => $e->getMessage()
                    ]);
                }

                // Refresh the model to get updated data
                $booking = \App\Models\StandBooking::find($booking->id);
            }
        }

        return view('pages.events.stands.booking_details', compact('booking'));
    }

    /**
     * Process payment for stand booking
     */
    public function processPayment(Request $request, string $bookingNumber)
    {
        $booking = \App\Models\StandBooking::with(['stand', 'event'])->where('booking_number', $bookingNumber)
            ->firstOrFail();

        $stand = $booking->stand;
        $event = $booking->event;

        // Check if the stand is free
        if ($stand->price <= 0) {
            // For free stands, mark as confirmed
            $booking->update([
                'status' => 'confirmed',
                'payment_status' => 'not_required'
            ]);

            return redirect()->route('stand-booking.show', $booking->booking_number)
                ->with('success', 'Your stand booking has been confirmed.');
        }

        // For paid stands, use Midtrans
        try {
            // Set the amount to be paid
            $booking->update([
                'amount_paid' => $stand->price,
                'status' => 'pending',
                'payment_status' => 'pending'
            ]);

            $midtransService = new MidtransService();
            $paymentInfo = $midtransService->createStandPayment($booking);

            // Pass snap token to payment view
            return view('pages.events.stands.stand_payment', [
                'booking' => $booking,
                'stand' => $stand,
                'event' => $event,
                'snapToken' => $paymentInfo['token'],
                'clientKey' => $paymentInfo['client_key']
            ]);
        } catch (\Exception $e) {
            return redirect()->route('stands.booking-confirmation', $booking->booking_number)
                ->with('error', 'Payment gateway error: ' . $e->getMessage());
        }
    }

    /**
     * Display booking confirmation page
     */
    public function bookingConfirmation(string $booking)
    {
        $booking = \App\Models\StandBooking::with('stand.event')
            ->where('booking_number', $booking)
            ->firstOrFail();

        return view('pages.events.stands.booking_confirmation', compact('booking'));
    }

    /**
     * Display all available stands for an event by ID
     */
    public function eventStands(string $id)
    {
        $event = \App\Models\Event::findOrFail($id);
        $stands = \App\Models\Stand::where('event_id', $event->id)
            ->where('is_active', true)
            ->get()
            ->filter(function ($stand) {
                return $stand->isAvailable();
            });

        return view('pages.events.stands.index', compact('event', 'stands'));
    }

    /**
     * Show stand booking form for an event
     */
    public function eventStandsBookingForm(string $id)
    {
        $event = \App\Models\Event::findOrFail($id);
        $stands = \App\Models\Stand::where('event_id', $event->id)
            ->where('is_active', true)
            ->get()
            ->filter(function ($stand) {
                return $stand->isAvailable();
            });

        if ($stands->isEmpty()) {
            return redirect()->route('events.show', $event->slug)
                ->with('error', 'No stands available for this event.');
        }

        return view('pages.events.stands.booking_form', compact('event', 'stands'));
    }

    /**
     * Display a form that redirects to payment (for handling GET requests from email links)
     */
    public function paymentForm(string $bookingNumber)
    {
        $booking = \App\Models\StandBooking::with(['stand', 'event'])->where('booking_number', $bookingNumber)
            ->firstOrFail();

        // If the payment is already done, just show the booking details
        if ($booking->isPaymentConfirmed()) {
            return redirect()->route('stand-booking.show', $booking->booking_number)
                ->with('success', 'Pembayaran Anda telah berhasil dikonfirmasi.');
        }

        return view('pages.events.stands.payment_redirect', [
            'booking' => $booking,
            'stand' => $booking->stand,
            'event' => $booking->event
        ]);
    }
}
