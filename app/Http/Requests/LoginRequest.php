<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class LoginRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return false;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            // Intentionally skipping the "unique" validation rule to prevent attackers
            // from using the registration form to probe which email addresses are already
            // registered in the system (avoids information disclosure).
            'email' => [
                'required',
                'string',
                'min:5',
                'max:255',
                'email',
            ],
            // Only check presence and length here.
            // Complexity rules are enforced at registration or password updates.
            // Regex validation is skipped since the password may have changed over time.
            'password' => [
                'required',
                'string',
                'min:8',
                'max:100',
            ],
        ];
    }
}
