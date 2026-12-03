<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StorePurchaseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
           'supplier_id' => ['required','uuid',Rule::exists('suppliers', 'id')->whereNull('deleted_at')],
            'products.*.product_id' => ['required','uuid', Rule::exists('products', 'id')->whereNull('deleted_at')],
            'products'                => ['required', 'array', 'min:1'],
            'products.*.quantity'     => ['required', 'integer', 'min:1'],
            'products.*.unit_price'   => ['required', 'numeric', 'min:0.01'],
        ];
    }

    public function messages(): array
    {
        return [
            'supplier_id.required'            => 'يرجى اختيار المورد.',
            'supplier_id.uuid'                => 'صيغة معرف المورد غير صحيحة.',
            'supplier_id.exists'              => 'المورد المختار غير موجود.',

            'products.required'               => 'يجب إضافة منتج واحد على الأقل للفاتورة.',
            'products.array'                  => 'صيغة المنتجات غير صحيحة.',
            'products.min'                    => 'يجب إضافة منتج واحد على الأقل للفاتورة.',

            'products.*.product_id.required'  => 'يرجى اختيار المنتج.',
            'products.*.product_id.uuid'      => 'صيغة معرف المنتج غير صحيحة.',
            'products.*.product_id.exists'    => 'المنتج المختار غير موجود.',

            'products.*.quantity.required'    => 'كمية المنتج مطلوبة.',
            'products.*.quantity.integer'     => 'كمية المنتج يجب أن تكون رقماً صحيحاً.',
            'products.*.quantity.min'         => 'كمية المنتج يجب أن تكون 1 على الأقل.',

            'products.*.unit_price.required'  => 'سعر شراء الوحدة مطلوب.',
            'products.*.unit_price.numeric'   => 'سعر شراء الوحدة يجب أن يكون رقماً.',
            'products.*.unit_price.min'       => 'سعر شراء الوحدة يجب أن يكون أكبر من صفر.',
        ];
    }
}