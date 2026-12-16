<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateStudyProgramRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin') ?? false; }
    public function rules(): array
    {
        $item = $this->route('studyProgram');
        return [
            'name' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255', Rule::unique('study_programs','slug')->ignore($item)],
            'level' => ['nullable','string','max:50'],
            'description' => ['nullable','string'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_image' => ['nullable','boolean'],
            'accreditation' => ['nullable','string','max:100'],
            'sort_order' => ['nullable','integer','min:0','max:65535'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
