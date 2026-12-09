<?php

namespace App\Http\Controllers;

use App\Models\ReviewReport;
use Illuminate\Http\Request;

class AdminReviewReportController extends Controller
{
    public function index()
    {
        $reports = ReviewReport::with(['review.user', 'review.vendorProfile', 'reporter', 'resolver'])
            ->latest()
            ->get();

        return view('admin.reviews.reports', compact('reports'));
    }

    public function resolve(Request $request, ReviewReport $report)
    {
        $validated = $request->validate([
            'action' => 'required|in:hide,dismiss',
        ]);

        if ($validated['action'] === 'hide') {
            $report->review->update(['is_hidden' => true]);
            $report->review->vendorProfile->recalculateRating();
            $report->update([
                'status' => 'hidden',
                'resolved_by' => auth()->id(),
                'resolved_at' => now(),
            ]);
        } else {
            $report->update([
                'status' => 'dismissed',
                'resolved_by' => auth()->id(),
                'resolved_at' => now(),
            ]);
        }

        return back()->with('success', 'Laporan ulasan telah ditindaklanjuti.');
    }
}
