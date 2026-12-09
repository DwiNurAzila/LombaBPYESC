<?php

namespace App\Services;

use App\Models\Package;
use Illuminate\Support\Collection;

class PackageRecommender
{
    public function recommend(array $pref, int $limit = 5): Collection
    {
        $budget = (int) $pref['budget'];
        $guests = ! empty($pref['guest_count']) ? (int) $pref['guest_count'] : null;
        $focus  = $pref['focus'] ?? [];

        $packages = Package::catalogVisible()
            ->with('vendor')
            ->where('base_price', '<=', $budget)
            ->when($guests, fn ($q) => $q->where('guest_capacity', '>=', $guests))
            ->get();

        return $packages->map(function ($p) use ($pref, $budget, $guests, $focus) {
            $got = 0;
            $max = 0;

            // 1. Kecocokan harga (bobot 25): ideal jika memakai 70-100% budget
            $max += 25;
            $ratio = $p->base_price / $budget;
            $got += 25 * ($ratio >= 0.7 ? 1 : $ratio / 0.7);

            // 2. Kapasitas tamu (bobot 15): makin pas makin baik
            if ($guests) {
                $max += 15;
                $over = min(1, ($p->guest_capacity - $guests) / $guests);
                $got += 15 * (1 - 0.5 * $over);
            }

            // 3. Indoor/outdoor (bobot 10)
            if (! empty($pref['venue_type'])) {
                $max += 10;
                if ($p->venue_type === $pref['venue_type']) $got += 10;
            }

            // 4. Tema (bobot 10)
            if (! empty($pref['theme'])) {
                $max += 10;
                if ($p->theme === $pref['theme']) $got += 10;
            }

            // 5. Fokus dana (bobot 10 per bagian yang diprioritaskan)
            foreach ($focus as $f) {
                $max += 10;
                $ok = match ($f) {
                    'catering'      => (bool) $p->has_catering,
                    'decoration'    => (bool) $p->has_decoration,
                    'documentation' => (bool) $p->has_documentation,
                    // venue: paket dianggap kuat jika kapasitasnya memadai
                    'venue'         => $guests ? $p->guest_capacity >= $guests : true,
                    default         => false,
                };
                if ($ok) $got += 10;
            }

            $p->match_percent = round($got / $max * 100);
            return $p;
        })
        ->sortByDesc('match_percent')
        ->values()
        ->take($limit);
    }
}