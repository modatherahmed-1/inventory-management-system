<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255', Rule::unique('categories', 'name')->ignore($this->route('category'))],
        ];
    }

    public function messages(): array
    {
        return [
            'name.required' => 'اسم التصنيف مطلوب.',
            'name.string'   => 'اسم التصنيف يجب أن يكون نصاً.',
            'name.max'      => 'اسم التصنيف يجب ألا يتجاوز 255 حرفاً.',
            'name.unique'   => 'هذا التصنيف مستخدم لتصنيف آخر بالفعل.',
        ];
    }
}