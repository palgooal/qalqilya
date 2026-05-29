<?php

/*
|--------------------------------------------------------------------------
| RegisterRequest — التحقق من بيانات التسجيل
|--------------------------------------------------------------------------
*/

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules\Password;

class RegisterRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'         => ['required', 'string', 'min:3', 'max:100'],
            'email'        => ['required', 'string', 'email', 'max:150', 'unique:users,email'],
            'phone'        => ['nullable', 'string', 'regex:/^[0-9+\-\s]{7,20}$/'],
            'password'     => ['required', 'confirmed', Password::min(8)->letters()],
            'account_type' => ['required', 'in:user,owner'],
            'terms'        => ['accepted'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'         => 'الاسم الكامل مطلوب.',
            'name.min'              => 'الاسم يجب أن يكون 3 أحرف على الأقل.',
            'email.required'        => 'البريد الإلكتروني مطلوب.',
            'email.email'           => 'صيغة البريد غير صحيحة.',
            'email.unique'          => 'هذا البريد مسجّل بالفعل. جرّب تسجيل الدخول.',
            'phone.regex'           => 'رقم الهاتف غير صحيح.',
            'password.required'     => 'كلمة المرور مطلوبة.',
            'password.min'          => 'كلمة المرور يجب أن تكون 8 أحرف على الأقل.',
            'password.confirmed'    => 'كلمتا المرور غير متطابقتان.',
            'password.letters'      => 'كلمة المرور يجب أن تحتوي على أحرف.',
            'account_type.required' => 'اختر نوع الحساب.',
            'account_type.in'       => 'نوع الحساب غير صالح.',
            'terms.accepted'        => 'يجب الموافقة على شروط الاستخدام.',
        ];
    }
}
