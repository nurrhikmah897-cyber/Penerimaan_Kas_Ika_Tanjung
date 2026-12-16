@extends('layouts.app')

@section('judul', 'Riwayat Pembayaran')

@section('isi')
    <div class="panel">
        <table>
            <tr><th>Tanggal</th><th>No. Transaksi</th><th>Pelanggan</th><th>Metode</th><th class="kanan">Jumlah</th><th>Diterima Oleh</th></tr>
            @forelse ($payments as $payment)
                <tr>
                    <td>{{ $payment->tanggal_pembayaran->format('d-m-Y H:i') }}</td>
                    <td><a href="{{ route('kasir.transactions.show', $payment->transaction) }}">{{ $payment->transaction->kode_transaksi }}</a></td>
                    <td>{{ $payment->transaction->nama_pelanggan }}</td>
                    <td>{{ ucfirst($payment->metode) }}</td>
                    <td class="kanan">Rp{{ number_format($payment->jumlah_pembayaran, 0, ',', '.') }}</td>
                    <td>{{ $payment->user->name }}</td>
                </tr>
            @empty
                <tr><td colspan="6" class="kosong">Belum ada pembayaran.</td></tr>
            @endforelse
        </table>
        <div style="margin-top:14px">{{ $payments->links() }}</div>
    </div>
@endsection
