<?php

/*
|--------------------------------------------------------------------------
| AuthController — تسجيل الدخول والتسجيل وتسجيل الخروج
|--------------------------------------------------------------------------
| showLogin   → GET  /login
| login       → POST /login     (Rate Limit: 5 محاولات/دقيقة)
| showRegister→ GET  /register
| register    → POST /register
| logout      → POST /logout
*/

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Http\Requests\Auth\RegisterRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AuthController extends Controller
{
    // ─────────────────────────────────────────────
    // تسجيل الدخول
    // ─────────────────────────────────────────────

    public function showLogin(): View|RedirectResponse
    {
        // إذا كان المستخدم مسجلاً بالفعل → تحويل للوحة المناسبة
        if (Auth::check()) {
            return $this->redirectAfterAuth(Auth::user());
        }

        return view('auth.login');
    }

    public function login(LoginRequest $request): RedirectResponse
    {
        $credentials = $request->only('email', 'password');
        $remember    = $request->boolean('remember');

        if (!Auth::attempt($credentials, $remember)) {
            return back()
                ->withInput($request->only('email'))
                ->withErrors(['email' => 'البريد الإلكتروني أو كلمة المرور غير صحيحة.']);
        }

        // التحقق من حالة الحساب
        $user = Auth::user();
        if ($user->status !== 'active') {
            Auth::logout();
            return back()->withErrors(['email' => 'حسابك معلق. تواصل مع الدعم.']);
        }

        $request->session()->regenerate();

        return $this->redirectAfterAuth($user);
    }

    // ─────────────────────────────────────────────
    // إنشاء حساب جديد
    // ─────────────────────────────────────────────

    public function showRegister(): View|RedirectResponse
    {
        if (Auth::check()) {
            return $this->redirectAfterAuth(Auth::user());
        }

        return view('auth.register');
    }

    public function register(RegisterRequest $request): RedirectResponse
    {
        $user = User::create([
            'name'     => $request->name,
            'email'    => $request->email,
            'phone'    => $request->phone,
            'password' => Hash::make($request->password),
            'status'   => 'active',
        ]);

        // إسناد الدور حسب نوع الحساب المختار
        $role = $request->account_type === 'owner' ? 'business_owner' : 'user';
        $user->assignRole($role);

        Auth::login($user);
        $request->session()->regenerate();

        // صاحب المتجر → نموذج تسجيل المتجر فوراً
        if ($role === 'business_owner') {
            return redirect()->route('businesses.create')
                ->with('success', 'مرحباً ' . $user->name . '! ابدأ بتسجيل منشأتك الآن.');
        }

        return redirect()->route('home')
            ->with('success', 'مرحباً ' . $user->name . '! تم إنشاء حسابك بنجاح.');
    }

    // ─────────────────────────────────────────────
    // تسجيل الخروج
    // ─────────────────────────────────────────────

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')
            ->with('success', 'تم تسجيل الخروج بنجاح.');
    }

    // ─────────────────────────────────────────────
    // Helper: تحديد مسار التحويل بعد الدخول
    // ─────────────────────────────────────────────

    private function redirectAfterAuth(User $user): RedirectResponse
    {
        // Admin → لوحة الإدارة
        if ($user->isAdmin()) {
            return redirect()->intended(route('admin.dashboard'));
        }

        // صاحب المتجر أو موظف → لوحة المتجر
        if ($user->isOwner()) {
            return redirect()->intended(route('owner.dashboard'));
        }

        // مستخدم عادي → الصفحة الرئيسية
        return redirect()->intended(route('home'));
    }
}
