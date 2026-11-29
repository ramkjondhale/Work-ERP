<?php

namespace App\Http\Requests;

use App\Enums\UserRole;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProjectRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string', 'max:2000'],
            'manager_id' => [
                'required',
                Rule::exists('users', 'id')->where('role', UserRole::Manager->value),
            ],
            'deadline' => ['nullable', 'date', 'after_or_equal:today'],
            'developer_ids' => ['nullable', 'array'],
            'developer_ids.*' => [
                'integer',
                Rule::exists('users', 'id')
                    ->where('role', UserRole::Developer->value)
                    ->where('manager_id', $this->input('manager_id')),
            ],
        ];
    }
}
