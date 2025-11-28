<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UserReportRequest extends FormRequest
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
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'month' => 'required|date_format:Y-m|before_or_equal:today',
            'per_page' => 'sometimes|integer|min:1|max:100',
        ];
    }

    public function messages()
    {
        return [
            'month.required' => 'The month field is required.',
            'month.date_format' => 'The month must be in the format YYYY-MM.',
            'month.before_or_equal' => 'The month must be a date before or equal to today.',
        ];
    }
}
