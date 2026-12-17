<?php

namespace App\Http\Controllers;

use App\Models\Conclusion;
use App\Models\Fact;
use App\Models\Payment;
use App\Models\Rule;
use App\Models\Transaction;
use App\Models\User;
use App\Models\WhatsappNotification;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): RedirectResponse
    {
        return match (Auth::user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'kasir' => redirect()->route('kasir.dashboard'),
            'pemilik' => redirect()->route('pemilik.dashboard'),
            default => abort(403),
        };
    }

    public function admin(): View
    {
        return view('dashboard.admin', [
            'ringkasan' => [
                'Total Pengguna' => User::count(),
                'Rule Aktif' => Rule::where('aktif', true)->count(),
                'Fakta' => Fact::count(),
                'Hasil Akhir' => Conclusion::count(),
            ],
            'penggunaTerakhir' => User::latest()->take(5)->get(),
            'ruleTerakhir' => Rule::with('conclusion')->latest('updated_at')->take(5)->get(),
            'kas7Hari' => $this->kas7Hari(),
        ]);
    }

    public function kasir(): View
    {
        return view('dashboard.kasir', [
            'ringkasan' => $this->ringkasanKas(),
            'transaksiTerbaru' => $this->transaksiTerbaru(),
        ]);
    }

    public function pemilik(): View
    {
        $belumLunas = Transaction::with('payments')
            ->where('status_pembayaran', '!=', 'lunas')
            ->latest('tanggal_transaksi')
            ->latest()
            ->get();

        return view('dashboard.pemilik', [
            'ringkasan' => [
                'Kas Masuk Hari Ini' => 'Rp'.number_format(
                    Payment::whereDate('tanggal_pembayaran', today())->sum('jumlah_pembayaran'),
                    0, ',', '.'
                ),
                'Kas Masuk Bulan Ini' => 'Rp'.number_format(
                    Payment::whereMonth('tanggal_pembayaran', today()->month)
                        ->whereYear('tanggal_pembayaran', today()->year)
                        ->sum('jumlah_pembayaran'),
                    0, ',', '.'
                ),
                'Transaksi Belum Lunas' => $belumLunas->count(),
                'Total Sisa Pembayaran' => 'Rp'.number_format(
                    $belumLunas->sum(fn (Transaction $t) => $t->sisaPembayaran()),
                    0, ',', '.'
                ),
            ],
            'transaksiBersisa' => $belumLunas->take(5),
            'notifikasiTerakhir' => WhatsappNotification::with('transaction')
                ->latest()
                ->take(3)
                ->get(),
        ]);
    }

    private function kas7Hari(): array
    {
        $namaHari = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        $hari = [];

        for ($i = 6; $i >= 0; $i--) {
            $tanggal = today()->subDays($i);
            $hari[] = [
                'label' => $namaHari[$tanggal->dayOfWeek],
                'total' => (float) Payment::whereDate('tanggal_pembayaran', $tanggal)
                    ->sum('jumlah_pembayaran'),
            ];
        }

        return $hari;
    }

    private function ringkasanKas(): array
    {
        $belumLunas = Transaction::with('payments')
            ->where('status_pembayaran', '!=', 'lunas')
            ->get();

        return [
            'Kas Masuk Hari Ini' => 'Rp'.number_format(
                Payment::whereDate('tanggal_pembayaran', today())->sum('jumlah_pembayaran'),
                0, ',', '.'
            ),
            'Transaksi Hari Ini' => Transaction::whereDate('tanggal_transaksi', today())->count(),
            'Belum Lunas' => $belumLunas->count().' transaksi',
            'Sisa Pembayaran' => 'Rp'.number_format(
                $belumLunas->sum(fn (Transaction $t) => $t->sisaPembayaran()),
                0, ',', '.'
            ),
        ];
    }

    private function transaksiTerbaru()
    {
        return Transaction::with(['payments', 'conclusion'])
            ->latest('tanggal_transaksi')
            ->latest()
            ->take(6)
            ->get();
    }
}
