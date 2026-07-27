<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Validator;

class LoginController extends Controller
{
    public function showLoginForm()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'login' => ['required', 'string'], // can be username or email
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return redirect()->back()->withErrors($validator)->withInput();
        }

        // Check if input is email or username
        $fieldType = filter_var($request->login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $fieldType => $request->login,
            'password' => $request->password,
        ];

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();

            $user = Auth::user();
            $roles = $user->roles->pluck('role')->toArray();

            // Auto-assign active_role on login
            if (count($roles) === 1) {
                // Only one role — set it immediately
                session(['active_role' => $roles[0]]);
            } elseif (in_array('admin', $roles)) {
                session(['active_role' => 'admin']);
            } elseif (in_array('buyer', $roles)) {
                // Default to buyer if user has buyer role among multiple roles
                session(['active_role' => 'buyer']);
            } else {
                // Default to first available role
                session(['active_role' => $roles[0]]);
            }

            return redirect()->intended(route('home'));
        }

        return redirect()->back()->withErrors([
            'login' => 'Kredensial yang Anda masukkan salah.',
        ])->withInput();
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
