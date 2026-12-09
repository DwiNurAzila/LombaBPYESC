<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdatePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isVendor() && ($this->user()->freshVendorProfile()?->isApproved() ?? false);
    }

    public function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'description' => 'required|string',
            'package_category_id' => 'nullable|exists:package_categories,id',
            'base_price' => 'required|numeric|min:0',
            'guest_capacity' => 'required|integer|min:1',
            'duration_hours' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'venue_type' => 'required|in:indoor,outdoor,hybrid',
            'status' => 'required|in:draft,active',
            'has_catering' => 'boolean',
            'has_decoration' => 'boolean',
            'has_documentation' => 'boolean',
            'cover_image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_images.*' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:5120',
            'facilities' => 'nullable|array',
            'facilities.*.name' => 'nullable|string|max:255',
            'facilities.*.detail' => 'nullable|string|max:255',
            'cost_breakdowns' => 'nullable|array',
            'cost_breakdowns.*.item_name' => 'nullable|string|max:255',
            'cost_breakdowns.*.estimated_price' => 'nullable|numeric|min:0',
            'cost_breakdowns.*.description' => 'nullable|string|max:500',
            'timelines' => 'nullable|array',
            'timelines.*.phase_title' => 'nullable|string|max:100',
            'timelines.*.activity' => 'nullable|string|max:500',
        ];
    }
}
