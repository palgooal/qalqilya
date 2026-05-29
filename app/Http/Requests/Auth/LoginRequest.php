<?php

/*
|--------------------------------------------------------------------------
| LoginRequest — التحقق من بيانات تسجيل الدخول
|--------------------------------------------------------------------------
| Rate Limiting: 5 محاولات خاطئة → تعطيل لمدة دقيقة
*/

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class LoginRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'email'    => ['required', 'string', 'email'],
            'password' => ['required', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'email.required'    => 'البريد الإلكتروني مطلوب.',
            'email.email'       => 'صيغة البريد غير صحيحة.',
            'password.required' => 'كلمة المرور مطلوبة.',
        ];
    }

    /**
     * تطبيق Rate Limiting: 5 محاولات / دقيقة لكل IP + email
     */
    public function ensureIsNotRateLimited(): void
    {
        $key = Str::lower($this->input('email')) . '|' . $this->ip();

        if (!RateLimiter::tooManyAttempts($key, 5)) {
            return;
        }

        $seconds = RateLimiter::availableIn($key);

        throw ValidationException::withMessages([
            'email' => "محاولات كثيرة. انتظر {$seconds} ثانية قبل المحاولة مرة أخرى.",
        ]);
    }

    public function authenticate(): void
    {
        $this->ensureIsNotRateLimited();
    }
}
