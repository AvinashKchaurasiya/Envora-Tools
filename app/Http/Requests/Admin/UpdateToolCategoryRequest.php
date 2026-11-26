<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateToolCategoryRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    public function rules(): array
    {
        $category = $this->route('tool_category');

        return ['name' => ['required', 'string', 'max:120'], 'slug' => ['nullable', 'string', 'max:140', Rule::unique('tool_categories')->ignore($category)], 'description' => ['nullable', 'string', 'max:1000'], 'menu_order' => ['required', 'integer', 'min:0'], 'is_active' => ['required', 'boolean'], 'show_in_menu' => ['required', 'boolean'], 'meta_title' => ['nullable', 'string', 'max:70'], 'meta_description' => ['nullable', 'string', 'max:160']];
    }
}
