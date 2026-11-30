<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreSupplierRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['nullable', 'email', 'max:255', 'unique:suppliers,email'],
            'phone'   => ['required', 'string', 'max:20', 'unique:suppliers,phone'],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'اسم المورد مطلوب.',
            'email.email'    => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.unique'   => 'هذا البريد الإلكتروني مسجل لمورد آخر.',
            'phone.required' => 'رقم هاتف المورد مطلوب.',
            'phone.unique'   => 'رقم الهاتف هذا مسجل لمورد آخر.',
        ];
    }
}