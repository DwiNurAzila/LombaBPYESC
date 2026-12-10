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
            'excluded_items' => 'nullable|string|max:2000',
            'package_category_id' => 'nullable|exists:package_categories,id',
            'base_price' => 'required|numeric|min:0',
            'guest_capacity' => 'required|integer|min:1',
            'capacity_min' => 'nullable|integer|min:1',
            'capacity_max' => 'nullable|integer|min:1|gte:capacity_min',
            'duration_hours' => 'required|integer|min:1',
            'location' => 'required|string|max:255',
            'venue_type' => 'required|in:indoor,outdoor,hybrid',
            'status' => 'required|in:draft,active',
            'has_catering' => 'boolean',
            'has_decoration' => 'boolean',
            'has_documentation' => 'boolean',
            'cover_image' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
            'cover_caption' => 'nullable|string|max:255',
            'gallery_images' => 'nullable|array|max:12',
            'gallery_images.*' => 'nullable|file|mimes:jpeg,png,jpg,webp|max:5120',
            'gallery_captions' => 'nullable|array',
            'gallery_captions.*' => 'nullable|string|max:255',
            'selected_cover_id' => 'nullable|integer',
            'existing_images' => 'nullable|array',
            'existing_images.*.sort_order' => 'nullable|integer|min:0|max:999',
            'existing_images.*.caption' => 'nullable|string|max:255',
            'facilities' => 'nullable|array',
            'facilities.*.name' => 'nullable|string|max:255',
            'facilities.*.detail' => 'nullable|string|max:255',
            'cost_breakdowns' => 'nullable|array',
            'cost_breakdowns.*.item_name' => 'nullable|string|max:255',
            'cost_breakdowns.*.pos_key' => 'nullable|in:venue,katering,dekorasi,dokumentasi,lainnya',
            'cost_breakdowns.*.estimated_price' => 'nullable|numeric|min:0',
            'cost_breakdowns.*.description' => 'nullable|string|max:500',
            'timelines' => 'nullable|array',
            'timelines.*.phase_title' => 'nullable|string|max:100',
            'timelines.*.activity' => 'nullable|string|max:500',
        ];
    }

    public function messages(): array
    {
        return [
            'cover_image.mimes' => 'Foto cover harus berformat JPG, PNG, atau WEBP.',
            'cover_image.max' => 'Ukuran foto cover maksimal 5 MB.',
            'gallery_images.max' => 'Maksimal 12 foto per paket.',
            'gallery_images.*.mimes' => 'Semua foto galeri harus berformat JPG, PNG, atau WEBP.',
            'gallery_images.*.max' => 'Ukuran tiap foto maksimal 5 MB.',
        ];
    }
}
