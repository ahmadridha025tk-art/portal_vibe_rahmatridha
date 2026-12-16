<?php

namespace App\Http\Requests\Admin;
use App\Models\Achievement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreAchievementRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin') ?? false; }
    public function rules(): array
    {
        return [
            'study_program_id' => ['nullable','integer','exists:study_programs,id'],
            'title' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255','unique:achievements,slug'],
            'student_name' => ['required','string','max:255'],
            'type' => ['required', Rule::in([Achievement::TYPE_PRESTASI, Achievement::TYPE_KARYA])],
            'level' => ['nullable','string','max:100'],
            'year' => ['required','integer','min:2000','max:2100'],
            'description' => ['nullable','string'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
