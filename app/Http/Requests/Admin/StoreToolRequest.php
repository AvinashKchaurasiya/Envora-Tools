<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class StoreToolRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->is_admin === true;
    }

    protected function prepareForValidation(): void
    {
        $name = $this->input('name');
        if ($this->input('slug') === null && is_string($name)) {
            $this->merge(['slug' => Str::slug($name)]);
        }

        $content = $this->input('content_blocks');

        if (is_string($content) && strlen($content) <= 500_000) {
            $this->merge(['content_blocks' => json_decode($content, true, 8) ?? $content]);
        }
    }

    public function rules(): array
    {
        return [
            'tool_category_id' => ['required', Rule::exists('tool_categories', 'id')],
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['required', 'string', 'max:140', Rule::unique('tools')],
            'icon' => ['nullable', 'string', 'max:10'],
            'short_description' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:5000'],
            'content_blocks' => ['sometimes', 'array', 'list', 'max:50'],
            'content_blocks.*' => ['required', 'array:type,data'],
            'content_blocks.*.type' => ['required', Rule::in(['paragraph', 'heading', 'faq'])],
            'content_blocks.*.data' => ['required', 'array:text,question,answer'],
            'content_blocks.*.data.text' => ['exclude_if:content_blocks.*.type,faq', 'required', 'string', 'max:5000'],
            'content_blocks.*.data.question' => ['exclude_unless:content_blocks.*.type,faq', 'required', 'string', 'max:255'],
            'content_blocks.*.data.answer' => ['exclude_unless:content_blocks.*.type,faq', 'required', 'string', 'max:5000'],
            'external_url' => ['nullable', 'url:http,https', 'max:255'],
            'menu_order' => ['required', 'integer', 'min:0'],
            'is_active' => ['required', 'boolean'],
            'is_featured' => ['required', 'boolean'],
            'meta_title' => ['nullable', 'string', 'max:70'],
            'meta_keywords' => ['nullable', 'string', 'max:500'],
            'meta_description' => ['nullable', 'string', 'max:160'],
            'canonical_url' => ['nullable', 'url:http,https', 'max:255'],
            'og_image' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
            'allow_search_indexing' => ['required', 'boolean'],
        ];
    }
}
