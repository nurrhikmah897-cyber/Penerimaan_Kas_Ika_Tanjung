<?php

namespace Database\Seeders;

use App\Models\Conclusion;
use App\Models\Fact;
use App\Models\Rule;
use Illuminate\Database\Seeder;

class KnowledgeBaseSeeder extends Seeder
{
    /**
     * Data awal Forward Chaining dari tabel proposal:
     * fakta F1-F12, hasil akhir P1-P12, dan rule R1-R12.
     */
    public function run(): void
    {
        $facts = [
            ['F1', 'Metode pembayaran tunai', 'Pembayaran dilakukan secara tunai.'],
            ['F2', 'Metode pembayaran transfer', 'Pembayaran dilakukan melalui transfer.'],
            ['F3', 'Metode pembayaran QRIS', 'Pembayaran dilakukan melalui QRIS.'],
            ['F4', 'Pembayaran sebagian', 'Pembayaran yang diterima masih kurang dari total transaksi.'],
            ['F5', 'Tidak ada pembayaran', 'Belum terdapat pembayaran yang diterima pada transaksi.'],
            ['F6', 'Jumlah pembayaran = total transaksi', 'Jumlah pembayaran sama dengan nilai total transaksi.'],
            ['F7', 'Jumlah pembayaran < total transaksi', 'Jumlah pembayaran masih kurang dari nilai total transaksi.'],
            ['F8', 'Terdapat pembayaran sebelumnya', 'Transaksi memiliki riwayat pembayaran sebelumnya.'],
            ['F9', 'Total pembayaran terkumpul = total transaksi', 'Akumulasi pembayaran telah sama dengan nilai total transaksi.'],
            ['F10', 'Sisa pembayaran > 0', 'Masih terdapat jumlah yang harus dibayarkan.'],
            ['F11', 'Sisa pembayaran = 0', 'Tidak terdapat sisa pembayaran.'],
            ['F12', 'Jumlah atau akumulasi pembayaran > total transaksi', 'Jumlah pembayaran yang diterima melebihi nilai total transaksi.'],
        ];

        foreach ($facts as [$kode, $nama, $keterangan]) {
            Fact::updateOrCreate(
                ['kode_fakta' => $kode],
                ['nama_fakta' => $nama, 'keterangan' => $keterangan],
            );
        }

        $conclusions = [
            ['P1', 'Lunas melalui tunai'],
            ['P2', 'Lunas melalui transfer'],
            ['P3', 'Lunas melalui QRIS'],
            ['P4', 'Pembayaran sebagian melalui tunai'],
            ['P5', 'Pembayaran sebagian melalui transfer'],
            ['P6', 'Pembayaran sebagian melalui QRIS'],
            ['P7', 'Belum ada pembayaran'],
            ['P8', 'Pembayaran bertahap melalui tunai, masih ada sisa'],
            ['P9', 'Pembayaran bertahap melalui transfer, masih ada sisa'],
            ['P10', 'Pembayaran bertahap melalui QRIS, masih ada sisa'],
            ['P11', 'Lunas setelah pembayaran bertahap'],
            ['P12', 'Pembayaran melebihi total transaksi'],
        ];

        foreach ($conclusions as [$kode, $nama]) {
            Conclusion::updateOrCreate(
                ['kode_kesimpulan' => $kode],
                ['nama_kesimpulan' => $nama],
            );
        }

        // Kode fakta terakhir adalah kondisi penyusun rule tersebut.
        $rules = [
            ['R1', 'Metode pembayaran tunai dan jumlah pembayaran = total transaksi', 'P1', ['F1', 'F6']],
            ['R2', 'Metode pembayaran transfer dan jumlah pembayaran = total transaksi', 'P2', ['F2', 'F6']],
            ['R3', 'Metode pembayaran QRIS dan jumlah pembayaran = total transaksi', 'P3', ['F3', 'F6']],
            ['R4', 'Metode pembayaran tunai, jumlah pembayaran > 0 dan < total transaksi, serta tidak terdapat pembayaran sebelumnya', 'P4', ['F1', 'F4', 'F7', 'F10']],
            ['R5', 'Metode pembayaran transfer, jumlah pembayaran > 0 dan < total transaksi, serta tidak terdapat pembayaran sebelumnya', 'P5', ['F2', 'F4', 'F7', 'F10']],
            ['R6', 'Metode pembayaran QRIS, jumlah pembayaran > 0 dan < total transaksi, serta tidak terdapat pembayaran sebelumnya', 'P6', ['F3', 'F4', 'F7', 'F10']],
            ['R7', 'Tidak terdapat pembayaran pada transaksi', 'P7', ['F5']],
            ['R8', 'Metode pembayaran tunai, terdapat pembayaran sebelumnya, dan akumulasi pembayaran < total transaksi', 'P8', ['F1', 'F8', 'F10']],
            ['R9', 'Metode pembayaran transfer, terdapat pembayaran sebelumnya, dan akumulasi pembayaran < total transaksi', 'P9', ['F2', 'F8', 'F10']],
            ['R10', 'Metode pembayaran QRIS, terdapat pembayaran sebelumnya, dan akumulasi pembayaran < total transaksi', 'P10', ['F3', 'F8', 'F10']],
            ['R11', 'Terdapat pembayaran sebelumnya dan akumulasi pembayaran = total transaksi', 'P11', ['F8', 'F9', 'F11']],
            ['R12', 'Jumlah atau akumulasi pembayaran > total transaksi', 'P12', ['F12']],
        ];

        foreach ($rules as [$kode, $kondisi, $kesimpulan, $kodeFakta]) {
            $rule = Rule::updateOrCreate(
                ['kode_rule' => $kode],
                ['kondisi' => $kondisi, 'kesimpulan_kode' => $kesimpulan, 'aktif' => true],
            );

            $rule->conditions()->delete();

            foreach ($kodeFakta as $fakta) {
                $rule->conditions()->create(['kode_fakta' => $fakta]);
            }
        }
    }
}
