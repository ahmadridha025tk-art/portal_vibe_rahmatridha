<?php

namespace App\Http\Requests\Admin;
use App\Models\User;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool { return $this->user()?->can('admin') ?? false; }
    public function rules(): array
    {
        $user = $this->route('user');
        return [
            'name' => ['required','string','max:255'],
            'email' => ['required','string','lowercase','email','max:255', Rule::unique('users','email')->ignore($user)],
            'role' => ['required', Rule::in([User::ROLE_ADMIN, User::ROLE_EDITOR])],
            'password' => ['nullable','confirmed', Password::min(8)],
        ];
    }
}
