<?php

namespace App\Services;

use App\Models\Transaction;

class ForwardChainingService
{
    /**
     * Tentukan fakta, rule, dan kesimpulan dari kondisi pembayaran.
     *
     * Mengikuti tabel proposal: fakta F1-F12, rule R1-R12,
     * hasil akhir P1-P12.
     *
     * @return array{fakta: array<int, string>, rule: string, kesimpulan: string, status: string}
     */
    public function tentukan(
        float $totalTransaksi,
        float $totalDibayar,
        int $jumlahPembayaran,
        ?string $metodeTerakhir,
    ): array {
        $metodeFakta = ['tunai' => 'F1', 'transfer' => 'F2', 'qris' => 'F3'][$metodeTerakhir] ?? null;
        $fakta = array_filter([$metodeFakta]);

        if ($totalDibayar <= 0) {
            return $this->hasil(['F5'], 'R7', 'P7', 'belum_bayar');
        }

        if ($jumlahPembayaran > 1) {
            $fakta[] = 'F8';
        }

        if ($totalDibayar > $totalTransaksi) {
            $fakta[] = 'F12';

            return $this->hasil($fakta, 'R12', 'P12', 'lunas');
        }

        if ($totalDibayar == $totalTransaksi) {
            if ($jumlahPembayaran > 1) {
                $fakta = array_merge($fakta, ['F9', 'F11']);

                return $this->hasil($fakta, 'R11', 'P11', 'lunas');
            }

            $fakta = array_merge($fakta, ['F6', 'F11']);
            [$rule, $kesimpulan] = match ($metodeTerakhir) {
                'transfer' => ['R2', 'P2'],
                'qris' => ['R3', 'P3'],
                default => ['R1', 'P1'],
            };

            return $this->hasil($fakta, $rule, $kesimpulan, 'lunas');
        }

        // Pembayaran masih kurang dari total transaksi.
        $fakta = array_merge($fakta, ['F4', 'F7', 'F10']);

        if ($jumlahPembayaran > 1) {
            [$rule, $kesimpulan] = match ($metodeTerakhir) {
                'transfer' => ['R9', 'P9'],
                'qris' => ['R10', 'P10'],
                default => ['R8', 'P8'],
            };
        } else {
            [$rule, $kesimpulan] = match ($metodeTerakhir) {
                'transfer' => ['R5', 'P5'],
                'qris' => ['R6', 'P6'],
                default => ['R4', 'P4'],
            };
        }

        return $this->hasil($fakta, $rule, $kesimpulan, 'pembayaran_sebagian');
    }

    /**
     * Jalankan Forward Chaining untuk satu transaksi dan simpan hasilnya.
     *
     * @return array{fakta: array<int, string>, rule: string, kesimpulan: string, status: string}
     */
    public function terapkan(Transaction $transaction): array
    {
        $transaction->load('payments');
        $pembayaranTerakhir = $transaction->payments->first();

        $hasil = $this->tentukan(
            (float) $transaction->total_transaksi,
            $transaction->totalDibayar(),
            $transaction->payments->count(),
            $pembayaranTerakhir?->metode,
        );

        $transaction->update([
            'status_pembayaran' => $hasil['status'],
            'kesimpulan_kode' => $hasil['kesimpulan'],
        ]);

        return $hasil;
    }

    private function hasil(array $fakta, string $rule, string $kesimpulan, string $status): array
    {
        return [
            'fakta' => array_values(array_unique($fakta)),
            'rule' => $rule,
            'kesimpulan' => $kesimpulan,
            'status' => $status,
        ];
    }
}
