<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCustomerRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $customerId = $this->route('customer');

        return [
            'name'    => ['required', 'string', 'max:255'],
            'email'   => ['nullable', 'email', 'max:255', Rule::unique('customers', 'email')->ignore($customerId)],
            'phone'   => ['required', 'string', 'max:20', Rule::unique('customers', 'phone')->ignore($customerId)],
            'address' => ['nullable', 'string', 'max:500'],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required'  => 'اسم العميل مطلوب.',
            'name.string'    => 'اسم العميل يجب أن يكون نصاً.',
            'name.max'       => 'اسم العميل يجب ألا يتجاوز 255 حرفاً.',
            'email.email'    => 'يرجى إدخال بريد إلكتروني صحيح.',
            'email.max'      => 'البريد الإلكتروني يجب ألا يتجاوز 255 حرفاً.',
            'email.unique'   => 'هذا البريد الإلكتروني مسجل لعميل آخر بالفعل.',
            'phone.required' => 'رقم هاتف العميل مطلوب.',
            'phone.string'   => 'رقم الهاتف يجب أن يكون نصاً.',
            'phone.max'      => 'رقم الهاتف يجب ألا يتجاوز 20 رقماً.',
            'phone.unique'   => 'رقم الهاتف هذا مسجل لعميل آخر بالفعل.',
            'address.string' => 'العنوان يجب أن يكون نصاً.',
            'address.max'    => 'العنوان يجب ألا يتجاوز 500 حرف.',
        ];
    }
}