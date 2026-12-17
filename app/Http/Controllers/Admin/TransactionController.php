<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Transaction;
use Illuminate\Http\Request;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function index(Request $request): View
    {
        $query = Transaction::with(['payments', 'user'])
            ->latest('tanggal_transaksi')
            ->latest();

        if ($request->filled('cari')) {
            $cari = $request->string('cari');
            $query->where(fn ($q) => $q
                ->where('kode_transaksi', 'like', "%{$cari}%")
                ->orWhere('nama_pelanggan', 'like', "%{$cari}%"));
        }

        if ($request->filled('kondisi')) {
            $query->where('status_pembayaran', $request->string('kondisi'));
        }

        if ($request->filled('metode')) {
            $query->whereHas('payments', fn ($q) => $q->where('metode', $request->string('metode')));
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_transaksi', $request->string('tanggal'));
        }

        return view('admin.transactions.index', [
            'transactions' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'payments.user', 'conclusion']);

        return view('admin.transactions.show', compact('transaction'));
    }
}
