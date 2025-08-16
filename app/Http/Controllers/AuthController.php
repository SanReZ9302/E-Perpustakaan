<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Display the login view.
     *
     * @return \Illuminate\View\View
     */
    public function create()
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function store(Request $request)
    {
        // 1. Validate the incoming request data
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'pass' => ['required'],
        ]);

        // 2. Attempt to authenticate the user
        // We use 'password' as the key because Laravel's Auth::attempt expects it,
        // but we pass the value from the 'pass' input field.
        // The User model will be configured to know 'pass' is the password column.
        if (Auth::attempt(['email' => $credentials['email'], 'password' => $credentials['pass']])) {
            // 3. If successful, regenerate the session
            $request->session()->regenerate();

            // 4. Redirect to the intended dashboard
            return redirect()->intended('dashboard');
        }

        // 5. If authentication fails, throw a validation exception
        throw ValidationException::withMessages([
            'email' => __('auth.failed'),
        ]);
    }

    /**
     * Destroy an authenticated session (logout).
     *
     * @param  \Illuminate\Http\Request  $request
     * @return \Illuminate\Http\RedirectResponse
     */
    public function destroy(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}