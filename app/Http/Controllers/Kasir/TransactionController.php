<?php

namespace App\Http\Controllers\Kasir;

use App\Http\Controllers\Controller;
use App\Models\Fact;
use App\Models\Rule;
use App\Models\Transaction;
use App\Services\ForwardChainingService;
use App\Services\WhatsappNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule as ValidationRule;
use Illuminate\View\View;

class TransactionController extends Controller
{
    public function __construct(
        private ForwardChainingService $forwardChaining,
        private WhatsappNotificationService $whatsapp,
    )
    {
    }

    public function index(Request $request): View
    {
        $query = Transaction::with(['payments', 'conclusion'])
            ->latest('tanggal_transaksi')
            ->latest();

        if ($request->filled('cari')) {
            $cari = $request->cari;
            $query->where(function ($q) use ($cari) {
                $q->where('kode_transaksi', 'like', "%{$cari}%")
                    ->orWhere('nama_pelanggan', 'like', "%{$cari}%");
            });
        }

        if ($request->filled('kondisi')) {
            $query->where('status_pembayaran', $request->kondisi);
        }

        if ($request->filled('metode')) {
            $query->whereHas('payments', fn ($q) => $q->where('metode', $request->metode));
        }

        if ($request->filled('tanggal')) {
            $query->whereDate('tanggal_transaksi', $request->tanggal);
        }

        return view('kasir.transactions.index', [
            'transactions' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function create(): View
    {
        return view('kasir.transactions.create');
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'nama_pelanggan' => ['required', 'string', 'max:150'],
            'no_whatsapp_pelanggan' => ['nullable', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string'],
            'total_transaksi' => ['required', 'numeric', 'min:0.01'],
            'metode' => ['nullable', ValidationRule::in(['tunai', 'transfer', 'qris'])],
            'jumlah_dibayar' => ['nullable', 'numeric', 'min:0'],
        ], [
            'nama_pelanggan.required' => 'Nama pelanggan wajib diisi.',
            'total_transaksi.required' => 'Total transaksi wajib diisi.',
        ]);

        $transaction = DB::transaction(function () use ($validated) {
            do {
                $kode = 'TRX-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
            } while (Transaction::where('kode_transaksi', $kode)->exists());

            $transaction = Transaction::create([
                'kode_transaksi' => $kode,
                'tanggal_transaksi' => $validated['tanggal_transaksi'],
                'nama_pelanggan' => $validated['nama_pelanggan'],
                'no_whatsapp_pelanggan' => $validated['no_whatsapp_pelanggan'] ?? null,
                'keterangan' => $validated['keterangan'] ?? null,
                'total_transaksi' => $validated['total_transaksi'],
                'user_id' => Auth::id(),
            ]);

            if (! empty($validated['metode']) && ($validated['jumlah_dibayar'] ?? 0) > 0) {
                $transaction->payments()->create([
                    'user_id' => Auth::id(),
                    'tanggal_pembayaran' => now(),
                    'metode' => $validated['metode'],
                    'jumlah_pembayaran' => $validated['jumlah_dibayar'],
                ]);
            }

            $this->forwardChaining->terapkan($transaction);

            return $transaction;
        });

        $this->whatsapp->kirimUntukTransaksi($transaction->fresh());

        return redirect()
            ->route('kasir.transactions.show', $transaction)
            ->with('sukses', 'Transaksi berhasil disimpan.');
    }

    public function show(Transaction $transaction): View
    {
        $transaction->load(['user', 'payments.user', 'conclusion']);

        $hasil = $this->forwardChaining->tentukan(
            (float) $transaction->total_transaksi,
            $transaction->totalDibayar(),
            $transaction->payments->count(),
            $transaction->payments->first()?->metode,
        );

        return view('kasir.transactions.show', [
            'transaction' => $transaction,
            'hasil' => $hasil,
            'fakta' => Fact::whereIn('kode_fakta', $hasil['fakta'])
                ->orderByRaw('CAST(SUBSTRING(kode_fakta, 2) AS UNSIGNED)')
                ->get(),
            'rule' => Rule::where('kode_rule', $hasil['rule'])->first(),
        ]);
    }

    public function edit(Transaction $transaction): View
    {
        return view('kasir.transactions.edit', compact('transaction'));
    }

    public function update(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'tanggal_transaksi' => ['required', 'date'],
            'nama_pelanggan' => ['required', 'string', 'max:150'],
            'no_whatsapp_pelanggan' => ['nullable', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string'],
            'total_transaksi' => ['required', 'numeric', 'min:0.01'],
        ]);

        $transaction->update($validated);
        $this->forwardChaining->terapkan($transaction->fresh());

        return redirect()
            ->route('kasir.transactions.show', $transaction)
            ->with('sukses', 'Transaksi berhasil diperbarui.');
    }

    public function destroy(Transaction $transaction): RedirectResponse
    {
        if ($transaction->payments()->exists()) {
            return back()->with('error', 'Transaksi tidak dapat dihapus karena sudah memiliki riwayat pembayaran.');
        }

        $transaction->delete();

        return redirect()
            ->route('kasir.transactions.index')
            ->with('sukses', 'Transaksi berhasil dihapus.');
    }

    public function storePayment(Request $request, Transaction $transaction): RedirectResponse
    {
        $validated = $request->validate([
            'metode' => ['required', ValidationRule::in(['tunai', 'transfer', 'qris'])],
            'jumlah_pembayaran' => ['required', 'numeric', 'min:0.01'],
        ], [
            'jumlah_pembayaran.required' => 'Jumlah pembayaran wajib diisi.',
            'jumlah_pembayaran.min' => 'Jumlah pembayaran harus lebih dari 0.',
        ]);

        DB::transaction(function () use ($validated, $transaction) {
            $transaction->payments()->create([
                'user_id' => Auth::id(),
                'tanggal_pembayaran' => now(),
                'metode' => $validated['metode'],
                'jumlah_pembayaran' => $validated['jumlah_pembayaran'],
            ]);

            $this->forwardChaining->terapkan($transaction->fresh());
        });

        $this->whatsapp->kirimUntukTransaksi($transaction->fresh());

        return back()->with('sukses', 'Pembayaran berhasil disimpan.');
    }
}
