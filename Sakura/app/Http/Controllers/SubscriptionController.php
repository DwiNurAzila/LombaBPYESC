<?php

namespace App\Http\Controllers;

use App\Models\Plan;
use App\Models\PlatformPayment;
use App\Models\Subscription;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class SubscriptionController extends Controller
{
    public function index()
    {
        $user = auth()->user();
        $role = $user->isVendor() ? 'vendor' : 'pelanggan';

        $plans = Plan::where('is_active', true)->where('target_role', $role)->orderBy('price')->get();
        $activeSubscription = $user->activeSubscription();
        $subscriptions = $user->subscriptions()->with(['plan', 'platformPayments'])->get();

        return view('subscriptions.index', compact('plans', 'activeSubscription', 'subscriptions'));
    }

    public function subscribe(Request $request, Plan $plan)
    {
        $user = auth()->user();
        $expectedRole = $user->isVendor() ? 'vendor' : 'pelanggan';
        if ($plan->target_role !== $expectedRole) {
            abort(403);
        }

        if ($plan->price > 0) {
            $request->validate([
                'proof' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
            ]);
        }

        DB::transaction(function () use ($request, $user, $plan) {
            $isFree = $plan->price === 0;

            if ($isFree) {
                Subscription::where('user_id', $user->id)->where('status', 'active')->update(['status' => 'expired']);
            }

            $subscription = Subscription::create([
                'user_id' => $user->id,
                'plan_id' => $plan->id,
                'status' => $isFree ? 'active' : 'pending',
                'starts_at' => $isFree ? now() : null,
                'ends_at' => $isFree ? now()->addMonth() : null,
            ]);

            if (!$isFree && $request->hasFile('proof')) {
                $file = $request->file('proof');
                $ext = strtolower($file->getClientOriginalExtension() ?: 'jpg');
                $path = $file->storeAs("platform_payments/{$user->id}", Str::uuid()->toString() . '.' . $ext, 'local');

                PlatformPayment::create([
                    'user_id' => $user->id,
                    'subscription_id' => $subscription->id,
                    'amount' => $plan->price,
                    'proof_path' => $path,
                    'status' => 'pending',
                ]);
            }
        });

        return back()->with('success', $plan->price === 0 ? 'Paket aktif.' : 'Pengajuan paket berbayar terkirim dan menunggu verifikasi Admin.');
    }

    public function adminIndex()
    {
        $payments = PlatformPayment::with(['user', 'subscription.plan'])->latest()->get();

        return view('admin.subscriptions.index', compact('payments'));
    }

    public function verifyPayment(Request $request, PlatformPayment $platformPayment)
    {
        $validated = $request->validate([
            'decision' => 'required|in:verified,rejected',
        ]);

        DB::transaction(function () use ($platformPayment, $validated) {
            $platformPayment->update(['status' => $validated['decision']]);

            if ($validated['decision'] === 'verified') {
                Subscription::where('user_id', $platformPayment->user_id)
                    ->where('status', 'active')
                    ->update(['status' => 'expired']);

                $platformPayment->subscription->update([
                    'status' => 'active',
                    'starts_at' => now(),
                    'ends_at' => now()->addMonth(),
                ]);
            } else {
                $platformPayment->subscription->update(['status' => 'cancelled']);
            }
        });

        return back()->with('success', 'Pembayaran langganan telah diproses.');
    }
}
