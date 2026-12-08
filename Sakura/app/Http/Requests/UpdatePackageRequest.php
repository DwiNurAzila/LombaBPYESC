<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isVendor() && ($this->user()->vendorProfile?->isApproved() ?? false);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'base_price' => 'required|numeric|min:0',
            'guest_capacity' => 'required|integer|min:1',
            'duration_hours' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'has_catering' => 'boolean',
            'has_decoration' => 'boolean',
            'has_documentation' => 'boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
        ];
    }
}
