<?php

namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;

class UpdateSiteLinkRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin') ?? false; }
    public function rules(): array
    {
        return [
            'label' => ['required','string','max:255'],
            'url' => ['required','string','max:255'],
            'group' => ['nullable','string','max:100'],
            'sort_order' => ['nullable','integer','min:0','max:65535'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
