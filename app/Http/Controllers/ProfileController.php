<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class ProfileController extends Controller
{
    /**
     * Display the user's profile.
     */
    public function show(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Redirect admin/super_admin to their respective profile pages
        if ($user->role === 'admin' || $user->role === 'super_admin') {
            return redirect()->route('admin.profile.show');
        }

        return view('profile.show', compact('user'));
    }

    /**
     * Show the form for editing the user's profile.
     */
    public function edit(): View|RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Redirect admin/super_admin to their respective profile pages
        if ($user->role === 'admin' || $user->role === 'super_admin') {
            return redirect()->route('admin.profile.edit');
        }

        return view('profile.edit', compact('user'));
    }

    /**
     * Update the user's profile information.
     */
    public function update(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Redirect admin/super_admin to their respective profile pages
        if ($user->role === 'admin' || $user->role === 'super_admin') {
            return redirect()->route('admin.profile.update');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => [
                'required',
                'email',
                'max:255',
                Rule::unique('users')->ignore($user->id),
            ],
        ]);

        // Update user data
        $user->name = $request->name;
        $user->email = $request->email;
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Profile berhasil diperbarui.');
    }

    /**
     * Update the user's password.
     */
    public function updatePassword(Request $request): RedirectResponse
    {
        /** @var User $user */
        $user = Auth::user();

        // Redirect admin/super_admin to their respective profile pages
        if ($user->role === 'admin' || $user->role === 'super_admin') {
            return redirect()->route('admin.profile.password.update');
        }

        $request->validate([
            'current_password' => 'required',
            'new_password' => 'required|min:8|confirmed',
        ]);

        // Check if current password is correct
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }

        // Update password
        $user->password = Hash::make($request->new_password);
        $user->save();

        return redirect()->route('profile.show')->with('success', 'Password berhasil diperbarui.');
    }
}
