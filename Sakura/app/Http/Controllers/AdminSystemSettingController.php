<?php

namespace App\Http\Controllers;

use App\Models\SystemSetting;
use App\Services\AuditService;
use Illuminate\Http\Request;

class AdminSystemSettingController extends Controller
{
    public function index()
    {
        $settings = [
            'min_dp_percentage' => SystemSetting::getValue('min_dp_percentage', '20'),
            'bad_rating_threshold' => SystemSetting::getValue('bad_rating_threshold', '2.5'),
            'held_expiry_days' => SystemSetting::getValue('held_expiry_days', '7'),
            'vendor_response_hours' => SystemSetting::getValue('vendor_response_hours', '48'),
            'grace_period_days' => SystemSetting::getValue('grace_period_days', '3'),
            'two_way_completion_required' => SystemSetting::getValue('two_way_completion_required', '0'),
            'free_package_quota' => SystemSetting::getValue('free_package_quota', '5'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'min_dp_percentage' => 'required|integer|min:10|max:80',
            'bad_rating_threshold' => 'required|numeric|min:1|max:5',
            'held_expiry_days' => 'required|integer|min:1|max:30',
            'vendor_response_hours' => 'required|integer|min:12|max:168',
            'grace_period_days' => 'required|integer|min:1|max:14',
            'two_way_completion_required' => 'required|in:0,1',
            'free_package_quota' => 'required|integer|min:1|max:100',
        ]);

        foreach ($validated as $key => $value) {
            SystemSetting::setValue($key, $value);
        }

        AuditService::log('system_settings.updated', null, null, $validated);

        return back()->with('success', 'Pengaturan sistem berhasil diperbarui.');
    }
}
