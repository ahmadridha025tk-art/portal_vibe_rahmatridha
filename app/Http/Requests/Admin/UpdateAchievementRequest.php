<?php

namespace App\Http\Requests\Admin;
use App\Models\Achievement;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateAchievementRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin') ?? false; }
    public function rules(): array
    {
        $item = $this->route('achievement');
        return [
            'study_program_id' => ['nullable','integer','exists:study_programs,id'],
            'title' => ['required','string','max:255'],
            'slug' => ['nullable','string','max:255', Rule::unique('achievements','slug')->ignore($item)],
            'student_name' => ['required','string','max:255'],
            'type' => ['required', Rule::in([Achievement::TYPE_PRESTASI, Achievement::TYPE_KARYA])],
            'level' => ['nullable','string','max:100'],
            'year' => ['required','integer','min:2000','max:2100'],
            'description' => ['nullable','string'],
            'image' => ['nullable','image','mimes:jpg,jpeg,png,webp','max:2048'],
            'remove_image' => ['nullable','boolean'],
            'is_active' => ['nullable','boolean'],
        ];
    }
}
