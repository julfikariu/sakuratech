<?php

namespace App\Http\Requests\Admin\Service;

use Illuminate\Foundation\Http\FormRequest;

class ServiceRequest extends FormRequest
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
     */
    public function rules(): array
    {
        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'slug' => ['nullable', 'string', 'max:255'],
            'short_description' => ['nullable', 'string'],
            'description' => ['nullable', 'string'],
            'sort_order' => ['nullable', 'integer'],
            'is_featured' => ['required', 'boolean'],
            'status' => ['required', 'boolean'],
            'thumbnail' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
        ];

        if ($this->hasFile('icon')) {
            $rules['icon'] = ['image', 'mimes:jpg,jpeg,png,webp,svg', 'max:2048'];
        } else {
            $rules['icon'] = ['nullable', 'string', 'max:255'];
        }

        return $rules;
    }

    /**
     * Get the custom error messages for the validation rules.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a service title.',
            'is_featured.required' => 'Please select whether this service is featured.',
            'status.required' => 'Please select a status.',
        ];
    }
}
