<?php

namespace App\Http\Requests\Admin\Portfolio;

use App\Models\Portfolio;
use App\Rules\FileUpload;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class PortfolioRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $portfolio = $this->route('portfolio');
        $portfolioId = $portfolio instanceof Portfolio ? $portfolio->id : null;

        $attachmentRules = $portfolioId
            ? ['nullable', 'array']
            : ['required', 'array', 'min:1'];

        $rules = [
            'title' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'link' => ['nullable', 'url', 'max:255'],
            'status' => ['required', 'integer', Rule::in([0, 1])],
            'thumb' => [
                'nullable',
                'image',
                'mimes:jpg,jpeg,png,webp',
                'max:2048',
            ],
            'attachments' => $attachmentRules,
            'attachments.*' => [new FileUpload],
        ];

        if ($portfolioId) {
            $rules['removed_attachment_ids'] = ['nullable', 'array'];
            $rules['removed_attachment_ids.*'] = [
                'integer',
                Rule::exists('attachments', 'id')->where(function ($query) use ($portfolioId) {
                    $query->where('attachable_id', $portfolioId)
                        ->where('attachable_type', Portfolio::class);
                }),
            ];
        }

        return $rules;
    }

    public function messages(): array
    {
        return [
            'title.required' => 'Please enter a title.',
            'attachments.required' => 'Please upload at least one project file.',
            'attachments.min' => 'Please upload at least one project file.',
            'link.url' => 'Please enter a valid URL.',
        ];
    }

    public function withValidator($validator): void
    {
        $validator->after(function ($validator) {
            if (! $this->isMethod('put') && ! $this->isMethod('patch')) {
                return;
            }

            $portfolio = $this->route('portfolio');
            if (! $portfolio instanceof Portfolio) {
                return;
            }

            $removedIds = collect($this->input('removed_attachment_ids', []))->map(fn ($id) => (int) $id);
            $remaining = $portfolio->attachments()->whereNotIn('id', $removedIds)->count();
            $newFiles = $this->file('attachments', []);

            if ($remaining + count($newFiles) < 1) {
                $validator->errors()->add('attachments', 'At least one project file is required.');
            }
        });
    }
}
