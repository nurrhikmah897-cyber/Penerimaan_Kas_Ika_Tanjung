@extends('layouts.app')

@section('judul', 'Detail Transaksi')

@section('isi')
    @php
        $labelStatus = ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'];
        $labelMetode = ['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'];
    @endphp

    <a href="{{ route('kasir.transactions.index') }}" class="small d-inline-block mb-3">&larr; Kembali ke Data Transaksi</a>

    <div class="row g-3 align-items-start">
        <div class="col-md-8">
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
                            <div class="d-flex justify-content-between py-1"><span class="text-muted">No. Transaksi</span><span>{{ $transaction->kode_transaksi }}</span></div>
                            <div class="d-flex justify-content-between py-1"><span class="text-muted">Tanggal</span><span>{{ $transaction->tanggal_transaksi->format('d/m/Y') }}</span></div>
                            <div class="d-flex justify-content-between py-1"><span class="text-muted">Pelanggan</span><span>{{ $transaction->nama_pelanggan }}</span></div>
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

            <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body">
                    <h2 class="fs-6 fw-semibold mb-3">Riwayat Pembayaran</h2>
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>Tanggal</th><th>Metode</th><th class="text-end">Jumlah</th><th>Diterima Oleh</th></tr>
                        </thead>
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

            @if ($transaction->status_pembayaran !== 'lunas')
                <div class="card" style="border-color:#E3E0D8;border-radius:8px">
                    <div class="card-body">
                        <h2 class="fs-6 fw-semibold mb-3">Tambah Pembayaran</h2>
                        <form method="POST" action="{{ route('kasir.transactions.payments.store', $transaction) }}">
                            @csrf
                            <div class="row g-3 mb-3">
                                <div class="col-md-6">
                                    <label class="form-label small" for="metode">Metode</label>
                                    <select class="form-select" id="metode" name="metode" required>
                                        @foreach ($labelMetode as $nilai => $label)
                                            <option value="{{ $nilai }}">{{ $label }}</option>
                                        @endforeach
                                    </select>
                                </div>
                                <div class="col-md-6">
                                    <label class="form-label small" for="jumlah_pembayaran">Jumlah Pembayaran (Rp)</label>
                                    <input class="form-control" id="jumlah_pembayaran" type="number" min="0" name="jumlah_pembayaran" required>
                                </div>
                            </div>
                            <div class="small rounded px-3 py-2 mb-3" id="pratinjau-sisa" style="background:#EAF4EE;color:#116B45"></div>
                            <button class="btn text-white fw-semibold" style="background:#116B45" type="submit">Simpan Pembayaran</button>
                        </form>
                    </div>
                </div>
                <script>
                    const sisaAwal = {{ (float) $transaction->sisaPembayaran() }};
                    const inputJumlah = document.getElementById('jumlah_pembayaran');
                    const pratinjau = document.getElementById('pratinjau-sisa');
                    function perbaruiPratinjau() {
                        const jumlah = parseFloat(inputJumlah.value) || 0;
                        const sisa = Math.max(sisaAwal - jumlah, 0);
                        const kondisi = sisa === 0 && jumlah > 0 ? 'Lunas' : 'Pembayaran Sebagian';
                        pratinjau.innerHTML = 'Setelah pembayaran ini sisa menjadi <strong>Rp' + sisa.toLocaleString('id-ID') +
                            '</strong> dan kondisi berubah menjadi <strong>' + kondisi + '</strong>.';
                    }
                    inputJumlah.addEventListener('input', perbaruiPratinjau);
                    perbaruiPratinjau();
                </script>
            @endif
        </div>

        <div class="col-md-4">
            <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body">
                    <h2 class="fs-6 fw-semibold mb-3">Hasil Forward Chaining</h2>
                    <div class="small text-muted mb-1">Fakta yang Terpenuhi</div>
                    <ul class="small ps-3 mb-3">
                        @foreach ($fakta as $f)
                            <li>{{ $f->nama_fakta }}</li>
                        @endforeach
                    </ul>
                    <div class="d-flex justify-content-between align-items-center small mb-3">
                        <span class="text-muted">Rule yang Terpenuhi</span>
                        <span class="badge" style="background:#F1EFE9;color:#555;border:1px solid #E3E0D8">{{ $hasil['rule'] }}</span>
                    </div>
                    <div class="small text-muted mb-1">Kesimpulan</div>
                    <div class="small">{{ $hasil['kesimpulan'] }} &mdash; {{ $transaction->conclusion?->nama_kesimpulan }}</div>
                </div>
            </div>

            <div class="card" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <span class="small">Notifikasi WhatsApp ke Pemilik</span>
                    <span class="badge" style="background:#F1EFE9;color:#555;border:1px solid #E3E0D8">Belum Terkirim</span>
                </div>
            </div>
        </div>
    </div>
@endsection
