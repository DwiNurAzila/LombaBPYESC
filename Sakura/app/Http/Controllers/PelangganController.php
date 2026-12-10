<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Enums\VendorVerificationStatus;
use App\Models\Booking;
use App\Models\Cancellation;
use App\Models\Consultation;
use App\Models\Contract;
use App\Models\Inspiration;
use App\Models\Invoice;
use App\Models\Package;
use App\Models\PackageCategory;
use App\Models\Payment;
use App\Models\PaymentSchedule;
use App\Models\Review;
use App\Models\SystemSetting;
use App\Models\Transaction;
use App\Models\TransactionQuote;
use App\Models\VendorAvailability;
use App\Models\VendorProfile;
use App\Services\AuditService;
use App\Services\NotificationService;
use App\Services\PackageComparatorService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Str;

class PelangganController extends Controller
{
    public function katalog(Request $request)
    {
        $baseQuery = Package::catalogVisible();

        $totalCatalogPackages = (clone $baseQuery)->count();
        $totalVerifiedVendors = VendorProfile::where('verification_status', VendorVerificationStatus::APPROVED->value)->count();
        $locationCounts = (clone $baseQuery)
            ->selectRaw('location, COUNT(*) as total')
            ->whereNotNull('location')
            ->groupBy('location')
            ->orderByDesc('total')
            ->pluck('total', 'location');

        $query = Package::catalogVisible()
            ->with(['vendor', 'category', 'images', 'galleries', 'facilities']);

        if ($request->filled('q')) {
            $term = $request->string('q')->trim()->toString();
            $query->where(function ($q) use ($term) {
                $q->where('name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('location', 'like', "%{$term}%")
                    ->orWhereHas('vendor', fn ($vq) => $vq->where('brand_name', 'like', "%{$term}%"));
            });
        }

        // Single location (backward compatible) or multiple locations[]
        $selectedLocations = array_values(array_filter((array) $request->input('locations', [])));
        if ($request->filled('location')) {
            $selectedLocations[] = $request->string('location')->trim()->toString();
        }
        $selectedLocations = array_values(array_unique($selectedLocations));
        if (!empty($selectedLocations)) {
            $query->where(function ($q) use ($selectedLocations) {
                foreach ($selectedLocations as $loc) {
                    $q->orWhere('location', 'like', "%{$loc}%");
                }
            });
        }

        // Single venue_type (backward compatible) or venue_types[]
        $selectedVenueTypes = array_values(array_intersect(
            (array) $request->input('venue_types', []),
            ['indoor', 'outdoor', 'hybrid']
        ));
        if ($request->filled('venue_type') && in_array($request->venue_type, ['indoor', 'outdoor', 'hybrid'], true)) {
            $selectedVenueTypes[] = $request->venue_type;
        }
        $selectedVenueTypes = array_values(array_unique($selectedVenueTypes));
        if (!empty($selectedVenueTypes)) {
            $query->whereIn('venue_type', $selectedVenueTypes);
        }

        // Single category (backward compatible) or categories[]
        $selectedCategories = array_values(array_filter(array_map('intval', (array) $request->input('categories', []))));
        if ($request->filled('category') && is_numeric($request->category)) {
            $selectedCategories[] = (int) $request->category;
        }
        $selectedCategories = array_values(array_unique($selectedCategories));
        if (!empty($selectedCategories)) {
            $query->whereIn('package_category_id', $selectedCategories);
        }

        if ($request->filled('min_price') && is_numeric($request->min_price)) {
            $query->where('base_price', '>=', (int) $request->min_price);
        }

        if ($request->filled('max_price') && is_numeric($request->max_price)) {
            $query->where('base_price', '<=', (int) $request->max_price);
        }

        if ($request->filled('capacity_tier')) {
            match ($request->capacity_tier) {
                'intimate' => $query->where('guest_capacity', '<', 200),
                'medium' => $query->whereBetween('guest_capacity', [200, 500]),
                'grand' => $query->where('guest_capacity', '>', 500),
                default => null,
            };
        }

        if ($request->filled('min_rating') && is_numeric($request->min_rating)) {
            $minRating = (float) $request->min_rating;
            $query->whereHas('vendor', fn ($vq) => $vq->where('rating', '>=', $minRating));
        }

        if ($request->boolean('has_catering')) {
            $query->where('has_catering', true);
        }
        if ($request->boolean('has_decoration')) {
            $query->where('has_decoration', true);
        }
        if ($request->boolean('has_documentation')) {
            $query->where('has_documentation', true);
        }

        match ($request->input('sort')) {
            'price_asc' => $query->orderBy('base_price'),
            'price_desc' => $query->orderByDesc('base_price'),
            'capacity_desc' => $query->orderByDesc('guest_capacity'),
            default => $query->orderByDesc(
                VendorProfile::select('rating')
                    ->whereColumn('vendor_profiles.id', 'packages.vendor_id')
                    ->limit(1)
            )->latest('packages.id'),
        };

        $packages = $query->paginate(12)->withQueryString();
        $categories = PackageCategory::orderBy('name')->get();
        $locations = $locationCounts->keys()->values();

        return view('pelanggan.katalog', compact(
            'packages',
            'categories',
            'locations',
            'locationCounts',
            'totalCatalogPackages',
            'totalVerifiedVendors',
            'selectedLocations',
            'selectedVenueTypes',
            'selectedCategories'
        ));
    }

    public function showPackage(Package $package)
    {
        if ($package->status !== 'active' || $package->is_taken_down || !$package->vendor?->isApproved()) {
            abort(404);
        }

        VendorAvailability::expireHeld();

        $package->load([
            'vendor.reviews' => fn ($q) => $q->where('is_hidden', false)->with('user'),
            'category',
            'images',
            'galleries',
            'facilities',
            'costBreakdowns',
            'timelines',
        ]);

        $unavailableDates = VendorAvailability::where('vendor_profile_id', $package->vendor_id)
            ->whereDate('date', '>=', now()->toDateString())
            ->orderBy('date')
            ->get();

        return view('pelanggan.package-detail', compact('package', 'unavailableDates'));
    }

    public function vendors(Request $request)
    {
        $approvedBase = VendorProfile::where('verification_status', VendorVerificationStatus::APPROVED->value);
        $totalApprovedVendors = (clone $approvedBase)->count();

        $cityOptions = Package::catalogVisible()
            ->whereNotNull('location')
            ->distinct()
            ->pluck('location')
            ->filter()
            ->sort()
            ->values();

        $query = VendorProfile::where('verification_status', VendorVerificationStatus::APPROVED->value)
            ->withCount([
                'packages' => fn ($q) => $q->where('status', 'active')->where('is_taken_down', false),
                'portfolios' => fn ($q) => $q->where('status', 'visible'),
            ])
            ->withMin([
                'packages as min_package_price' => fn ($q) => $q->where('status', 'active')->where('is_taken_down', false),
            ], 'base_price')
            ->with([
                'packages' => fn ($q) => $q->where('status', 'active')
                    ->where('is_taken_down', false)
                    ->with(['images', 'category'])
                    ->orderBy('base_price'),
                'portfolios' => fn ($q) => $q->where('status', 'visible')->with('images'),
            ]);

        if ($request->filled('q')) {
            $term = $request->string('q')->trim()->toString();
            $query->where(function ($q) use ($term) {
                $q->where('brand_name', 'like', "%{$term}%")
                    ->orWhere('description', 'like', "%{$term}%")
                    ->orWhere('address', 'like', "%{$term}%");
            });
        }

        if ($request->filled('city')) {
            $city = $request->string('city')->trim()->toString();
            $query->where(function ($q) use ($city) {
                $q->where('address', 'like', "%{$city}%")
                    ->orWhereHas('portfolios', fn ($pq) => $pq->where('status', 'visible')->where('city', 'like', "%{$city}%"))
                    ->orWhereHas('packages', fn ($pk) => $pk->where('status', 'active')->where('is_taken_down', false)->where('location', 'like', "%{$city}%"));
            });
        }

        if ($request->filled('concept') && in_array($request->concept, ['indoor', 'outdoor', 'hybrid'], true)) {
            $concept = $request->concept;
            $query->whereHas('packages', fn ($pk) => $pk->where('status', 'active')->where('is_taken_down', false)->where('venue_type', $concept));
        }

        if ($request->filled('budget')) {
            match ($request->budget) {
                'under_40' => $query->whereHas('packages', fn ($pk) => $pk->where('status', 'active')->where('is_taken_down', false)->where('base_price', '<', 40000000)),
                '40_70' => $query->whereHas('packages', fn ($pk) => $pk->where('status', 'active')->where('is_taken_down', false)->whereBetween('base_price', [40000000, 70000000])),
                'above_70' => $query->whereHas('packages', fn ($pk) => $pk->where('status', 'active')->where('is_taken_down', false)->where('base_price', '>', 70000000)),
                default => null,
            };
        }

        match ($request->input('sort')) {
            'rating' => $query->orderByDesc('rating')->orderByDesc('review_count'),
            'packages_desc' => $query->orderByDesc('packages_count')->orderByDesc('rating'),
            'price_asc' => $query->orderByRaw('COALESCE(min_package_price, 999999999999) ASC'),
            default => $query->orderByDesc('rating')->orderByDesc('packages_count')->orderByDesc('review_count'),
        };

        $vendors = $query->paginate(6)->withQueryString();
        $featuredVendor = $vendors->onFirstPage() ? $vendors->first() : null;

        return view('pelanggan.vendors', compact('vendors', 'featuredVendor', 'totalApprovedVendors', 'cityOptions'));
    }

    public function showVendor(VendorProfile $vendor)
    {
        if (!$vendor->isApproved()) {
            abort(404);
        }

        $vendor->load([
            'portfolios' => fn ($q) => $q->where('status', 'visible')->with(['images', 'package']),
            'packages' => fn ($q) => $q->where('status', 'active')->where('is_taken_down', false)->with(['images', 'galleries']),
            'reviews' => fn ($q) => $q->where('is_hidden', false)->with('user'),
        ]);

        return view('pelanggan.vendor-detail', compact('vendor'));
    }

    public function kalkulator()
    {
        return view('pelanggan.kalkulator');
    }

    public function pembanding(Request $request)
    {
        $allPackages = Package::catalogVisible()
            ->with(['vendor', 'facilities', 'timelines'])
            ->latest()
            ->get();

        $packageA = $request->filled('package_a')
            ? $allPackages->firstWhere('id', (int) $request->package_a)
            : $allPackages->get(0);
        $packageB = $request->filled('package_b')
            ? $allPackages->firstWhere('id', (int) $request->package_b)
            : $allPackages->get(1);

        $needs = [
            'budget' => $request->filled('budget') ? (int) $request->budget : null,
            'guest_count' => $request->filled('guest_count') ? (int) $request->guest_count : null,
            'venue_type' => $request->filled('venue_type') ? $request->string('venue_type')->toString() : null,
        ];

        $comparison = ($packageA && $packageB)
            ? PackageComparatorService::compare($packageA, $packageB, $needs)
            : null;

        return view('pelanggan.pembanding', [
            'allPackages' => $allPackages,
            'packages' => $allPackages->take(3),
            'packageA' => $packageA,
            'packageB' => $packageB,
            'needs' => $needs,
            'comparison' => $comparison,
        ]);
    }

    public function tentang()
    {
        $approvedVendors = VendorProfile::where('verification_status', VendorVerificationStatus::APPROVED->value);

        $stats = [
            'verified_vendors' => (clone $approvedVendors)->count(),
            'catalog_packages' => Package::catalogVisible()->count(),
            'categories' => PackageCategory::count(),
            'inspirations' => Inspiration::count(),
            'reviews' => (int) (clone $approvedVendors)->sum('review_count'),
            'average_rating' => round((float) (clone $approvedVendors)->avg('rating'), 1),
            'min_price' => (int) Package::catalogVisible()->min('base_price'),
            'max_price' => (int) Package::catalogVisible()->max('base_price'),
        ];

        $locations = Package::catalogVisible()
            ->whereNotNull('location')
            ->selectRaw('location, COUNT(*) as total')
            ->groupBy('location')
            ->orderByDesc('total')
            ->orderBy('location')
            ->get();

        $stats['locations'] = $locations->count();

        $categories = PackageCategory::query()
            ->withCount(['packages' => fn ($q) => $q->where('status', 'active')
                ->where('is_taken_down', false)
                ->whereHas('vendor', fn ($v) => $v->where('verification_status', VendorVerificationStatus::APPROVED->value))])
            ->withMin(['packages' => fn ($q) => $q->where('status', 'active')
                ->where('is_taken_down', false)
                ->whereHas('vendor', fn ($v) => $v->where('verification_status', VendorVerificationStatus::APPROVED->value))], 'base_price')
            ->orderByDesc('packages_count')
            ->get();

        $serviceCoverage = [
            'catering' => Package::catalogVisible()->where('has_catering', true)->count(),
            'decoration' => Package::catalogVisible()->where('has_decoration', true)->count(),
            'documentation' => Package::catalogVisible()->where('has_documentation', true)->count(),
        ];

        return view('pelanggan.tentang', compact('stats', 'locations', 'categories', 'serviceCoverage'));
    }

    public function konsultasi()
    {
        Consultation::expireOverdue();

        $consultations = Consultation::where('user_id', auth()->id())
            ->with(['vendorProfile', 'package', 'transaction'])
            ->latest()
            ->get();

        return view('pelanggan.konsultasi', compact('consultations'));
    }

    public function storeConsultation(Request $request, Package $package)
    {
        if ($package->status !== 'active' || $package->is_taken_down || !$package->vendor?->isApproved()) {
            abort(404);
        }

        $validated = $request->validate([
            'event_date' => 'required|date|after_or_equal:today',
            'initial_message' => 'required|string|max:2000',
        ]);

        $responseHours = (int) SystemSetting::getValue('vendor_response_hours', 48);

        $consultation = DB::transaction(function () use ($package, $validated, $responseHours) {
            $consultation = Consultation::create([
                'user_id' => auth()->id(),
                'vendor_profile_id' => $package->vendor_id,
                'package_id' => $package->id,
                'event_date' => $validated['event_date'],
                'initial_message' => $validated['initial_message'],
                'status' => 'pending',
                'expires_at' => now()->addHours($responseHours),
            ]);

            $consultation->messages()->create([
                'sender_id' => auth()->id(),
                'body' => $validated['initial_message'],
            ]);

            NotificationService::send(
                $package->vendor->user_id,
                'consultation_new',
                'Pengajuan Konsultasi Baru',
                auth()->user()->name . " mengajukan konsultasi untuk paket {$package->name} ({$consultation->event_date->format('d M Y')}).",
                route('vendor.consultations.show', $consultation)
            );

            return $consultation;
        });

        return redirect()->route('pelanggan.konsultasi.show', $consultation)
            ->with('success', 'Pengajuan konsultasi terkirim. Menunggu konfirmasi vendor (maksimal 2x24 jam).');
    }

    public function showConsultation(Consultation $consultation)
    {
        Consultation::expireOverdue();
        $consultation->refresh();

        Gate::authorize('view', $consultation);

        $consultation->load([
            'vendorProfile',
            'package',
            'messages.sender',
            'transaction.quotes.items',
        ]);

        return view('pelanggan.konsultasi-detail', compact('consultation'));
    }

    public function sendMessage(Request $request, Consultation $consultation)
    {
        Gate::authorize('view', $consultation);
        if (!auth()->user()->isPelanggan() || $consultation->user_id !== auth()->id()) {
            abort(403);
        }

        if (in_array($consultation->status, ['rejected', 'expired', 'cancelled'], true)) {
            return back()->with('error', 'Chat tidak tersedia untuk konsultasi ini.');
        }

        $validated = $request->validate([
            'body' => 'required|string|max:2000',
        ]);

        $consultation->messages()->create([
            'sender_id' => auth()->id(),
            'body' => $validated['body'],
        ]);

        return back()->with('success', 'Pesan terkirim.');
    }

    public function pesanan()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->whereNotIn('status', [
                TransactionStatus::COMPLETED->value,
                TransactionStatus::CANCELLED->value,
                TransactionStatus::EXPIRED->value,
            ])
            ->with(['vendorProfile', 'package', 'latestQuote', 'paymentSchedules'])
            ->latest()
            ->get();

        return view('pelanggan.pesanan', compact('transactions'));
    }

    public function riwayatPesanan()
    {
        $transactions = Transaction::where('user_id', auth()->id())
            ->whereIn('status', [
                TransactionStatus::COMPLETED->value,
                TransactionStatus::CANCELLED->value,
                TransactionStatus::EXPIRED->value,
            ])
            ->with(['vendorProfile', 'package', 'review'])
            ->latest()
            ->get();

        return view('pelanggan.riwayat', compact('transactions'));
    }

    public function showTransaction(Transaction $transaction)
    {
        Gate::authorize('actAsCustomer', $transaction);

        NotificationService::dispatchDueRemindersForUser(auth()->user());

        $graceDays = (int) SystemSetting::getValue('grace_period_days', 3);
        foreach ($transaction->paymentSchedules()->where('status', 'unpaid')->whereNotNull('due_date')->get() as $schedule) {
            if ($schedule->due_date->copy()->addDays($graceDays)->isPast()) {
                $schedule->update(['status' => 'overdue']);
            }
        }

        $transaction->load([
            'vendorProfile',
            'package',
            'consultation',
            'quotes.items',
            'quotes.cancellationRules',
            'paymentSchedules.payments',
            'invoices',
            'contract',
            'cancellations.refund',
            'rescheduleRequests',
            'disputes.evidences',
            'orderSchedule',
            'documentations',
            'review.reports',
        ]);

        return view('pelanggan.transaksi-detail', compact('transaction'));
    }

    public function approveQuote(Transaction $transaction, TransactionQuote $quote)
    {
        Gate::authorize('actAsCustomer', $transaction);

        if ($quote->transaction_id !== $transaction->id) {
            abort(404);
        }

        if ($transaction->hasApprovedQuote() || $quote->status !== 'submitted') {
            return back()->with('error', 'Rincian biaya ini tidak dapat disetujui lagi.');
        }

        DB::transaction(function () use ($transaction, $quote) {
            $quote->update([
                'status' => 'approved',
                'approved_at' => now(),
            ]);

            $dpPercent = $quote->dp_percentage ?: 30;
            $retentionPercent = (int) ($quote->retention_percentage ?: 0);
            $finalPercent = max(0, 100 - $dpPercent - $retentionPercent);

            $dpAmount = (int) round($quote->total_amount * $dpPercent / 100);
            $retentionAmount = $retentionPercent > 0 ? (int) round($quote->total_amount * $retentionPercent / 100) : 0;
            $finalAmount = max(0, (int) $quote->total_amount - $dpAmount - $retentionAmount);

            $transaction->paymentSchedules()->delete();

            $dpSchedule = $transaction->paymentSchedules()->create([
                'transaction_quote_id' => $quote->id,
                'term_name' => "DP ({$dpPercent}%)",
                'term_type' => 'dp',
                'amount' => $dpAmount,
                'due_date' => $quote->dp_due_date,
                'status' => 'unpaid',
                'sort_order' => 1,
            ]);

            $finalSchedule = $transaction->paymentSchedules()->create([
                'transaction_quote_id' => $quote->id,
                'term_name' => "Pelunasan ({$finalPercent}%)",
                'term_type' => 'final',
                'amount' => $finalAmount,
                'due_date' => $quote->final_due_date,
                'status' => 'unpaid',
                'sort_order' => 2,
            ]);

            $createdSchedules = [$dpSchedule, $finalSchedule];

            if ($retentionAmount > 0) {
                $createdSchedules[] = $transaction->paymentSchedules()->create([
                    'transaction_quote_id' => $quote->id,
                    'term_name' => "Retensi ({$retentionPercent}%)",
                    'term_type' => 'retention',
                    'amount' => $retentionAmount,
                    'due_date' => $quote->retention_due_date ?? $transaction->event_date->copy()->addDays(7),
                    'status' => 'unpaid',
                    'sort_order' => 3,
                ]);
            }

            foreach ($createdSchedules as $idx => $schedule) {
                Invoice::create([
                    'invoice_number' => 'INV-' . $transaction->transaction_code . '-' . ($idx + 1),
                    'transaction_id' => $transaction->id,
                    'payment_schedule_id' => $schedule->id,
                    'amount' => $schedule->amount,
                    'due_date' => $schedule->due_date,
                    'status' => 'unpaid',
                    'issued_at' => now(),
                ]);
            }

            $rulesSummary = $quote->cancellationRules->map(fn ($r) => "- >= {$r->days_before_event} hari: {$r->customer_refund_percentage}% refund ({$r->description})")->implode("\n");
            $itemsSummary = $quote->items->map(fn ($i) => "- {$i->item_name} ({$i->quantity}x): Rp " . number_format($i->subtotal, 0, ',', '.'))->implode("\n");

            Contract::updateOrCreate(
                ['transaction_id' => $transaction->id],
                [
                    'contract_number' => 'CTR-' . $transaction->transaction_code,
                    'transaction_quote_id' => $quote->id,
                    'terms_snapshot' => "Rincian Biaya v{$quote->version} (Total Rp " . number_format($quote->total_amount, 0, ',', '.') . "):\n{$itemsSummary}\n\nAturan Pembatalan:\n" . ($rulesSummary ?: '- Mengikuti kebijakan standar Sakura'),
                    'customer_signed_name' => auth()->user()->name,
                    'customer_signed_at' => now(),
                    'vendor_signed_name' => $transaction->vendorProfile->brand_name,
                    'vendor_signed_at' => $quote->created_at ?? now(),
                ]
            );

            $transaction->update([
                'status' => TransactionStatus::PENDING_PAYMENT,
                'total_amount' => $quote->total_amount,
            ]);

            AuditService::log('quote.approved', $quote, ['status' => 'submitted'], ['status' => 'approved']);

            NotificationService::send(
                $transaction->vendorProfile->user_id,
                'quote_approved',
                'Rincian Biaya Disetujui Pelanggan',
                "Pelanggan menyetujui rincian biaya v{$quote->version} untuk {$transaction->transaction_code}. Kontrak & invoice otomatis dibuat.",
                route('vendor.transactions.show', $transaction)
            );
        });

        return redirect()->route('pelanggan.transaksi.show', $transaction)
            ->with('success', 'Rincian biaya disetujui! Kontrak & invoice otomatis diterbitkan. Silakan bayar DP sesuai jadwal termin.');
    }

    public function requestRevision(Request $request, Transaction $transaction, TransactionQuote $quote)
    {
        Gate::authorize('actAsCustomer', $transaction);

        if ($quote->transaction_id !== $transaction->id) {
            abort(404);
        }

        if ($transaction->hasApprovedQuote() || $quote->status !== 'submitted') {
            return back()->with('error', 'Rincian biaya yang sudah disetujui tidak dapat direvisi.');
        }

        $validated = $request->validate([
            'customer_feedback' => 'nullable|string|max:1000',
            'item_comments' => 'nullable|array',
            'item_comments.*' => 'nullable|string|max:500',
        ]);

        $itemComments = array_filter($validated['item_comments'] ?? [], fn ($c) => trim((string) $c) !== '');
        if (trim((string) ($validated['customer_feedback'] ?? '')) === '' && empty($itemComments)) {
            return back()->withErrors(['customer_feedback' => 'Isi catatan revisi umum atau komentar pada salah satu item.']);
        }

        DB::transaction(function () use ($transaction, $quote, $validated) {
            foreach ($quote->items as $item) {
                $comment = trim((string) ($validated['item_comments'][$item->id] ?? ''));
                if ($comment !== '') {
                    $item->update(['customer_comment' => $comment]);
                }
            }

            $quote->update([
                'status' => 'revision_requested',
                'customer_feedback' => $validated['customer_feedback'] ?? null,
            ]);

            $transaction->update([
                'status' => TransactionStatus::PENDING_QUOTE,
            ]);

            AuditService::log('quote.revision_requested', $quote, ['status' => 'submitted'], ['status' => 'revision_requested']);

            NotificationService::send(
                $transaction->vendorProfile->user_id,
                'quote_revision_requested',
                'Permintaan Revisi Rincian Biaya',
                "Pelanggan meminta revisi rincian biaya {$transaction->transaction_code}.",
                route('vendor.transactions.show', $transaction)
            );
        });

        return redirect()->route('pelanggan.transaksi.show', $transaction)
            ->with('success', 'Permintaan revisi dikirim ke vendor.');
    }

    public function cancelTransaction(Request $request, Transaction $transaction)
    {
        Gate::authorize('actAsCustomer', $transaction);

        if (!$transaction->canBeCancelled()) {
            abort(403, 'Pesanan hanya dapat dibatalkan sebelum DP dibayar.');
        }

        $validated = $request->validate([
            'cancellation_reason' => 'nullable|string|max:500',
        ]);

        DB::transaction(function () use ($transaction, $validated) {
            $oldStatus = $transaction->status->value;
            $reason = $validated['cancellation_reason'] ?? 'Dibatalkan oleh pelanggan sebelum DP.';

            Cancellation::create([
                'transaction_id' => $transaction->id,
                'requested_by' => auth()->id(),
                'cancelled_by_role' => 'pelanggan',
                'reason' => $reason,
                'refund_amount' => 0,
                'status' => 'completed',
            ]);

            $transaction->update([
                'status' => TransactionStatus::CANCELLED,
                'cancellation_reason' => $reason,
                'cancelled_at' => now(),
            ]);

            VendorAvailability::where('transaction_id', $transaction->id)->delete();

            if ($transaction->consultation) {
                $transaction->consultation->update(['status' => 'cancelled']);
            }

            AuditService::log('transaction.cancelled', $transaction, ['status' => $oldStatus], ['status' => 'cancelled']);
        });

        return redirect()->route('pelanggan.riwayat')
            ->with('success', 'Transaksi berhasil dibatalkan.');
    }

    public function uploadPayment(Request $request, Transaction $transaction, PaymentSchedule $schedule)
    {
        Gate::authorize('actAsCustomer', $transaction);

        if ($schedule->transaction_id !== $transaction->id) {
            abort(404);
        }

        if (!$transaction->hasApprovedQuote()) {
            abort(403, 'Rincian biaya harus disetujui terlebih dahulu sebelum melakukan pembayaran.');
        }

        if (!in_array($schedule->status, ['unpaid', 'rejected', 'overdue'], true)) {
            return back()->with('error', 'Termin pembayaran ini sedang menunggu konfirmasi atau sudah lunas.');
        }

        $validated = $request->validate([
            'proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            'sender_bank_name' => 'required|string|max:100',
            'sender_account_name' => 'required|string|max:150',
        ]);

        $file = $request->file('proof');
        $ext = strtolower($file->getClientOriginalExtension() ?: $file->extension() ?: 'jpg');
        $path = $file->storeAs("payment_proofs/{$transaction->id}", Str::uuid()->toString() . '.' . $ext, 'local');

        DB::transaction(function () use ($transaction, $schedule, $validated, $path) {
            $payment = Payment::create([
                'transaction_id' => $transaction->id,
                'payment_schedule_id' => $schedule->id,
                'user_id' => auth()->id(),
                'amount' => $schedule->amount,
                'payment_method' => 'Transfer Bank',
                'sender_bank_name' => $validated['sender_bank_name'],
                'sender_account_name' => $validated['sender_account_name'],
                'proof_path' => $path,
                'status' => 'pending',
            ]);

            $schedule->update(['status' => 'waiting_confirmation']);

            AuditService::log('payment.uploaded', $payment, null, ['schedule_id' => $schedule->id, 'amount' => $schedule->amount]);

            NotificationService::send(
                $transaction->vendorProfile->user_id,
                'payment_uploaded',
                'Bukti Pembayaran Diunggah',
                auth()->user()->name . " mengunggah bukti {$schedule->term_name} untuk {$transaction->transaction_code}.",
                route('vendor.transactions.show', $transaction)
            );
        });

        return redirect()->route('pelanggan.transaksi.show', $transaction)
            ->with('success', "Bukti pembayaran {$schedule->term_name} berhasil diunggah. Menunggu konfirmasi vendor.");
    }

    public function storeReview(Request $request, Transaction $transaction)
    {
        Gate::authorize('actAsCustomer', $transaction);

        if (!$transaction->canReceiveReview()) {
            abort(403, 'Ulasan hanya dapat diberikan satu kali setelah transaksi selesai.');
        }

        if (SystemSetting::getValue('two_way_completion_required', '0') === '1' && !$transaction->orderSchedule?->customer_confirmed_done_at) {
            return back()->with('error', 'Konfirmasi acara selesai dari kedua pihak (vendor & pelanggan) diperlukan sebelum memberi ulasan.');
        }

        $validated = $request->validate([
            'rating' => 'required|integer|min:1|max:5',
            'comment' => 'required|string|max:1000',
        ]);

        DB::transaction(function () use ($transaction, $validated) {
            Review::create([
                'transaction_id' => $transaction->id,
                'user_id' => auth()->id(),
                'vendor_profile_id' => $transaction->vendor_profile_id,
                'rating' => (int) $validated['rating'],
                'comment' => $validated['comment'],
            ]);

            $transaction->vendorProfile->recalculateRating();
        });

        return redirect()->route('pelanggan.transaksi.show', $transaction)
            ->with('success', 'Terima kasih! Ulasan Anda telah dipublikasikan.');
    }

    public function showPesanan(Booking $booking)
    {
        Gate::authorize('view', $booking);
        $booking->load(['package.vendor']);

        return view('pelanggan.pesanan-detail', compact('booking'));
    }
}
