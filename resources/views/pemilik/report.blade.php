@extends('layouts.app')

@section('judul', 'Laporan Penerimaan Kas')

@section('isi')
    @php
        $labelStatus = ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'];
        $labelMetode = ['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'];
    @endphp

    <form method="GET" action="{{ route('pemilik.report') }}" class="row g-2 mb-3 align-items-end">
        <div class="col-md-2">
            <label class="form-label small">Periode</label>
            <select class="form-select" name="periode">
                <option value="bulanan" @selected(request('periode', 'bulanan') === 'bulanan')>Bulanan</option>
                <option value="harian" @selected(request('periode') === 'harian')>Harian</option>
                <option value="tahunan" @selected(request('periode') === 'tahunan')>Tahunan</option>
            </select>
        </div>
        <div class="col-md-2">
            <label class="form-label small">Tanggal Mulai</label>
            <input class="form-control" type="date" name="tanggal_mulai" value="{{ $mulai->format('Y-m-d') }}">
        </div>
        <div class="col-md-2">
            <label class="form-label small">Tanggal Selesai</label>
            <input class="form-control" type="date" name="tanggal_selesai" value="{{ $selesai->format('Y-m-d') }}">
        </div>
        <div class="col-md-2">
            <button class="btn text-white fw-semibold" style="background:#116B45" type="submit">Tampilkan</button>
        </div>
        <div class="col-md-4 text-end">
            <button class="btn btn-outline-secondary" type="button" onclick="window.print()">Cetak Laporan</button>
        </div>
    </form>

    <div class="row g-3 mb-3">
        @foreach ([
            'Total Penerimaan Kas' => 'Rp'.number_format($totalPenerimaan, 0, ',', '.'),
            'Jumlah Transaksi' => $jumlahTransaksi,
            'Transaksi Lunas' => $transaksiLunas,
            'Transaksi Belum Lunas' => $transaksiBelumLunas,
            'Total Sisa Pembayaran' => 'Rp'.number_format($totalSisa, 0, ',', '.'),
        ] as $label => $nilai)
            <div class="col">
                <div class="card h-100" style="border-color:#E3E0D8;border-radius:8px">
                    <div class="card-body">
                        <div class="text-muted small mb-1">{{ $label }}</div>
                        <div class="fw-bold">{{ $nilai }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <h2 class="fs-6 fw-semibold mb-3">Rincian per Metode Pembayaran</h2>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Metode Pembayaran</th><th>Jumlah Transaksi</th><th class="text-end">Total Diterima</th></tr></thead>
                <tbody>
                    @foreach ($rincianMetode as $rincian)
                        <tr>
                            <td>{{ $rincian['label'] }}</td>
                            <td>{{ $rincian['jumlah'] }}</td>
                            <td class="text-end">Rp{{ number_format($rincian['total'], 0, ',', '.') }}</td>
                        </tr>
                    @endforeach
                    <tr class="fw-semibold">
                        <td>Total Diterima</td>
                        <td>{{ $rincianMetode->sum('jumlah') }}</td>
                        <td class="text-end">Rp{{ number_format($totalPenerimaan, 0, ',', '.') }}</td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <h2 class="fs-6 fw-semibold mb-1">Laporan Penerimaan Kas &mdash; Toko Ika Tanjung</h2>
            <div class="small text-muted mb-3">Periode {{ $mulai->format('d/m/Y') }} &ndash; {{ $selesai->format('d/m/Y') }}</div>
            <div class="table-responsive">
                <table class="table table-sm align-middle mb-0">
                    <thead>
                        <tr>
                            <th>Tanggal</th><th>No. Transaksi</th><th>Pelanggan</th><th>Metode</th>
                            <th class="text-end">Total</th><th class="text-end">Dibayar</th>
                            <th class="text-end">Sisa</th><th>Kondisi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($transactions as $t)
                            <tr>
                                <td>{{ $t->tanggal_transaksi->format('d/m/Y') }}</td>
                                <td>{{ $t->kode_transaksi }}</td>
                                <td>{{ $t->nama_pelanggan }}</td>
                                <td>{{ $t->payments->last() ? $labelMetode[$t->payments->last()->metode] : '—' }}</td>
                                <td class="text-end">Rp{{ number_format($t->total_transaksi, 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($t->totalDibayar(), 0, ',', '.') }}</td>
                                <td class="text-end">Rp{{ number_format($t->sisaPembayaran(), 0, ',', '.') }}</td>
                                <td><span class="badge {{ $t->status_pembayaran }}">{{ $labelStatus[$t->status_pembayaran] }}</span></td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-muted">Tidak ada transaksi pada periode ini.</td></tr>
                        @endforelse
                        <tr class="fw-semibold">
                            <td colspan="4">Total Keseluruhan</td>
                            <td class="text-end">Rp{{ number_format($transactions->sum('total_transaksi'), 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($transactions->sum(fn ($t) => $t->totalDibayar()), 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($totalSisa, 0, ',', '.') }}</td>
                            <td></td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection
