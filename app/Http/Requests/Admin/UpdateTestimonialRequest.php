<?php

namespace App\Http\Requests\Admin;
use Illuminate\Foundation\Http\FormRequest;

class UpdateTestimonialRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin') ?? false; }
    public function rules(): array
    {
        return [
            'name' => ['required','string','max:255'],
            'role_or_origin' => ['nullable','string','max:255'],
            'content' => ['required','string'],
            'photo' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_photo' => ['nullable','boolean'],
            'sort_order' => ['nullable','integer','min:0','max:65535'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
