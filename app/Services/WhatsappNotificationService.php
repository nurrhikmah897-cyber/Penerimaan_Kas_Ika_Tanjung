<?php

namespace App\Services;

use App\Models\Transaction;
use App\Models\WhatsappNotification;
use Illuminate\Support\Facades\Http;

class WhatsappNotificationService
{
    public function kirimUntukTransaksi(Transaction $transaction): WhatsappNotification
    {
        $transaction->loadMissing(['payments', 'conclusion']);
        $labelStatus = [
            'belum_bayar' => 'Belum Bayar',
            'pembayaran_sebagian' => 'Pembayaran Sebagian',
            'lunas' => 'Lunas',
        ][$transaction->status_pembayaran];

        $pesan = $transaction->kode_transaksi.': total Rp'.number_format($transaction->total_transaksi, 0, ',', '.')
            .', dibayar Rp'.number_format($transaction->totalDibayar(), 0, ',', '.')
            .', sisa Rp'.number_format($transaction->sisaPembayaran(), 0, ',', '.')
            .', kondisi '.$labelStatus.'.';

        $notifikasi = WhatsappNotification::create([
            'transaction_id' => $transaction->id,
            'no_whatsapp_tujuan' => env('WHATSAPP_PEMILIK') ?: '-',
            'isi_pesan' => $pesan,
            'status' => 'gagal',
        ]);

        return $this->kirim($notifikasi);
    }

    public function kirim(WhatsappNotification $notifikasi): WhatsappNotification
    {
        $token = env('FONNTE_TOKEN');
        $tujuan = env('WHATSAPP_PEMILIK');

        if (! $token || ! $tujuan) {
            $notifikasi->update(['status' => 'gagal', 'dikirim_pada' => null]);

            return $notifikasi;
        }

        try {
            $respons = Http::withHeaders(['Authorization' => $token])
                ->asForm()
                ->post('https://api.fonnte.com/send', [
                    'target' => $tujuan,
                    'message' => $notifikasi->isi_pesan,
                ]);

            $berhasil = $respons->successful() && $respons->json('status') !== false;
        } catch (\Throwable) {
            $berhasil = false;
        }

        $notifikasi->update([
            'no_whatsapp_tujuan' => $tujuan,
            'status' => $berhasil ? 'terkirim' : 'gagal',
            'dikirim_pada' => $berhasil ? now() : null,
        ]);

        return $notifikasi;
    }
}
