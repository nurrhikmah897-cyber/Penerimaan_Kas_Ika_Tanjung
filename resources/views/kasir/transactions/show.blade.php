@extends('layouts.app')

@section('judul', 'Detail Transaksi')

@section('isi')
    <div class="dua-kolom">
        <div>
            <div class="panel" style="margin-bottom:16px">
                <h2>{{ $transaction->kode_transaksi }}</h2>
                <table class="detail">
                    <tr><td>Tanggal</td><td>{{ $transaction->tanggal_transaksi->format('d-m-Y') }}</td></tr>
                    <tr><td>Pelanggan</td><td>{{ $transaction->nama_pelanggan }}</td></tr>
                    <tr><td>Keterangan</td><td>{{ $transaction->keterangan ?: '-' }}</td></tr>
                    <tr><td>Total Transaksi</td><td>Rp{{ number_format($transaction->total_transaksi, 0, ',', '.') }}</td></tr>
                    <tr><td>Total Dibayar</td><td>Rp{{ number_format($transaction->totalDibayar(), 0, ',', '.') }}</td></tr>
                    <tr><td>Sisa Pembayaran</td><td>Rp{{ number_format($transaction->sisaPembayaran(), 0, ',', '.') }}</td></tr>
                    <tr><td>Kondisi</td><td><span class="badge {{ $transaction->status_pembayaran }}">{{ ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'][$transaction->status_pembayaran] }}</span></td></tr>
                </table>
                <div style="margin-top:16px">
                    <a class="tombol putih" href="{{ route('kasir.transactions.edit', $transaction) }}">Ubah</a>
                    <form method="POST" action="{{ route('kasir.transactions.destroy', $transaction) }}" style="display:inline"
                          onsubmit="return confirm('Hapus transaksi ini?')">
                        @csrf
                        @method('DELETE')
                        <button class="tombol merah" type="submit">Hapus</button>
                    </form>
                </div>
            </div>

            <div class="panel" style="margin-bottom:16px">
                <h2>Riwayat Pembayaran</h2>
                <table>
                    <tr><th>Tanggal</th><th>Metode</th><th class="kanan">Jumlah</th><th>Diterima Oleh</th></tr>
                    @forelse ($transaction->payments as $payment)
                        <tr>
                            <td>{{ $payment->tanggal_pembayaran->format('d-m-Y H:i') }}</td>
                            <td>{{ ucfirst($payment->metode) }}</td>
                            <td class="kanan">Rp{{ number_format($payment->jumlah_pembayaran, 0, ',', '.') }}</td>
                            <td>{{ $payment->user->name }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="kosong">Belum ada pembayaran.</td></tr>
                    @endforelse
                </table>
            </div>

            <div class="panel">
                <h2>Tambah Pembayaran</h2>
                <form class="form" method="POST" action="{{ route('kasir.transactions.payments.store', $transaction) }}">
                    @csrf
                    <label>Metode</label>
                    <div class="radio">
                        <label><input type="radio" name="metode" value="tunai" checked> Tunai</label>
                        <label><input type="radio" name="metode" value="transfer"> Transfer</label>
                        <label><input type="radio" name="metode" value="qris"> QRIS</label>
                    </div>
                    <label>Jumlah Pembayaran (Rp)</label>
                    <input type="number" name="jumlah_pembayaran" min="0" step="any"
                           value="{{ old('jumlah_pembayaran', $transaction->sisaPembayaran()) }}" required>
                    <div style="margin-top:18px">
                        <button class="tombol" type="submit">Simpan Pembayaran</button>
                    </div>
                </form>
            </div>
        </div>

        <div class="panel">
            <h2>Hasil Forward Chaining</h2>
            <p><strong>Fakta yang terpenuhi:</strong></p>
            <ul>
                @foreach ($fakta as $item)
                    <li>{{ $item->kode_fakta }} - {{ $item->nama_fakta }}</li>
                @endforeach
            </ul>
            <p><strong>Rule yang terpenuhi:</strong><br>
                {{ $hasil['rule'] }}@if ($rule) - {{ $rule->kondisi }}@endif
            </p>
            <p><strong>Kesimpulan:</strong><br>
                {{ $transaction->kesimpulan_kode }} - {{ $transaction->conclusion?->nama_kesimpulan }}
            </p>
        </div>
    </div>
@endsection
