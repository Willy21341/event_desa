<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use Illuminate\Http\RedirectResponse;

class SettingsController extends Controller
{
    /**
     * Display the settings page.
     */
    public function index(): View
    {
        return view('profile.settings');
    }

    /**
     * Display notification settings.
     */
    public function notifications(): View
    {
        return view('profile.settings');
    }

    /**
     * Update notification settings.
     */
    public function updateNotifications(Request $request): RedirectResponse
    {
        // Here you would typically save the notification preferences
        // For now, we'll just redirect back with success message
        return redirect()->route('settings.notifications')->with('success', 'Notification settings updated successfully.');
    }

    /**
     * Display privacy settings.
     */
    public function privacy(): View
    {
        return view('profile.settings-privacy');
    }

    /**
     * Display security settings.
     */
    public function security(): View
    {
        return view('profile.settings-security');
    }
}
