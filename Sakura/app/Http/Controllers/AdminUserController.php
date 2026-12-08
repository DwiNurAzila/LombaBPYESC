<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;

class AdminUserController extends Controller
{
    public function index()
    {
        $users = User::with('vendorProfile')->latest()->get();

        return view('admin.users.index', compact('users'));
    }

    public function toggleStatus(Request $request, User $user)
    {
        if ($user->id === $request->user()->id) {
            return back()->with('error', 'Anda tidak dapat menonaktifkan akun Anda sendiri.');
        }

        $newStatus = $user->isSuspended() ? 'active' : 'suspended';
        $user->update(['status' => $newStatus]);

        return back()->with('success', "Status akun {$user->email} diubah menjadi {$newStatus}.");
    }
}
