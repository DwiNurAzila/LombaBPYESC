<?php

namespace App\Services;

use App\Models\Package;

class PackageComparatorService
{
    /**
     * Membandingkan 2 paket secara rule-based (tanpa AI).
     *
     * @param  array{budget?: int|null, guest_count?: int|null, venue_type?: string|null}  $needs
     * @return array<string, mixed>
     */
    public static function compare(Package $packageA, Package $packageB, array $needs = []): array
    {
        $packageA->loadMissing(['vendor', 'facilities', 'timelines']);
        $packageB->loadMissing(['vendor', 'facilities', 'timelines']);

        $analyze = function (Package $pkg, Package $other) use ($needs): array {
            $pros = [];
            $cons = [];

            if ($pkg->base_price < $other->base_price) {
                $pros[] = 'Harga mulai lebih terjangkau (Rp ' . number_format($pkg->base_price, 0, ',', '.') . ')';
            } elseif ($pkg->base_price > $other->base_price) {
                $cons[] = 'Harga mulai lebih tinggi dibanding pembanding';
            }

            if ($pkg->guest_capacity > $other->guest_capacity) {
                $pros[] = "Kapasitas tamu lebih besar ({$pkg->guest_capacity} tamu)";
            } elseif ($pkg->guest_capacity < $other->guest_capacity) {
                $cons[] = "Kapasitas tamu lebih kecil ({$pkg->guest_capacity} tamu)";
            }

            $rating = (float) ($pkg->vendor->rating ?? 0);
            $otherRating = (float) ($other->vendor->rating ?? 0);
            if ($rating > $otherRating) {
                $pros[] = "Rating vendor lebih tinggi (★ {$rating})";
            } elseif ($rating < $otherRating) {
                $cons[] = "Rating vendor lebih rendah (★ {$rating})";
            }

            $facilitiesCount = ($pkg->has_catering ? 1 : 0) + ($pkg->has_decoration ? 1 : 0) + ($pkg->has_documentation ? 1 : 0) + $pkg->facilities->count();
            $otherFacilitiesCount = ($other->has_catering ? 1 : 0) + ($other->has_decoration ? 1 : 0) + ($other->has_documentation ? 1 : 0) + $other->facilities->count();

            if ($facilitiesCount > $otherFacilitiesCount) {
                $pros[] = "Jumlah fasilitas lebih lengkap ({$facilitiesCount} item)";
            } elseif ($facilitiesCount < $otherFacilitiesCount) {
                $cons[] = "Jumlah fasilitas lebih sedikit ({$facilitiesCount} item)";
            }

            foreach (['has_catering' => 'Katering', 'has_decoration' => 'Dekorasi', 'has_documentation' => 'Dokumentasi'] as $field => $label) {
                if ($pkg->{$field}) {
                    $pros[] = "Sudah termasuk {$label}";
                } else {
                    $cons[] = "Tidak termasuk {$label} (exclude)";
                }
            }

            $score = 0;
            $reasons = [];
            $hasNeeds = !empty($needs['budget']) || !empty($needs['guest_count']) || !empty($needs['venue_type']);

            if (!empty($needs['budget'])) {
                if ($pkg->base_price <= (int) $needs['budget']) {
                    $score++;
                    $reasons[] = '+1 Harga sesuai budget';
                }
            }
            if (!empty($needs['guest_count'])) {
                if ((int) $needs['guest_count'] <= $pkg->guest_capacity) {
                    $score++;
                    $reasons[] = '+1 Kapasitas mencukupi jumlah tamu';
                }
            }
            if (!empty($needs['venue_type'])) {
                if ($pkg->venue_type === $needs['venue_type'] || $pkg->venue_type === 'hybrid') {
                    $score++;
                    $reasons[] = '+1 Tipe tempat sesuai';
                }
            }
            if ($hasNeeds && $rating >= 4.0) {
                $score++;
                $reasons[] = '+1 Rating vendor ≥ 4.0';
            }

            return [
                'package' => $pkg,
                'pros' => $pros,
                'cons' => $cons,
                'score' => $score,
                'score_reasons' => $reasons,
                'has_needs' => $hasNeeds,
            ];
        };

        $analysisA = $analyze($packageA, $packageB);
        $analysisB = $analyze($packageB, $packageA);

        $recommendedId = null;
        if ($analysisA['has_needs'] || $analysisB['has_needs']) {
            if ($analysisA['score'] > $analysisB['score']) {
                $recommendedId = $packageA->id;
            } elseif ($analysisB['score'] > $analysisA['score']) {
                $recommendedId = $packageB->id;
            } else {
                $recommendedId = $packageA->base_price <= $packageB->base_price ? $packageA->id : $packageB->id;
            }
        }

        return [
            'a' => $analysisA,
            'b' => $analysisB,
            'recommended_id' => $recommendedId,
        ];
    }
}
