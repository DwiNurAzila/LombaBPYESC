<?php

namespace App\Http\Controllers;

use App\Models\CalculatorLog;
use App\Services\SimplePdfService;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function index()
    {
        $logs = CalculatorLog::where('user_id', auth()->id())->latest()->take(10)->get();
        $latestResult = $logs->first()?->result_json;
        $latestLog = $logs->first();
        $config = config('sakura_calculator');
        $hasActivePlan = auth()->user()->activeSubscription() !== null;

        return view('pelanggan.kalkulator', compact('logs', 'latestResult', 'latestLog', 'config', 'hasActivePlan'));
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'budget' => 'required|integer|min:1000000',
            'venue_type' => 'required|in:indoor,outdoor',
            'guest_count' => 'required|integer|min:1|max:5000',
            'focus' => 'nullable|array',
            'focus.*' => 'string',
        ]);

        $budget = (int) $validated['budget'];
        $venueType = $validated['venue_type'];
        $guestCount = (int) $validated['guest_count'];

        $positions = config("sakura_calculator.allocations.{$venueType}");
        $minPerGuest = (int) config('sakura_calculator.min_budget_per_guest', 150000);

        // Fokus dana: hanya pos yang memang ada di config, dan bukan "other"
        $focus = array_values(array_diff(
            array_intersect($validated['focus'] ?? [], array_keys($positions)),
            ['other']
        ));

        // Pos yang difokuskan diberi bobot lebih, lalu dinormalkan ke 100%
        $multiplier = (float) config('sakura_calculator.focus_multiplier', 1.6);
        $weights = [];
        foreach ($positions as $key => $meta) {
            $weights[$key] = $meta['percentage'] * (in_array($key, $focus, true) ? $multiplier : 1);
        }
        $totalWeight = array_sum($weights);

        $breakdown = [];
        $runningTotal = 0;

        foreach ($positions as $key => $meta) {
            if ($key === 'other') {
                continue;
            }
            $amount = (int) floor($budget * $weights[$key] / $totalWeight);
            $runningTotal += $amount;
            $breakdown[$key] = [
                'label' => $meta['label'],
                'percentage' => round($weights[$key] / $totalWeight * 100, 1),
                'amount' => $amount,
                'is_focus' => in_array($key, $focus, true),
            ];
        }

        // Selisih pembulatan dimasukkan ke pos "Lain-lain" agar total sama persis dengan budget
        $otherMeta = $positions['other'];
        $otherAmount = max(0, $budget - $runningTotal);
        $breakdown['other'] = [
            'label' => $otherMeta['label'],
            'percentage' => round($weights['other'] / $totalWeight * 100, 1),
            'amount' => $otherAmount,
            'is_focus' => false,
        ];

        $budgetPerGuest = (int) floor($budget / $guestCount);
        $warning = $budgetPerGuest < $minPerGuest
            ? "Budget ini kemungkinan kurang untuk {$guestCount} tamu (estimasi minimum Rp " . number_format($minPerGuest, 0, ',', '.') . '/tamu).'
            : null;

        $result = [
            'budget' => $budget,
            'venue_type' => $venueType,
            'guest_count' => $guestCount,
            'budget_per_guest' => $budgetPerGuest,
            'min_budget_per_guest' => $minPerGuest,
            'warning' => $warning,
            'focus' => $focus,
            'breakdown' => $breakdown,
        ];

        $log = CalculatorLog::create([
            'user_id' => auth()->id(),
            'budget' => $budget,
            'venue_type' => $venueType,
            'guest_count' => $guestCount,
            'result_json' => $result,
        ]);

        return redirect()->route('pelanggan.kalkulator')->with([
            'success' => 'Simulasi alokasi anggaran berhasil dihitung dan disimpan.',
            'calculated_log_id' => $log->id,
        ]);
    }

    public function downloadPdf(CalculatorLog $log)
    {
        if ($log->user_id !== auth()->id()) {
            abort(403);
        }

        $result = $log->result_json;
        $lines = [
            'Pelanggan       : ' . auth()->user()->name,
            'Tanggal Hitung  : ' . $log->created_at->format('d M Y H:i'),
            'Total Anggaran  : Rp ' . number_format($log->budget, 0, ',', '.'),
            'Tipe Tempat     : ' . strtoupper($log->venue_type),
            'Jumlah Tamu     : ' . $log->guest_count . ' tamu',
            'Budget / Tamu   : Rp ' . number_format($result['budget_per_guest'] ?? 0, 0, ',', '.'),
            '',
            'Rincian Alokasi Dana:',
        ];

        foreach ($result['breakdown'] ?? [] as $item) {
            $lines[] = sprintf(
                '- %-28s (%4.1f%%) : Rp %s',
                $item['label'],
                $item['percentage'],
                number_format($item['amount'], 0, ',', '.')
            );
        }

        if (!empty($result['warning'])) {
            $lines[] = '';
            $lines[] = 'PERINGATAN: ' . $result['warning'];
        }

        $pdf = SimplePdfService::fromLines('SAKURA - HASIL KALKULATOR ANGGARAN PERNIKAHAN', $lines);

        return response($pdf, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => "attachment; filename=\"kalkulator-sakura-{$log->id}.pdf\"",
        ]);
    }
}