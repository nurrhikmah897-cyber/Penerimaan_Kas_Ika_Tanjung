<?php

namespace Tests\Unit;

use App\Services\ForwardChainingService;
use PHPUnit\Framework\TestCase;

class ForwardChainingServiceTest extends TestCase
{
    public function test_semua_rule_sesuai_tabel_proposal(): void
    {
        $service = new ForwardChainingService();

        // [total, dibayar, jumlah pembayaran, metode, rule, kesimpulan, status]
        $kasus = [
            [100000, 100000, 1, 'tunai', 'R1', 'P1', 'lunas'],
            [100000, 100000, 1, 'transfer', 'R2', 'P2', 'lunas'],
            [100000, 100000, 1, 'qris', 'R3', 'P3', 'lunas'],
            [100000, 40000, 1, 'tunai', 'R4', 'P4', 'pembayaran_sebagian'],
            [100000, 40000, 1, 'transfer', 'R5', 'P5', 'pembayaran_sebagian'],
            [100000, 40000, 1, 'qris', 'R6', 'P6', 'pembayaran_sebagian'],
            [100000, 0, 0, null, 'R7', 'P7', 'belum_bayar'],
            [100000, 70000, 2, 'tunai', 'R8', 'P8', 'pembayaran_sebagian'],
            [100000, 70000, 2, 'transfer', 'R9', 'P9', 'pembayaran_sebagian'],
            [100000, 70000, 2, 'qris', 'R10', 'P10', 'pembayaran_sebagian'],
            [100000, 100000, 2, 'tunai', 'R11', 'P11', 'lunas'],
            [100000, 120000, 1, 'tunai', 'R12', 'P12', 'lunas'],
        ];

        foreach ($kasus as [$total, $dibayar, $jumlah, $metode, $rule, $kesimpulan, $status]) {
            $hasil = $service->tentukan($total, $dibayar, $jumlah, $metode);
            $this->assertSame($rule, $hasil['rule']);
            $this->assertSame($kesimpulan, $hasil['kesimpulan']);
            $this->assertSame($status, $hasil['status']);
        }
    }
}
