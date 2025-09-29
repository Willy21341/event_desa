<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Services\MidtransService;
use Illuminate\Support\Facades\Log;

class PaymentNotificationController extends Controller
{
    /**
     * Handle payment notification from Midtrans
     */    public function handleNotification(Request $request)
    {
        try {
            Log::info('Payment notification received', ['data' => $request->all()]);

            $midtransService = new MidtransService();
            $result = $midtransService->handleNotification();

            return response()->json($result);
        } catch (\Exception $e) {
            Log::error('Payment notification error: ' . $e->getMessage());
            return response()->json([
                'status' => 'error',
                'message' => $e->getMessage()
            ], 500);
        }
    }
}
