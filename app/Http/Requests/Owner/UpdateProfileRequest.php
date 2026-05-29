<?php

namespace App\Http\Requests\Owner;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Facades\Auth;

class UpdateProfileRequest extends FormRequest
{
    public function authorize(): bool
    {
        return Auth::check();
    }

    public function rules(): array
    {
        return [
            'name_ar'          => ['required', 'string', 'max:150'],
            'name_en'          => ['nullable', 'string', 'max:150'],
            'category_id'      => ['required', 'exists:categories,id'],
            'sub_category_id'  => ['nullable', 'exists:sub_categories,id'],
            'description'      => ['nullable', 'string', 'max:2000'],
            'phone'            => ['nullable', 'string', 'max:20'],
            'whatsapp'         => ['nullable', 'string', 'max:20'],
            'email'            => ['nullable', 'email', 'max:150'],
            'website'          => ['nullable', 'url', 'max:255'],
            'address'          => ['nullable', 'string', 'max:255'],
            'area'             => ['nullable', 'string', 'max:100'],
            'latitude'         => ['nullable', 'numeric', 'between:-90,90'],
            'longitude'        => ['nullable', 'numeric', 'between:-180,180'],
            'facebook_url'     => ['nullable', 'url', 'max:255'],
            'instagram_url'    => ['nullable', 'url', 'max:255'],
            'meta_title'       => ['nullable', 'string', 'max:70'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'cover_image'      => ['nullable', 'image', 'max:2048', 'mimes:jpg,jpeg,png,webp'],
            'logo'             => ['nullable', 'image', 'max:1024', 'mimes:jpg,jpeg,png,webp'],
        ];
    }

    public function messages(): array
    {
        return [
            'name_ar.required'    => 'اسم المتجر بالعربية مطلوب.',
            'category_id.required'=> 'يجب اختيار التصنيف.',
            'cover_image.max'     => 'صورة الغلاف لا تتجاوز 2MB.',
            'cover_image.mimes'   => 'صيغة الصورة يجب أن تكون jpg, png, أو webp.',
            'website.url'         => 'رابط الموقع غير صحيح.',
        ];
    }
}
