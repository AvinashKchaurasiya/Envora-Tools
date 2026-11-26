<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class UpdateToolRequest extends StoreToolRequest
{
    public function rules(): array
    {
        $rules = parent::rules();
        $rules['slug'] = ['required', 'string', 'max:140', Rule::unique('tools')->ignore($this->route('tool'))];

        return $rules;
    }
}
