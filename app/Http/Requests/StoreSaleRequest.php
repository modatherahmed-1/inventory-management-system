<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreSaleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'customer_id' => ['nullable','uuid',Rule::exists('customers', 'id')->whereNull('deleted_at'),],

            'products' => ['required','array','min:1',],

            'products.*.product_id' => ['required','uuid','distinct',Rule::exists('products', 'id')->whereNull('deleted_at'),],

            'products.*.quantity' => ['required','integer','min:1',],
        ];
    }

    public function messages(): array
    {
        return [
            'customer_id.uuid' => 'العميل المحدد غير صالح.',
            'customer_id.exists' => 'العميل المحدد غير موجود أو مؤرشف.',

            'products.required' => 'يجب إضافة منتج واحد على الأقل.',
            'products.array' => 'بيانات المنتجات غير صالحة.',
            'products.min' => 'يجب إضافة منتج واحد على الأقل.',

            'products.*.product_id.required' => 'يجب تحديد المنتج.',
            'products.*.product_id.uuid' => 'معرّف المنتج غير صالح.',
            'products.*.product_id.distinct' => 'لا يمكن إضافة نفس المنتج أكثر من مرة في الفاتورة.',
            'products.*.product_id.exists' => 'المنتج المحدد غير موجود أو مؤرشف.',

            'products.*.quantity.required' => 'يجب تحديد الكمية.',
            'products.*.quantity.integer' => 'الكمية يجب أن تكون عددًا صحيحًا.',
            'products.*.quantity.min' => 'الكمية يجب أن تكون واحدًا على الأقل.',

            'products.*.unit_price.required' => 'يجب تحديد سعر الوحدة.',
            'products.*.unit_price.numeric' => 'سعر الوحدة يجب أن يكون رقمًا.',
        ];
    }
}