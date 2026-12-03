<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
           'category_id' => ['required','uuid',Rule::exists('categories', 'id')->whereNull('deleted_at')],
            'name'           => ['required', 'string', 'max:255'],
            'sku'            => ['required', 'string', 'max:100', Rule::unique('products', 'sku')->ignore($this->route('product'))],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price'  => ['required', 'numeric', 'min:0', 'gte:purchase_price'],
            'minimum_stock'  => ['required', 'integer', 'min:0'],
            'description'    => ['nullable', 'string'],
        ];
    }

    public function messages(): array
    {
        return [
            'category_id.required'    => 'يرجى اختيار التصنيف.',
            'category_id.uuid'        => 'صيغة معرف التصنيف غير صحيحة.',
            'category_id.exists'      => 'التصنيف المختار غير موجود.',
            'name.required'           => 'اسم المنتج مطلوب.',
            'sku.required'            => 'كود المنتج (SKU) مطلوب.',
            'sku.unique'              => 'كود المنتج (SKU) مستخدم لمنتج آخر بالفعل.',
            'purchase_price.required' => 'سعر الشراء مطلوب.',
            'selling_price.required'  => 'سعر البيع مطلوب.',
            'selling_price.gte'       => 'سعر البيع يجب أن يكون أكبر من أو يساوي سعر الشراء.',
            'minimum_stock.required'  => 'الحد الأدنى للمخزون مطلوب.',
        ];
    }
}