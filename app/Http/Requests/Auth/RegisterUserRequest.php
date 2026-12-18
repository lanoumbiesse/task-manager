<?php

namespace App\Http\Requests\Auth;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rules;

class RegisterUserRequest extends FormRequest
{
    /**
     * Determine whether the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Define the validation rules for registration data.
     */
    public function rules(): array
    {
        return [
            // Validate the user's name.
            'name' => ['required', 'string', 'max:100'],

            // Ensure the email address is valid and unique.
            'email' => ['required', 'email', 'unique:users,email'],

            // Validate the UAE mobile phone number when provided.
            'phone' => ['nullable', 'string','regex:/^05[0-9]{8}$/','unique:users,phone'],

            // Validate the password and its confirmation.
            'password' => [
                'required',
                'confirmed',
                Rules\Password::defaults(),
                'min:8',
            ],
        ];
    }

    /**
     * Define custom validation error messages.
     */
    public function messages(): array
    {
        return [
            // Name validation messages.
            'name.required' => 'Please enter your full name.',
            'name.string' => 'Your name must contain valid text.',
            'name.max' => 'Your name cannot exceed 100 characters.',

            // Email validation messages.
            'email.required' => 'Please enter your email address.',
            'email.email' => 'Please enter a valid email address.',
            'email.unique' => 'This email address is already registered. Please use another one.',

            // Phone validation messages.
            'phone.regex' => 'Please enter a valid UAE mobile number with 10 digits starting with 05 (e.g. 0501234567).',
            'phone.unique' => 'This phone number is already registered. Please use another one.',

            // Password validation messages.
            'password.required' => 'Please enter a password.',
            'password.confirmed' => 'The password confirmation does not match.',
            'password.min' => 'Your password must contain at least 8 characters.',
        ];
    }


}
