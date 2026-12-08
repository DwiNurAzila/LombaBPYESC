<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;
use App\Models\Maintenance;

class CheckMaintenanceMode
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // 1. Admin selalu lolos dari maintenance
        if ($user && $user->role === 'admin') {
            return $next($request);
        }

        // 2. Cek apakah ada maintenance yang aktif
        $activeMaintenance = Maintenance::getActive();

        if ($activeMaintenance) {
            $target = $activeMaintenance->target;
            
            // Cek apakah user saat ini terdampak maintenance
            $isAffected = false;

            if ($target === 'all') {
                $isAffected = true;
            } elseif ($target === 'user') {
                // Jika target user, maka guest dan pengantin terdampak
                if (!$user || $user->role === 'pengantin') {
                    $isAffected = true;
                }
            } elseif ($target === 'vendor') {
                if ($user && $user->role === 'vendor') {
                    $isAffected = true;
                }
            }

            // Jika terdampak, tampilkan halaman maintenance
            if ($isAffected) {
                // Kecualikan route logout agar user tetap bisa keluar
                if ($request->routeIs('logout')) {
                    return $next($request);
                }

                return response()->view('maintenance', [
                    'reason' => $activeMaintenance->reason,
                    'estimated_end' => $activeMaintenance->estimated_end,
                ], 503);
            }
        }

        return $next($request);
    }
}