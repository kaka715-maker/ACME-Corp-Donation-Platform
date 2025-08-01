<?php

namespace App\Http\Requests\Campaign;

use Illuminate\Foundation\Http\FormRequest;

class UpdateCampaignRequest extends FormRequest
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
            'title' => 'required|string|max:255',
            'description' => 'required|string|min:10',
            'target_amount' => 'required|numeric|min:1',
            'image_url' => 'nullable|url|max:500',
            'end_date' => 'required|date|after:today',
            'category_id' => 'nullable|exists:categories,id',
        ];
    }

    /**
     * Get custom messages for validator errors.
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Campaign title is required.',
            'title.max' => 'Campaign title cannot exceed 255 characters.',
            'description.required' => 'Campaign description is required.',
            'description.min' => 'Campaign description must be at least 10 characters.',
            'target_amount.required' => 'Target amount is required.',
            'target_amount.numeric' => 'Target amount must be a valid number.',
            'target_amount.min' => 'Target amount must be at least 1.',
            'image_url.url' => 'Please provide a valid image URL.',
            'image_url.max' => 'Image URL cannot exceed 500 characters.',
            'end_date.required' => 'End date is required.',
            'end_date.date' => 'Please provide a valid end date.',
            'end_date.after' => 'End date must be in the future.',
        ];
    }
}