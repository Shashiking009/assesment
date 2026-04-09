<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class QuestionUploadRequest extends FormRequest
{
    public function rules(): array
    {
        return [
            'exam_id' => ['required', 'integer', 'exists:exams,id'],
            'xlsx_file' => ['required', 'file', 'mimes:xlsx', 'max:5120'],
        ];
    }

    public function authorize(): bool
    {
        return true;
    }
}
