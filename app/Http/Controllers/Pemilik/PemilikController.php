<?php

namespace App\Http\Controllers\Pemilik;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Models\Transaction;
use App\Models\WhatsappNotification;
use App\Services\WhatsappNotificationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PemilikController extends Controller
{
    public function transactions(Request $request): View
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

        return view('pemilik.transactions.index', [
            'transactions' => $query->paginate(10)->withQueryString(),
        ]);
    }

    public function showTransaction(Transaction $transaction): View
    {
        $transaction->load(['user', 'payments.user', 'conclusion']);

        return view('pemilik.transactions.show', compact('transaction'));
    }

    public function report(Request $request): View
    {
        $mulai = $request->date('tanggal_mulai') ?? today()->startOfMonth();
        $selesai = $request->date('tanggal_selesai') ?? today();

        $transactions = Transaction::with('payments')
            ->whereBetween('tanggal_transaksi', [$mulai->format('Y-m-d'), $selesai->format('Y-m-d')])
            ->orderBy('tanggal_transaksi')
            ->get();

        $payments = Payment::whereBetween('tanggal_pembayaran', [
            $mulai->format('Y-m-d'), $selesai->copy()->endOfDay(),
        ])->get();

        $rincianMetode = collect(['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'])
            ->map(fn ($label, $metode) => [
                'label' => $label,
                'jumlah' => $payments->where('metode', $metode)->count(),
                'total' => $payments->where('metode', $metode)->sum('jumlah_pembayaran'),
            ]);

        return view('pemilik.report', [
            'mulai' => $mulai,
            'selesai' => $selesai,
            'transactions' => $transactions,
            'rincianMetode' => $rincianMetode,
            'totalPenerimaan' => $payments->sum('jumlah_pembayaran'),
            'jumlahTransaksi' => $transactions->count(),
            'transaksiLunas' => $transactions->where('status_pembayaran', 'lunas')->count(),
            'transaksiBelumLunas' => $transactions->where('status_pembayaran', '!=', 'lunas')->count(),
            'totalSisa' => $transactions->sum(fn (Transaction $t) => $t->sisaPembayaran()),
        ]);
    }

    public function notifications(): View
    {
        return view('pemilik.notifications', [
            'notifikasi' => WhatsappNotification::with('transaction')->latest()->paginate(10),
        ]);
    }

    public function resendNotification(
        WhatsappNotification $notification,
        WhatsappNotificationService $whatsapp,
    ): RedirectResponse {
        $hasil = $whatsapp->kirim($notification);

        return back()->with(
            $hasil->status === 'terkirim' ? 'sukses' : 'error',
            $hasil->status === 'terkirim'
                ? 'Notifikasi WhatsApp berhasil dikirim ulang.'
                : 'Notifikasi belum terkirim. Periksa FONNTE_TOKEN dan WHATSAPP_PEMILIK di file .env.'
        );
    }
}
