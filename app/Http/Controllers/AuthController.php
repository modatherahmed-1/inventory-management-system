<?php

namespace App\Http\Controllers;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate(
            [
                'email'    => ['required', 'email'],
                'password' => ['required', 'string'],
            ],
            [
                'email.required'    => 'البريد الإلكتروني مطلوب.',
                'email.email'       => 'يرجى إدخال بريد إلكتروني صحيح.',
                'password.required' => 'كلمة المرور مطلوبة.',
            ]
        );

        if (Auth::attempt([
       ...$credentials,
       'is_active' => true,
        ], $request->boolean('remember'))) {
            $request->session()->regenerate();  // Create Session ID

            return redirect()->intended(route('dashboard'))->with('success', 'تم تسجيل الدخول بنجاح.');
        }

        return back()->withInput($request->only('email', 'remember'))->withErrors(['email' => 'بيانات الدخول غير صحيحة.',]);
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();  // Cancel Session
        $request->session()->regenerateToken();  // Create New CSRF Token

        return redirect('/')
            ->with('success', 'تم تسجيل الخروج بنجاح.');
    }
}