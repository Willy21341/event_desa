<?php

namespace App\Http\Controllers;

use App\Models\Registration;
use App\Models\FormResponse;
use App\Models\StandBooking;
use App\Models\YoutubeVideo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class UserDashboardController extends Controller
{
    public function __construct()
    {
        // Middleware akan diterapkan di route
    }

    /**
     * Link existing transactions to newly registered user
     */
    private function linkExistingTransactions($user)
    {
        // Link existing form responses that match user's email
        FormResponse::where('user_id', null)
            ->where(function ($query) use ($user) {
                $query->whereRaw("JSON_EXTRACT(response_data, '$.email') = ?", [$user->email])
                    ->orWhereRaw("JSON_EXTRACT(response_data, '$.email_standard') = ?", [$user->email])
                    ->orWhereRaw("JSON_EXTRACT(response_data, '$.participant_email') = ?", [$user->email])
                    ->orWhereRaw("JSON_EXTRACT(response_data, '$.alamat_email') = ?", [$user->email])
                    ->orWhereRaw("JSON_EXTRACT(response_data, '$.user_email') = ?", [$user->email]);
            })
            ->update(['user_id' => $user->id]);

        // Note: Registration and StandBooking already use email field directly
        // so they don't need this additional linking
    }

    public function index()
    {
        $user = Auth::user();

        // Link existing transactions that match user's email
        $this->linkExistingTransactions($user);

        // Get user's ticket registrations
        $ticketRegistrations = Registration::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->with(['event', 'ticket'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's form responses
        $formResponses = FormResponse::byEmail($user->email)
            ->with(['event', 'formTemplate'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's stand bookings
        $standBookings = StandBooking::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->with(['event', 'stand'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get user's video submissions
        $videoSubmissions = YoutubeVideo::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere('participant_email', $user->email);
        })
            ->with(['event'])
            ->orderBy('created_at', 'desc')
            ->get();

        // Get summary statistics
        $stats = $this->getUserStats($user);

        // Get pending transactions (belum selesai)
        $pendingTransactions = $this->getPendingTransactions($user);

        return view('dashboards.user.index', compact(
            'ticketRegistrations',
            'formResponses',
            'standBookings',
            'videoSubmissions',
            'stats',
            'pendingTransactions'
        ));
    }

    private function getUserStats($user)
    {
        $totalTickets = Registration::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->count();

        $totalForms = FormResponse::byEmail($user->email)->count();

        $totalStands = StandBooking::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->count();

        $totalVideos = YoutubeVideo::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere('participant_email', $user->email);
        })->count();

        $approvedVideos = YoutubeVideo::where(function ($query) use ($user) {
            $query->where('user_id', $user->id)
                ->orWhere('participant_email', $user->email);
        })->where('status', 'approved')->count();

        $totalSpent = Registration::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->whereIn('payment_status', ['paid', 'success'])
            ->sum('amount_paid') +
            FormResponse::byEmail($user->email)
            ->whereIn('payment_status', ['paid', 'success'])
            ->sum('amount_paid') +
            StandBooking::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->whereIn('payment_status', ['paid', 'success'])
            ->sum('amount_paid');

        $pendingPayments = Registration::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->where('payment_status', 'pending')
            ->count() +
            FormResponse::byEmail($user->email)
            ->where('payment_status', 'pending')
            ->count() +
            StandBooking::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->where('payment_status', 'pending')
            ->count();

        return [
            'total_tickets' => $totalTickets,
            'total_forms' => $totalForms,
            'total_stands' => $totalStands,
            'total_videos' => $totalVideos,
            'approved_videos' => $approvedVideos,
            'total_spent' => $totalSpent,
            'pending_payments' => $pendingPayments
        ];
    }

    private function getPendingTransactions($user)
    {
        $pending = collect();

        // Pending ticket registrations
        $pendingTickets = Registration::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->where('payment_status', 'pending')
            ->with(['event', 'ticket'])
            ->get();

        // Pending form responses
        $pendingForms = FormResponse::byEmail($user->email)
            ->where('payment_status', 'pending')
            ->with(['event', 'formTemplate'])
            ->get();

        // Pending stand bookings
        $pendingStands = StandBooking::where('user_id', $user->id)
            ->orWhere('email', $user->email)
            ->where('payment_status', 'pending')
            ->with(['event', 'stand'])
            ->get();

        // Merge all pending transactions
        $pending = $pending->merge($pendingTickets)
            ->merge($pendingForms)
            ->merge($pendingStands)
            ->sortByDesc('created_at');

        return $pending;
    }

    public function transactions(Request $request)
    {
        $user = Auth::user();
        $type = $request->get('type', 'all');
        $status = $request->get('status', 'all');

        $transactions = [];

        if ($type === 'all' || $type === 'ticket') {
            $tickets = Registration::where('user_id', $user->id)
                ->orWhere('email', $user->email)
                ->with(['event', 'ticket'])
                ->when($status !== 'all', function ($query) use ($status) {
                    return $query->where('payment_status', $status);
                })
                ->get();

            foreach ($tickets as $ticket) {
                $transactions[] = [
                    'type' => 'ticket',
                    'type_label' => 'Ticket',
                    'id' => $ticket->id,
                    'reference_number' => $ticket->registration_number,
                    'event_title' => $ticket->event->title,
                    'amount' => $ticket->amount_paid,
                    'status' => $ticket->payment_status,
                    'created_at' => $ticket->created_at,
                    'payment_url' => $ticket->payment_status === 'pending' ? route('registration.process-payment.form', $ticket->registration_number) : null,
                    'details_url' => route('registration.show', $ticket->registration_number)
                ];
            }
        }

        if ($type === 'all' || $type === 'form') {
            $forms = FormResponse::byEmail($user->email)
                ->with(['event', 'formTemplate'])
                ->when($status !== 'all', function ($query) use ($status) {
                    return $query->where('payment_status', $status);
                })
                ->get();

            foreach ($forms as $form) {
                $transactions[] = [
                    'type' => 'form',
                    'type_label' => 'Form Registration',
                    'id' => $form->id,
                    'reference_number' => $form->registration_number,
                    'event_title' => $form->event->title,
                    'amount' => $form->amount_paid,
                    'status' => $form->payment_status,
                    'created_at' => $form->created_at,
                    'payment_url' => $form->payment_status === 'pending' ? route('form-response.process-payment.form', $form->registration_number) : null,
                    'details_url' => route('form-response.show', $form->registration_number)
                ];
            }
        }

        if ($type === 'all' || $type === 'stand') {
            $stands = StandBooking::where('user_id', $user->id)
                ->orWhere('email', $user->email)
                ->with(['event', 'stand'])
                ->when($status !== 'all', function ($query) use ($status) {
                    return $query->where('payment_status', $status);
                })
                ->get();

            foreach ($stands as $stand) {
                $transactions[] = [
                    'type' => 'stand',
                    'type_label' => 'Stand Booking',
                    'id' => $stand->id,
                    'reference_number' => $stand->booking_number,
                    'event_title' => $stand->event->title,
                    'amount' => $stand->amount_paid,
                    'status' => $stand->payment_status,
                    'created_at' => $stand->created_at,
                    'payment_url' => $stand->payment_status === 'pending' ? route('stand-booking.show', $stand->booking_number) : null,
                    'details_url' => route('stand-booking.show', $stand->booking_number)
                ];
            }
        }

        // Sort by created_at desc
        usort($transactions, function ($a, $b) {
            return $b['created_at'] <=> $a['created_at'];
        });

        return view('dashboards.user.transactions', compact('transactions', 'type', 'status'));
    }

    /**
     * Get user's video submissions
     */
    public function getVideoSubmissions(Request $request)
    {
        $user = Auth::user();

        // Get video submissions by user ID or email
        $videoSubmissions = YoutubeVideo::with(['event', 'formResponse'])
            ->where(function ($query) use ($user) {
                $query->where('user_id', $user->id)
                    ->orWhere('participant_email', $user->email);
            })
            ->orderBy('created_at', 'desc')
            ->get();

        $submissions = $videoSubmissions->map(function ($video) {
            return [
                'id' => $video->id,
                'title' => $video->title,
                'event_title' => $video->event->title ?? 'Unknown Event',
                'event_slug' => $video->event->slug ?? '',
                'status' => $video->status,
                'status_label' => ucfirst($video->status),
                'youtube_url' => $video->youtube_url,
                'thumbnail_url' => $video->thumbnail_url,
                'view_count' => number_format($video->view_count ?? 0),
                'like_count' => number_format($video->like_count ?? 0),
                'created_at' => $video->created_at->format('d M Y H:i'),
                'admin_notes' => $video->admin_notes,
                'video_url' => $video->event ? route('video-contest.detail', [$video->event->slug, $video->id]) : '#',
                'contest_url' => $video->event ? route('video-contest.index', $video->event->slug) : '#',
            ];
        });

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'submissions' => $submissions
            ]);
        }

        return view('dashboards.user.video-submissions', compact('submissions'));
    }

    /**
     * Show video submissions page
     */
    public function videoSubmissions()
    {
        return $this->getVideoSubmissions(request());
    }
}
