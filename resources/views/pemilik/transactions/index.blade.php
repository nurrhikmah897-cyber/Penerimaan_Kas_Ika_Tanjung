@extends('layouts.app')

@section('judul', 'Data Transaksi')

@section('isi')
    @php
        $labelStatus = ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'];
        $labelMetode = ['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'];
    @endphp

    <form method="GET" action="{{ route('pemilik.transactions.index') }}" class="row g-2 mb-3 align-items-center">
        <div class="col-md-4">
            <input class="form-control" type="search" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari no. transaksi atau nama pelanggan...">
        </div>
        <div class="col-md-2">
            <select class="form-select" name="kondisi" onchange="this.form.submit()">
                <option value="">Semua</option>
                @foreach ($labelStatus as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(request('kondisi') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="metode" onchange="this.form.submit()">
                <option value="">Semua</option>
                @foreach ($labelMetode as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(request('metode') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <input class="form-control" type="date" name="tanggal" value="{{ request('tanggal') }}"
                   onchange="this.form.submit()">
        </div>
    </form>

    <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>Tanggal</th><th>No. Transaksi</th><th>Pelanggan</th><th>Kasir</th>
                        <th class="text-end">Total Transaksi</th><th class="text-end">Total Dibayar</th>
                        <th class="text-end">Sisa</th><th>Metode Terakhir</th><th>Kondisi</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transactions as $t)
                        <tr>
                            <td>{{ $t->tanggal_transaksi->format('d/m/Y') }}</td>
                            <td>{{ $t->kode_transaksi }}</td>
                            <td>{{ $t->nama_pelanggan }}</td>
                            <td>{{ $t->user->name }}</td>
                            <td class="text-end">Rp{{ number_format($t->total_transaksi, 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($t->totalDibayar(), 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($t->sisaPembayaran(), 0, ',', '.') }}</td>
                            <td>
                                @if ($t->payments->last())
                                    <span class="badge" style="background:#F1EFE9;color:#555;border:1px solid #E3E0D8">{{ $labelMetode[$t->payments->last()->metode] }}</span>
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                            <td><span class="badge {{ $t->status_pembayaran }}">{{ $labelStatus[$t->status_pembayaran] }}</span></td>
                            <td><a href="{{ route('pemilik.transactions.show', $t) }}">Lihat</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="10" class="text-muted">Tidak ada transaksi yang cocok.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="d-flex justify-content-between align-items-center">
        <span class="small text-muted">
            Menampilkan {{ $transactions->firstItem() ?? 0 }}&ndash;{{ $transactions->lastItem() ?? 0 }}
            dari {{ $transactions->total() }} transaksi
        </span>
        <span>{{ $transactions->links() }}</span>
    </div>
@endsection
