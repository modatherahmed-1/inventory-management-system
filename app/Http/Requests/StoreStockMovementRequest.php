<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreStockMovementRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'product_id'     => ['required', 'uuid', 'exists:products,id'],
            'type'           => ['required', 'string', 'in:in,out'],
            'quantity'       => ['required', 'integer', 'min:1'],
            'reference_type' => ['nullable', 'string', 'max:255'],
            'reference_id'   => ['nullable', 'uuid'],
            'notes'          => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'product_id.required' => 'يرجى اختيار المنتج.',
            'product_id.uuid'     => 'معرف المنتج غير صالح.',
            'product_id.exists'   => 'المنتج المختار غير موجود في النظام.',
            'type.required'       => 'يرجى تحديد نوع الحركة (دخول أو خروج).',
            'type.in'             => 'نوع الحركة يجب أن يكون دخول (in) أو خروج (out) فقط.',
            'quantity.required'   => 'الكمية مطلوبة.',
            'quantity.integer'    => 'الكمية يجب أن تكون رقماً صحيحاً.',
            'quantity.min'        => 'الكمية يجب أن تكون 1 على الأقل.',
        ];
    }
}