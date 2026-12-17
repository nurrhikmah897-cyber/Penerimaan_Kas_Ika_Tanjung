@extends('layouts.app')

@section('judul', 'Detail Transaksi')

@section('isi')
    @php
        $labelStatus = ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'];
        $labelMetode = ['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'];
    @endphp

    <a href="{{ route('pemilik.transactions.index') }}" class="small d-inline-block mb-3">&larr; Kembali ke Data Transaksi</a>

    <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-start mb-3">
                <div>
                    <div class="fw-semibold">{{ $transaction->kode_transaksi }}</div>
                    <div class="small text-muted">Pelanggan: {{ $transaction->nama_pelanggan }}</div>
                </div>
                <span class="badge {{ $transaction->status_pembayaran }}">{{ $labelStatus[$transaction->status_pembayaran] }}</span>
            </div>
            <div class="row small">
                <div class="col-md-6">
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Tanggal</span><span>{{ $transaction->tanggal_transaksi->format('d/m/Y') }}</span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Kasir</span><span>{{ $transaction->user->name }}</span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Kesimpulan</span><span>{{ $transaction->kesimpulan_kode }} {{ $transaction->conclusion?->nama_kesimpulan }}</span></div>
                </div>
                <div class="col-md-6">
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Total</span><span>Rp{{ number_format($transaction->total_transaksi, 0, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Total Dibayar</span><span>Rp{{ number_format($transaction->totalDibayar(), 0, ',', '.') }}</span></div>
                    <div class="d-flex justify-content-between py-1"><span class="text-muted">Sisa</span><span>Rp{{ number_format($transaction->sisaPembayaran(), 0, ',', '.') }}</span></div>
                </div>
            </div>
            <div class="d-flex justify-content-between small pt-2 mt-2" style="border-top:1px solid #ECE9E1">
                <span class="text-muted">Keterangan Barang</span>
                <span>{{ $transaction->keterangan ?: '-' }}</span>
            </div>
        </div>
    </div>

    <div class="card" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <h2 class="fs-6 fw-semibold mb-3">Riwayat Pembayaran</h2>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Tanggal</th><th>Metode</th><th class="text-end">Jumlah</th><th>Diterima Oleh</th></tr></thead>
                <tbody>
                    @forelse ($transaction->payments as $payment)
                        <tr>
                            <td>{{ $payment->tanggal_pembayaran->format('d/m/Y') }}</td>
                            <td><span class="badge" style="background:#F1EFE9;color:#555;border:1px solid #E3E0D8">{{ $labelMetode[$payment->metode] }}</span></td>
                            <td class="text-end">Rp{{ number_format($payment->jumlah_pembayaran, 0, ',', '.') }}</td>
                            <td>{{ $payment->user->name }} ({{ ucfirst($payment->user->role) }})</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada pembayaran.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
