<?php

namespace App\Http\Controllers;

use App\Models\CalculatorLog;
use App\Models\Package;
use App\Services\PackageRecommendationService;
use App\Services\SimplePdfService;
use Illuminate\Http\Request;

class CalculatorController extends Controller
{
    public function __construct(private PackageRecommendationService $recommendations)
    {
    }

    public function index()
    {
        $logs = $this->historyQuery()->paginate(3)->withQueryString();
        $latestLog = CalculatorLog::where('user_id', auth()->id())->latest('updated_at')->first();
        $latestResult = $latestLog?->result_json;
        $config = config('sakura_calculator');
        $hasActivePlan = auth()->user()->activeSubscription() !== null;
        $cities = $this->cityOptions();
        $recommendationView = $this->buildRecommendationView($latestResult);

        return view('pelanggan.kalkulator', compact(
            'logs',
            'latestResult',
            'latestLog',
            'config',
            'hasActivePlan',
            'cities',
            'recommendationView'
        ));
    }

    public function show(CalculatorLog $log)
    {
        if ($log->user_id !== auth()->id()) {
            abort(403);
        }

        $logs = $this->historyQuery()->paginate(3)->withQueryString();
        $latestLog = $log;
        $latestResult = $log->result_json;
        $config = config('sakura_calculator');
        $hasActivePlan = auth()->user()->activeSubscription() !== null;
        $cities = $this->cityOptions();
        $recommendationView = $this->buildRecommendationView($latestResult);

        return view('pelanggan.kalkulator', compact(
            'logs',
            'latestResult',
            'latestLog',
            'config',
            'hasActivePlan',
            'cities',
            'recommendationView'
        ));
    }

    public function calculate(Request $request)
    {
        $validated = $request->validate([
            'budget' => 'required|integer|min:1000000',
            'venue_type' => 'required|in:indoor,outdoor',
            'guest_count' => 'required|integer|min:1|max:5000',
            'city' => 'nullable|string|max:100',
            'focus' => 'nullable|array',
            'focus.*' => 'in:venue,catering,decoration,documentation',
        ]);

        $budget = (int) $validated['budget'];
        $venueType = $validated['venue_type'];
        $guestCount = (int) $validated['guest_count'];
        $city = trim((string) ($validated['city'] ?? '')) ?: null;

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
            'city' => $city,
            'budget_per_guest' => $budgetPerGuest,
            'min_budget_per_guest' => $minPerGuest,
            'warning' => $warning,
            'focus' => $focus,
            'breakdown' => $breakdown,
        ];

        // Fitur A: rekomendasi paket (skor + alasan) disimpan agar bisa dibuka ulang.
        $recommendation = $this->recommendations->recommend($budget, $venueType, $guestCount, $focus, $city);

        $result['recommendations'] = collect($recommendation['recommendations'])
            ->map(fn (array $row) => [
                'package_id' => $row['package']->id,
                'score' => $row['score'],
                'reason' => $row['reason'],
                'city_match' => $row['city_match'],
            ])
            ->values()
            ->all();

        $result['near_misses'] = collect($recommendation['near_misses'])
            ->map(fn (array $row) => [
                'package_id' => $row['package']->id,
                'score' => $row['score'],
                'reason' => $row['reason'],
                'city_match' => $row['city_match'],
            ])
            ->values()
            ->all();

        $result['suggestions'] = $recommendation['suggestions'];
        $result['cheapest_matching_price'] = $recommendation['cheapest_matching_price'];

        $sortedFocus = $focus;
        sort($sortedFocus);
        $inputHash = hash('sha256', json_encode([
            $budget,
            $venueType,
            $guestCount,
            $sortedFocus,
            $city,
        ]));

        $duplicateWindow = (int) config('sakura_recommendation.duplicate_window_minutes', 2);

        $existing = CalculatorLog::where('user_id', auth()->id())
            ->where('input_hash', $inputHash)
            ->where('updated_at', '>=', now()->subMinutes($duplicateWindow))
            ->latest('updated_at')
            ->first();

        $payload = [
            'budget' => $budget,
            'venue_type' => $venueType,
            'guest_count' => $guestCount,
            'city' => $city,
            'focus_json' => $focus,
            'input_hash' => $inputHash,
            'result_json' => $result,
        ];

        if ($existing) {
            $existing->update($payload);
            $log = $existing;
            $message = 'Simulasi dengan input yang sama sudah ada. Waktu perhitungan diperbarui.';
        } else {
            $log = CalculatorLog::create($payload + ['user_id' => auth()->id()]);
            $message = 'Simulasi alokasi anggaran berhasil dihitung dan disimpan.';
        }

        return redirect()->route('pelanggan.kalkulator')->with([
            'success' => $message,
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

    private function historyQuery()
    {
        return CalculatorLog::where('user_id', auth()->id())->latest('updated_at');
    }

    private function cityOptions()
    {
        return Package::catalogVisible()
            ->whereNotNull('location')
            ->distinct()
            ->orderBy('location')
            ->pluck('location');
    }

    /**
     * Ambil model paket untuk data rekomendasi yang tersimpan di result_json.
     *
     * @return array<string, mixed>
     */
    private function buildRecommendationView(?array $result): array
    {
        if (!$result) {
            return [
                'recommendations' => collect(),
                'near_misses' => collect(),
                'suggestions' => [],
                'has_results' => false,
            ];
        }

        $recommendations = collect($result['recommendations'] ?? []);
        $nearMisses = collect($result['near_misses'] ?? []);
        $ids = $recommendations->pluck('package_id')
            ->merge($nearMisses->pluck('package_id'))
            ->filter()
            ->unique()
            ->values()
            ->all();

        $packages = $ids === []
            ? collect()
            : Package::catalogVisible()
                ->with(['vendor', 'images'])
                ->whereIn('id', $ids)
                ->get()
                ->keyBy('id');

        $hydrate = function (array $row) use ($packages) {
            $package = $packages->get($row['package_id'] ?? null);

            return $package ? array_merge($row, ['package' => $package]) : null;
        };

        return [
            'recommendations' => $recommendations->map($hydrate)->filter()->values(),
            'near_misses' => $nearMisses->map($hydrate)->filter()->values(),
            'suggestions' => $result['suggestions'] ?? [],
            'has_results' => true,
        ];
    }
}
