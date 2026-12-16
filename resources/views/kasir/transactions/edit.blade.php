@extends('layouts.app')

@section('judul', 'Ubah Transaksi')

@section('isi')
    <div class="panel" style="max-width:640px">
        <form class="form" method="POST" action="{{ route('kasir.transactions.update', $transaction) }}">
            @csrf
            @method('PUT')

            <label>Nama Pelanggan</label>
            <input type="text" name="nama_pelanggan" value="{{ old('nama_pelanggan', $transaction->nama_pelanggan ?? '') }}" required>

            <label>No. WhatsApp Pelanggan (opsional)</label>
            <input type="text" name="no_whatsapp_pelanggan" value="{{ old('no_whatsapp_pelanggan', $transaction->no_whatsapp_pelanggan ?? '') }}">

            <label>Tanggal Transaksi</label>
            <input type="date" name="tanggal_transaksi" value="{{ old('tanggal_transaksi', isset($transaction) ? $transaction->tanggal_transaksi->format('Y-m-d') : now()->format('Y-m-d')) }}" required>

            <label>Keterangan Barang</label>
            <textarea name="keterangan" rows="3" placeholder="Contoh: Beras 5 kg, minyak goreng 2 liter">{{ old('keterangan', $transaction->keterangan ?? '') }}</textarea>

            <label>Total Transaksi (Rp)</label>
            <input type="number" name="total_transaksi" min="0" step="any" value="{{ old('total_transaksi', $transaction->total_transaksi ?? '') }}" required>

            <div style="margin-top:20px">
                <button class="tombol" type="submit">Simpan Perubahan</button>
                <a class="tombol putih" href="{{ route('kasir.transactions.show', $transaction) }}">Batal</a>
            </div>
        </form>
    </div>
@endsection
