@extends('layouts.app')

@section('judul', 'Data Transaksi')

@section('isi')
    <div class="baris-atas">
        <form method="GET" class="filter" style="margin:0">
            <input type="text" name="cari" value="{{ request('cari') }}" placeholder="Cari no. transaksi atau nama pelanggan" style="width:300px">
            <select name="kondisi">
                <option value="">Semua Kondisi</option>
                <option value="belum_bayar" @selected(request('kondisi') === 'belum_bayar')>Belum Bayar</option>
                <option value="pembayaran_sebagian" @selected(request('kondisi') === 'pembayaran_sebagian')>Pembayaran Sebagian</option>
                <option value="lunas" @selected(request('kondisi') === 'lunas')>Lunas</option>
            </select>
            <button class="tombol putih" type="submit">Tampilkan</button>
        </form>
        <a class="tombol" href="{{ route('kasir.transactions.create') }}">+ Tambah Transaksi</a>
    </div>

    <div class="panel">
        <table>
            <tr>
                <th>Tanggal</th><th>No. Transaksi</th><th>Pelanggan</th>
                <th class="kanan">Total</th><th class="kanan">Dibayar</th><th class="kanan">Sisa</th>
                <th>Kondisi</th><th>Aksi</th>
            </tr>
            @forelse ($transactions as $transaction)
                <tr>
                    <td>{{ $transaction->tanggal_transaksi->format('d-m-Y') }}</td>
                    <td>{{ $transaction->kode_transaksi }}</td>
                    <td>{{ $transaction->nama_pelanggan }}</td>
                    <td class="kanan">Rp{{ number_format($transaction->total_transaksi, 0, ',', '.') }}</td>
                    <td class="kanan">Rp{{ number_format($transaction->totalDibayar(), 0, ',', '.') }}</td>
                    <td class="kanan">Rp{{ number_format($transaction->sisaPembayaran(), 0, ',', '.') }}</td>
                    <td><span class="badge {{ $transaction->status_pembayaran }}">{{ ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'][$transaction->status_pembayaran] }}</span></td>
                    <td>
                        <a href="{{ route('kasir.transactions.show', $transaction) }}">Lihat</a>
                        &nbsp;<a href="{{ route('kasir.transactions.edit', $transaction) }}">Ubah</a>
                    </td>
                </tr>
            @empty
                <tr><td colspan="8" class="kosong">Belum ada transaksi.</td></tr>
            @endforelse
        </table>
        <div style="margin-top:14px">{{ $transactions->links() }}</div>
    </div>
@endsection
