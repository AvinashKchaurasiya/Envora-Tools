<?php

namespace App\Http\Requests\Admin;

use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class AdminListRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'q' => ['nullable', 'string', 'max:120'],
            'status' => ['nullable', Rule::in(['1', '0'])],
            'category' => ['nullable', 'integer', 'min:1'],
            'featured' => ['nullable', Rule::in(['1', '0'])],
            'menu' => ['nullable', Rule::in(['1', '0'])],
            'sort' => ['nullable', Rule::in(['name', 'category', 'menu_order', 'is_active', 'is_featured', 'tools_count', 'show_in_menu'])],
            'direction' => ['nullable', Rule::in(['asc', 'desc'])],
            'per_page' => ['nullable', Rule::in(['10', '25', '50'])],
        ];
    }
}
