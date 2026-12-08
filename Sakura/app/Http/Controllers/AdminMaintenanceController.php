<?php

namespace App\Http\Controllers;

use App\Models\Maintenance;
use Illuminate\Http\Request;

class AdminMaintenanceController extends Controller
{
    public function index()
    {
        $activeMaintenance = Maintenance::getActive();
        return view('admin.maintenance.index', compact('activeMaintenance'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'reason' => 'required|string|max:500',
            'target' => 'required|in:user,vendor,all',
            'estimated_end' => 'nullable|date|after:now',
        ]);

        // Nonaktifkan maintenance lain yang mungkin masih aktif
        Maintenance::where('is_active', true)->update(['is_active' => false]);

        Maintenance::create([
            'reason' => $request->reason,
            'target' => $request->target,
            'estimated_end' => $request->estimated_end,
            'is_active' => true,
        ]);

        return redirect()->route('admin.maintenance.index')->with('success', 'Mode Maintenance berhasil diaktifkan.');
    }

    public function destroy()
    {
        // Matikan semua maintenance yang aktif
        Maintenance::where('is_active', true)->update(['is_active' => false]);

        return redirect()->route('admin.maintenance.index')->with('success', 'Mode Maintenance berhasil dimatikan.');
    }
}