<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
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
            'sku'            => ['required', 'string', 'max:100', 'unique:products,sku'],
            'purchase_price' => ['required', 'numeric', 'min:0'],
            'selling_price'  => ['required', 'numeric', 'min:0', 'gte:purchase_price'],
            'current_stock'  => ['required', 'integer', 'min:0'],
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
            'purchase_price.numeric'  => 'سعر الشراء يجب أن يكون رقماً.',
            'purchase_price.min'      => 'سعر الشراء لا يمكن أن يكون بالسالب.',
            'selling_price.required'  => 'سعر البيع مطلوب.',
            'selling_price.numeric'   => 'سعر البيع يجب أن يكون رقماً.',
            'selling_price.gte'       => 'سعر البيع يجب أن يكون أكبر من أو يساوي سعر الشراء.',
            'current_stock.required'  => 'الكمية الحالية مطلوبة.',
            'current_stock.integer'   => 'الكمية الحالية يجب أن تكون رقماً صحيحاً.',
            'minimum_stock.required'  => 'الحد الأدنى للمخزون مطلوب.',
            'minimum_stock.integer'   => 'الحد الأدنى للمخزون يجب أن يكون رقماً صحيحاً.',
        ];
    }
}