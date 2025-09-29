<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\FormResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'login' => 'required|string',
            'password' => 'required|string',
        ]);

        // Check if login field is email or user_id
        $field = filter_var($credentials['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'user_id';

        // Attempt to log in
        if (Auth::attempt([$field => $credentials['login'], 'password' => $credentials['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();

            // Check if user has admin access (admin or super_admin) and redirect accordingly
            if (in_array(Auth::user()->role, ['admin', 'super_admin'])) {
                return redirect()->route('admin.dashboard');
            }

            // Redirect regular users to their dashboard
            return redirect()->intended(route('dashboard'));
        }

        return back()->withErrors([
            'login' => 'The provided credentials do not match our records.',
        ])->withInput($request->except('password'));
    }

    public function showRegisterForm()
    {
        return view('auth.register');
    }
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|confirmed|min:8',
        ]);

        // Generate a unique user_id based on name (first letter of each word) + random numbers
        $nameParts = explode(' ', $request->name);
        $prefix = '';
        foreach ($nameParts as $part) {
            $prefix .= strtoupper(substr($part, 0, 1));
        }
        $prefix = substr($prefix, 0, 3); // Maximum 3 characters from name

        // Add random numbers to ensure uniqueness
        $randomNumbers = str_pad(rand(1, 99999), 5, '0', STR_PAD_LEFT);
        $user_id = $prefix . $randomNumbers;

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'user_id' => $user_id,
            'password' => Hash::make($request->password),
            'role' => 'user',
        ]);

        // Link existing form responses that match this email
        FormResponse::where('user_id', null)
            ->where(function ($query) use ($user) {
                $query->whereRaw("JSON_EXTRACT(response_data, '$.email') = ?", [$user->email])
                    ->orWhereRaw("JSON_EXTRACT(response_data, '$.email_standard') = ?", [$user->email])
                    ->orWhereRaw("JSON_EXTRACT(response_data, '$.participant_email') = ?", [$user->email])
                    ->orWhereRaw("JSON_EXTRACT(response_data, '$.alamat_email') = ?", [$user->email])
                    ->orWhereRaw("JSON_EXTRACT(response_data, '$.user_email') = ?", [$user->email]);
            })
            ->update(['user_id' => $user->id]);

        Auth::login($user);

        // Flash the user_id to session so we can show it to the user
        return redirect('/')->with('user_id', $user_id);
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendPasswordResetLink(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ]);

        $status = Password::sendResetLink(
            $request->only('email')
        );

        return $status === Password::RESET_LINK_SENT
            ? back()->with(['status' => __($status)])
            : back()->withErrors(['email' => __($status)]);
    }

    public function showResetForm(Request $request)
    {
        return view('auth.reset-password', ['token' => $request->token, 'email' => $request->email]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|string|confirmed|min:8',
        ]);

        $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));

                $user->save();

                event(new PasswordReset($user));
            }
        );

        return $status === Password::PASSWORD_RESET
            ? redirect()->route('login')->with('status', __($status))
            : back()->withErrors(['email' => [__($status)]]);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/');
    }
}
