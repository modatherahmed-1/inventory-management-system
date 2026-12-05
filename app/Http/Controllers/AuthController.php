<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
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

        if (Auth::attempt($credentials, $request->boolean('remember'))) {
            $request->session()->regenerate();  // Create Session ID

            return redirect()->intended(route('dashboard'))->with('success', 'تم تسجيل الدخول بنجاح.');
        }

        return back()->withInput($request->only('email', 'remember'))->withErrors(['email' => 'بيانات الدخول غير صحيحة.',]);
    }

    public function showRegister(): View
    {
        return view('auth.register');
    }

    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate(
            [
                'name'     => ['required', 'string', 'max:255'],
                'email'    => ['required', 'email', 'max:255', 'unique:users,email'],
                'password' => ['required', 'string', 'min:8', 'confirmed'],
            ],
            [
                'name.required'      => 'الاسم مطلوب.',
                'name.max'           => 'الاسم يجب ألا يتجاوز 255 حرفاً.',
                'email.required'     => 'البريد الإلكتروني مطلوب.',
                'email.email'        => 'يرجى إدخال بريد إلكتروني صحيح.',
                'email.unique'       => 'هذا البريد الإلكتروني مسجل بالفعل.',
                'password.required'  => 'كلمة المرور مطلوبة.',
                'password.min'       => 'كلمة المرور يجب ألا تقل عن 8 أحرف.',
                'password.confirmed' => 'تأكيد كلمة المرور غير مطابق.',
            ]
        );

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role'     => 'employee',
        ]);

        Auth::login($user);
        $request->session()->regenerate();   // Update Session ID

        return redirect()->route('dashboard.index')
            ->with('success', 'تم إنشاء الحساب وتسجيل الدخول بنجاح.');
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