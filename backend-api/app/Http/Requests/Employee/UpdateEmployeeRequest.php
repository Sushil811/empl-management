<?php

namespace App\Http\Requests\Employee;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateEmployeeRequest extends FormRequest
{
    public function authorize(): bool { return true; }

    public function rules(): array
    {
        return [
            'name' => 'sometimes|required|string|max:255',
            // Ignore the current user's email so they can save without getting a "unique" error
            'email' => ['sometimes', 'required', 'email', Rule::unique('users')->ignore($this->employee)],
            'phone' => 'nullable|string|max:20',
            'joining_date' => 'nullable|date',
            'status' => 'sometimes|required|in:active,on_leave,terminated',
            'role' => 'sometimes|required|string|exists:roles,name',
        ];
    }
}
