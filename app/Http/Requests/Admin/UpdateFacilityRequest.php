<?php

namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateFacilityRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin') ?? false; }
    public function rules(): array
    {
        $item = $this->route('facility');
        return [
            'name' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255', Rule::unique('facilities','slug')->ignore($item)],
            'description' => ['nullable','string'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_image' => ['nullable','boolean'],
            'sort_order' => ['nullable','integer','min:0','max:65535'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
