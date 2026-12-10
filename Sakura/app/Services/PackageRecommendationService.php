<?php

namespace App\Services;

use App\Enums\CostPos;
use App\Models\Package;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class PackageRecommendationService
{
    /**
     * Hitung rekomendasi paket dari input kalkulator.
     *
     * @param  array<int, string>  $focus  Kunci pos kalkulator (venue, catering, decoration, documentation).
     * @return array<string, mixed>
     */
    public function recommend(
        int $budget,
        string $venueType,
        int $guestCount,
        array $focus = [],
        ?string $city = null
    ): array {
        $config = config('sakura_recommendation');
        $weights = $config['weights'];
        $city = $this->normalizeCity($city);
        $focus = array_values(array_unique($focus));
        $focusPosKeys = collect($focus)
            ->map(fn (string $key) => CostPos::fromCalculatorKey($key)->value)
            ->unique()
            ->values()
            ->all();

        $scored = $this->eligibleQuery($budget, $venueType, $guestCount)
            ->get()
            ->map(fn (Package $package) => $this->scorePackage(
                $package,
                $budget,
                $venueType,
                $guestCount,
                $focusPosKeys,
                $city,
                $weights,
                $config
            ))
            ->filter(fn (array $row) => $row['score'] >= $config['min_score'])
            ->sort($this->scoreComparator())
            ->take($config['max_cards'])
            ->values();

        $cheapest = $this->cheapestMatchingPrice($venueType, $guestCount);
        $nearMisses = collect();
        $suggestions = [];

        if ($scored->isEmpty()) {
            $nearMisses = $this->nearMisses(
                $budget,
                $venueType,
                $guestCount,
                $focusPosKeys,
                $city,
                $weights,
                $config
            );
            $suggestions = $this->suggestions($budget, $venueType, $guestCount, $cheapest);
        }

        return [
            'recommendations' => $scored,
            'near_misses' => $nearMisses,
            'suggestions' => $suggestions,
            'cheapest_matching_price' => $cheapest,
            'city' => $city,
            'focus' => $focus,
        ];
    }

    /**
     * Paket yang lolos syarat wajib (Tahap 1).
     */
    private function eligibleQuery(int $budget, string $venueType, int $guestCount)
    {
        return Package::catalogVisible()
            ->with(['vendor', 'images', 'costBreakdowns'])
            ->where(function ($query) use ($venueType) {
                $query->where('venue_type', $venueType)
                    ->orWhereIn('venue_type', ['both', 'hybrid']);
            })
            ->where('base_price', '<=', $budget)
            ->where(function ($query) use ($guestCount) {
                $query->where(function ($q) use ($guestCount) {
                    $q->whereNull('capacity_min')->where('guest_capacity', '>=', $guestCount);
                })->orWhere(function ($q) use ($guestCount) {
                    $q->whereNotNull('capacity_min')->where('capacity_min', '<=', $guestCount);
                });
            })
            ->where(function ($query) use ($guestCount) {
                $query->where(function ($q) use ($guestCount) {
                    $q->whereNull('capacity_max')->where('guest_capacity', '>=', $guestCount);
                })->orWhere(function ($q) use ($guestCount) {
                    $q->whereNotNull('capacity_max')->where('capacity_max', '>=', $guestCount);
                });
            });
    }

    /**
     * Skor kecocokan 0 - 100 (Tahap 2).
     *
     * @param  array<int, string>  $focusPosKeys
     * @param  array<string, int>  $weights
     * @return array<string, mixed>
     */
    private function scorePackage(
        Package $package,
        int $budget,
        string $venueType,
        int $guestCount,
        array $focusPosKeys,
        ?string $city,
        array $weights,
        array $config
    ): array {
        [$capacityMin, $capacityMax] = $this->capacityRange($package);

        $ratio = $budget > 0 ? $package->base_price / $budget : 0;
        $priceScore = $ratio >= $config['ideal_price_ratio_min']
            ? (float) $weights['price']
            : (float) $weights['price'] * ($ratio / $config['ideal_price_ratio_min']);

        if ($capacityMin === $capacityMax) {
            $capacityScore = (float) $weights['capacity'];
        } else {
            $position = ($guestCount - $capacityMin) / ($capacityMax - $capacityMin);
            $capacityScore = $weights['capacity'] - 10 * abs($position - 0.5) * 2;
        }
        $capacityScore = max(0, min((float) $weights['capacity'], (float) $capacityScore));

        $isBothVenue = in_array($package->venue_type, ['both', 'hybrid'], true);
        $venueScore = (float) ($package->venue_type === $venueType
            ? $config['venue_type_scores']['exact']
            : ($isBothVenue ? $config['venue_type_scores']['both'] : 0));

        $reviewCount = (int) ($package->vendor->review_count ?? 0);
        if ($reviewCount >= $config['rating']['min_reviews']) {
            $rating = min((float) $config['rating']['max_rating'], (float) ($package->vendor->rating ?? 0));
            $ratingScore = $weights['rating'] * $rating / $config['rating']['max_rating'];
        } else {
            $ratingScore = (float) $config['rating']['neutral_score'];
        }

        $focusScore = (float) $weights['focus'];
        if ($focusPosKeys !== []) {
            $ownedPosKeys = $package->costBreakdowns
                ->map(fn ($item) => $item->pos_key ?: CostPos::LAINNYA->value)
                ->unique();
            $owned = collect($focusPosKeys)->intersect($ownedPosKeys)->count();
            $focusScore = $weights['focus'] * ($owned / count($focusPosKeys));
        }

        $total = $priceScore + $capacityScore + $venueScore + $ratingScore + $focusScore;
        $cityMatch = $this->isCityMatch($package, $city);

        return [
            'package' => $package,
            'score' => (int) round(max(0, min(100, $total))),
            'reason' => $this->reason($package, $budget, $guestCount, $cityMatch, $city),
            'city_match' => $cityMatch,
        ];
    }

    /**
     * Skor paket "mendekati" ketika tidak ada yang lolos.
     */
    private function nearMisses(
        int $budget,
        string $venueType,
        int $guestCount,
        array $focusPosKeys,
        ?string $city,
        array $weights,
        array $config
    ): Collection {
        $toleranceRatio = (float) $config['near_miss']['capacity_tolerance_ratio'];

        $packages = Package::catalogVisible()
            ->with(['vendor', 'images', 'costBreakdowns'])
            ->where(function ($query) use ($venueType) {
                $query->where('venue_type', $venueType)
                    ->orWhereIn('venue_type', ['both', 'hybrid']);
            })
            ->where('base_price', '<=', (int) floor($budget * $config['near_miss']['budget_ceiling_ratio']))
            ->get()
            ->filter(function (Package $package) use ($guestCount, $toleranceRatio) {
                [$min, $max] = $this->capacityRange($package);
                $tolerance = max(1, (int) round(($max - $min) * $toleranceRatio));

                return $guestCount >= ($min - $tolerance) && $guestCount <= ($max + $tolerance);
            });

        return $packages
            ->map(function (Package $package) use ($budget, $venueType, $guestCount, $focusPosKeys, $city, $weights, $config) {
                $row = $this->scorePackage($package, $budget, $venueType, $guestCount, $focusPosKeys, $city, $weights, $config);
                $row['reason'] = $this->nearMissReason($package, $budget, $guestCount);

                return $row;
            })
            ->sortByDesc('score')
            ->take($config['near_miss']['max_cards'])
            ->values();
    }

    /**
     * Saran saat tidak ada paket yang pas.
     *
     * @return array<int, string>
     */
    private function suggestions(int $budget, string $venueType, int $guestCount, ?int $cheapest): array
    {
        $suggestions = [];

        if ($cheapest !== null && $cheapest > $budget) {
            $suggestions[] = 'Naikkan budget hingga sekitar Rp '
                . number_format($cheapest, 0, ',', '.')
                . ' (paket termurah yang cocok tipe dan kapasitas).';
        } elseif ($cheapest !== null) {
            $suggestions[] = 'Paket termurah yang cocok tipe dan kapasitas mulai Rp '
                . number_format($cheapest, 0, ',', '.')
                . '. Sesuaikan budget atau fokus dana Anda.';
        } else {
            $suggestions[] = 'Belum ada paket dengan tipe dan kapasitas tersebut. Kurangi jumlah tamu atau ubah tipe tempat.';
        }

        $otherType = $venueType === 'indoor' ? 'outdoor' : 'indoor';
        $suggestions[] = 'Coba tipe tempat ' . ($otherType === 'indoor' ? 'Indoor' : 'Outdoor') . '.';

        $suggestions[] = 'Kurangi jumlah tamu agar lebih banyak paket masuk rentang kapasitas.';

        return $suggestions;
    }

    private function cheapestMatchingPrice(string $venueType, int $guestCount): ?int
    {
        $price = $this->eligibleQuery(PHP_INT_MAX, $venueType, $guestCount)->min('base_price');

        return $price !== null ? (int) $price : null;
    }

    /**
     * @return array{0:int,1:int}
     */
    private function capacityRange(Package $package): array
    {
        $max = (int) ($package->capacity_max ?: $package->guest_capacity);
        $min = (int) ($package->capacity_min ?: 1);

        if ($max < $min) {
            $max = $min;
        }

        return [$min, $max];
    }

    private function reason(Package $package, int $budget, int $guestCount, bool $cityMatch, ?string $city): string
    {
        $parts = [
            "Muat {$guestCount} tamu",
            $this->venueLabel($package->venue_type),
        ];

        if ($package->base_price <= $budget) {
            $parts[] = 'Di bawah budget';
        }

        if ($cityMatch && $city) {
            $parts[] = $city;
        }

        return implode(' - ', $parts);
    }

    private function nearMissReason(Package $package, int $budget, int $guestCount): string
    {
        [$min, $max] = $this->capacityRange($package);

        if ($package->base_price > $budget) {
            return 'Sedikit di atas budget (Rp ' . number_format($package->base_price, 0, ',', '.') . ')';
        }

        if ($guestCount > $max) {
            return 'Kapasitas sedikit kurang';
        }

        if ($guestCount < $min) {
            return 'Kapasitas sedikit berlebih';
        }

        return 'Hampir cocok dengan kriteria';
    }

    private function venueLabel(string $venueType): string
    {
        return match ($venueType) {
            'indoor' => 'Indoor',
            'outdoor' => 'Outdoor',
            'both', 'hybrid' => 'Indoor & Outdoor',
            default => ucfirst($venueType),
        };
    }

    private function normalizeCity(?string $city): ?string
    {
        $city = trim((string) $city);

        return $city === '' ? null : $city;
    }

    private function isCityMatch(Package $package, ?string $city): bool
    {
        if (!$city || !$package->location) {
            return false;
        }

        return Str::contains(Str::lower($package->location), Str::lower($city));
    }

    /**
     * Urutan murni skor; kota (bila dipilih) hanya didahulukan.
     */
    private function scoreComparator(): callable
    {
        return function (array $a, array $b) {
            if ($a['city_match'] !== $b['city_match']) {
                return $a['city_match'] ? -1 : 1;
            }

            if ($a['score'] !== $b['score']) {
                return $b['score'] <=> $a['score'];
            }

            $ratingA = (float) ($a['package']->vendor->rating ?? 0);
            $ratingB = (float) ($b['package']->vendor->rating ?? 0);
            if ($ratingA !== $ratingB) {
                return $ratingB <=> $ratingA;
            }

            return $a['package']->base_price <=> $b['package']->base_price;
        };
    }
}
