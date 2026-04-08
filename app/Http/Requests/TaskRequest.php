<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class TaskRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'title.en' => ['required', 'string', 'max:255', 'regex:/^[A-Za-z0-9\s\p{P}]+$/u'],
            'title.ka' => ['required', 'string', 'max:255', 'regex:/^[\x{10A0}-\x{10FF}0-9\s\p{P}]+$/u'],
            'description.en' => ['required', 'string', 'regex:/^[A-Za-z0-9\s\p{P}]+$/u'],
            'description.ka' => ['required', 'string', 'regex:/^[\x{10A0}-\x{10FF}0-9\s\p{P}]+$/u'],
            'due_date' => ['required', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.en.required' => __('app.validation.title_en_required'),
            'title.en.string' => __('app.validation.title_en_string'),
            'title.en.max' => __('app.validation.title_en_max'),
            'title.en.regex' => __('app.validation.title_en_regex'),
            'title.ka.required' => __('app.validation.title_ka_required'),
            'title.ka.string' => __('app.validation.title_ka_string'),
            'title.ka.max' => __('app.validation.title_ka_max'),
            'title.ka.regex' => __('app.validation.title_ka_regex'),
            'description.en.required' => __('app.validation.description_en_required'),
            'description.en.string' => __('app.validation.description_en_string'),
            'description.en.regex' => __('app.validation.description_en_regex'),
            'description.ka.required' => __('app.validation.description_ka_required'),
            'description.ka.string' => __('app.validation.description_ka_string'),
            'description.ka.regex' => __('app.validation.description_ka_regex'),
            'due_date.required' => __('app.validation.due_date_required'),
            'due_date.date' => __('app.validation.due_date_date'),
        ];
    }
}
