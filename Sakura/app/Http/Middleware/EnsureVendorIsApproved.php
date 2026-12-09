<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureVendorIsApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if (!$user || !$user->isVendor()) {
            abort(403, 'Akses khusus mitra vendor.');
        }

        $vendor = $user->vendorProfile()->first();

        if (!$vendor || !$vendor->isApproved()) {
            if ($request->expectsJson()) {
                abort(403, 'Perusahaan Anda belum disetujui admin.');
            }

            return redirect()->route('vendor.onboarding')
                ->with('error', 'Menu ini terkunci. Selesaikan Validasi Perusahaan dan tunggu persetujuan admin terlebih dahulu.');
        }

        return $next($request);
    }
}
