<?php

namespace App\Http\Controllers;

use App\Enums\TransactionStatus;
use App\Models\Transaction;
use Illuminate\Http\Request;

class AdminTransactionController extends Controller
{
    public function index(Request $request)
    {
        $filter = $request->query('filter', 'all');

        $query = Transaction::with([
            'user',
            'vendorProfile',
            'package',
            'payments.schedule',
            'latestQuote',
        ]);

        if ($filter === 'active') {
            $query->whereNotIn('status', [
                TransactionStatus::COMPLETED->value,
                TransactionStatus::CANCELLED->value,
                TransactionStatus::EXPIRED->value,
            ]);
        } elseif ($filter === 'history') {
            $query->whereIn('status', [
                TransactionStatus::COMPLETED->value,
                TransactionStatus::CANCELLED->value,
                TransactionStatus::EXPIRED->value,
            ]);
        }

        $transactions = $query->latest()->get();

        $counts = [
            'all' => Transaction::count(),
            'active' => Transaction::whereNotIn('status', [
                TransactionStatus::COMPLETED->value,
                TransactionStatus::CANCELLED->value,
                TransactionStatus::EXPIRED->value,
            ])->count(),
            'history' => Transaction::whereIn('status', [
                TransactionStatus::COMPLETED->value,
                TransactionStatus::CANCELLED->value,
                TransactionStatus::EXPIRED->value,
            ])->count(),
        ];

        return view('admin.transactions.index', compact('transactions', 'filter', 'counts'));
    }

    public function history()
    {
        $transactions = Transaction::whereIn('status', [
            TransactionStatus::COMPLETED->value,
            TransactionStatus::CANCELLED->value,
            TransactionStatus::EXPIRED->value,
        ])->with(['user', 'vendorProfile', 'package', 'payments', 'review'])->latest()->get();

        return view('admin.transactions.history', compact('transactions'));
    }

    public function show(Transaction $transaction)
    {
        $transaction->load([
            'user',
            'vendorProfile',
            'package',
            'consultation',
            'quotes.items',
            'paymentSchedules.payments',
            'orderSchedule',
            'documentations',
            'review',
        ]);

        return view('admin.transactions.show', compact('transaction'));
    }
}
