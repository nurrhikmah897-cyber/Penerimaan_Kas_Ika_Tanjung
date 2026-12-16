@extends('layouts.app')

@section('judul', 'Dashboard Pemilik')

@section('isi')

    <div class="ringkasan">
        @foreach ($ringkasan as $label => $nilai)
            <div class="kotak">
                <div class="label">{{ $label }}</div>
                <div class="nilai">{{ $nilai }}</div>
            </div>
        @endforeach
    </div>

    <div class="panel">
        <h2>Transaksi Terbaru</h2>
        <table>
            <tr>
                <th>No. Transaksi</th><th>Pelanggan</th>
                <th class="kanan">Total</th><th class="kanan">Dibayar</th><th class="kanan">Sisa</th>
                <th>Kondisi</th>
            </tr>
            @forelse ($transaksiTerbaru as $transaksi)
                <tr>
                    <td>{{ $transaksi->kode_transaksi }}</td>
                    <td>{{ $transaksi->nama_pelanggan }}</td>
                    <td class="kanan">Rp{{ number_format($transaksi->total_transaksi, 0, ',', '.') }}</td>
                    <td class="kanan">Rp{{ number_format($transaksi->totalDibayar(), 0, ',', '.') }}</td>
                    <td class="kanan">Rp{{ number_format($transaksi->sisaPembayaran(), 0, ',', '.') }}</td>
                    <td>
                        <span class="badge {{ $transaksi->status_pembayaran }}">
                            {{ ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'][$transaksi->status_pembayaran] }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="kosong">Belum ada transaksi.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
