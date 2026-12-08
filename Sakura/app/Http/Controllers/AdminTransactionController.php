<?php

namespace App\Http\Controllers;

use App\Models\Booking;

class AdminTransactionController extends Controller
{
    public function index()
    {
        $bookings = Booking::with(['user', 'package.vendor'])->latest()->get();

        return view('admin.transactions.index', compact('bookings'));
    }
}
