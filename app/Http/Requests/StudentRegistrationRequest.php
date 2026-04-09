<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StudentRegistrationRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'roll_number' => ['required', 'string', 'max:50', 'unique:student_profiles,roll_number'],
            'branch' => ['required', 'string', 'max:100'],
            'section' => ['required', 'string', 'max:20'],
            'mobile_number' => ['required', 'digits_between:10,15'],
            'email' => ['required', 'email', 'regex:/@gmail\.com$/i', 'unique:users,email'],
            'guardian_name' => ['required', 'string', 'max:100'],
            'guardian_mobile' => ['required', 'digits_between:10,15'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
