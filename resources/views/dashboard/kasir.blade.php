@extends('layouts.app')

@section('judul', 'Transaksi & Pembayaran')

@section('isi')
    @php
        $labelStatus = ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'];
        $labelMetode = ['tunai' => 'Tunai', 'transfer' => 'Transfer', 'qris' => 'QRIS'];
    @endphp

    <div class="row g-3 mb-3">
        <div class="col-md-4">
            <div class="card h-100" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body">
                    <div class="text-muted small">Kas Masuk Hari Ini</div>
                    <div class="d-flex justify-content-between align-items-end">
                        <span class="small text-muted">{{ $jumlahPembayaranHariIni }} pembayaran</span>
                        <span class="fs-5 fw-bold">Rp{{ number_format($kasHariIni, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body">
                    <div class="text-muted small">Transaksi Belum Lunas</div>
                    <div class="d-flex justify-content-between align-items-end">
                        <span class="small text-muted">Perlu pelunasan</span>
                        <span class="fs-5 fw-bold">{{ $jumlahBelumLunas }} transaksi</span>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card h-100" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body">
                    <div class="text-muted small">Sisa Pembayaran</div>
                    <div class="d-flex justify-content-between align-items-end">
                        <span class="small text-muted">Belum tertagih</span>
                        <span class="fs-5 fw-bold">Rp{{ number_format($sisaPembayaran, 0, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <form method="GET" action="{{ route('kasir.dashboard') }}" class="row g-2 mb-3 align-items-center">
        <div class="col-md-4">
            <input class="form-control" type="search" name="cari" value="{{ request('cari') }}"
                   placeholder="Cari nota atau pembeli...">
        </div>
        <div class="col-md-2">
            <select class="form-select" name="status" onchange="this.form.submit()">
                <option value="">Semua Status</option>
                @foreach ($labelStatus as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(request('status') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-2">
            <select class="form-select" name="metode" onchange="this.form.submit()">
                <option value="">Semua Metode</option>
                @foreach ($labelMetode + ['bertahap' => 'Bertahap'] as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(request('metode') === $nilai)>{{ $label }}</option>
                @endforeach
            </select>
        </div>
        <div class="col-md-4 text-end">
            <a class="btn text-white fw-semibold" style="background:#116B45" href="{{ route('kasir.transactions.create') }}">+ Tambah Transaksi</a>
        </div>
    </form>

    <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Nota</th><th>Tanggal</th><th>Pembeli</th><th>Metode</th>
                        <th class="text-end">Total</th><th class="text-end">Dibayar</th>
                        <th class="text-end">Sisa Pembayaran</th><th>Status</th><th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksi as $t)
                        <tr @if ($evaluasi && $evaluasi->id === $t->id) style="background:#EAF4EE" @endif>
                            <td>{{ $t->kode_transaksi }}</td>
                            <td>{{ $t->tanggal_transaksi->format('d/m/Y') }}</td>
                            <td>{{ $t->nama_pelanggan }}</td>
                            <td>
                                <span class="badge" style="background:#F1EFE9;color:#555;border:1px solid #E3E0D8">
                                    @if ($t->payments->count() > 1) Bertahap
                                    @elseif ($t->payments->count() === 1) {{ $labelMetode[$t->payments->first()->metode] }}
                                    @else Belum Ada @endif
                                </span>
                            </td>
                            <td class="text-end">Rp{{ number_format($t->total_transaksi, 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($t->totalDibayar(), 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($t->sisaPembayaran(), 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $t->status_pembayaran }}">{{ $labelStatus[$t->status_pembayaran] }}</span>
                                <div class="small text-muted">{{ $t->rule_kode }} &middot; {{ $t->kesimpulan_kode_hasil }}</div>
                            </td>
                            <td>
                                <a href="{{ route('kasir.dashboard', array_merge(request()->except('evaluasi'), ['evaluasi' => $t->id])) }}#evaluasi">Lihat Rule</a>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-muted">Belum ada transaksi.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    @if ($evaluasi)
        <div class="card" id="evaluasi" style="border-color:#E3E0D8;border-radius:8px">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <h2 class="fs-6 fw-semibold mb-1">Evaluasi Forward Chaining &mdash; {{ $evaluasi->kode_transaksi }} ({{ $evaluasi->nama_pelanggan }})</h2>
                        <div class="small text-muted">Penentuan kondisi pembayaran berdasarkan fakta transaksi dan basis aturan IF-THEN</div>
                    </div>
                    <span class="badge {{ $evaluasi->status_pembayaran }}">
                        {{ $labelStatus[$evaluasi->status_pembayaran] }} &middot; {{ $evaluasi->rule_kode }}/{{ $evaluasi->kesimpulan_kode_hasil }}
                    </span>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md">
                        <div class="small text-muted">Metode Pembayaran</div>
                        <div>{{ $evaluasi->payments->count() > 1 ? 'Bertahap' : ($labelMetode[$evaluasi->payments->last()?->metode] ?? 'Belum Ada') }}</div>
                    </div>
                    <div class="col-md">
                        <div class="small text-muted">Total Transaksi</div>
                        <div>Rp{{ number_format($evaluasi->total_transaksi, 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md">
                        <div class="small text-muted">Jumlah Pembayaran</div>
                        <div>Rp{{ number_format($evaluasi->totalDibayar(), 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md">
                        <div class="small text-muted">Sisa Pembayaran</div>
                        <div>Rp{{ number_format($evaluasi->sisaPembayaran(), 0, ',', '.') }}</div>
                    </div>
                    <div class="col-md">
                        <div class="small text-muted">Riwayat Pembayaran</div>
                        <div>{{ $evaluasi->payments->count() }} kali cicilan</div>
                    </div>
                </div>

                @if ($ruleEvaluasi)
                    <p class="small mb-1"><span class="fw-semibold">Aturan {{ $ruleEvaluasi->kode_rule }}:</span>
                        IF {{ $ruleEvaluasi->kondisi }} THEN Status = {{ $labelStatus[$evaluasi->status_pembayaran] }}.</p>
                    <p class="small text-muted mb-0">Kesimpulan {{ $evaluasi->kesimpulan_kode_hasil }}:
                        {{ $ruleEvaluasi->conclusion?->nama_kesimpulan }}.
                        @if ($evaluasi->sisaPembayaran() > 0)
                            Sisa pembayaran Rp{{ number_format($evaluasi->sisaPembayaran(), 0, ',', '.') }} masih harus dilunasi.
                        @endif
                    </p>
                @endif
            </div>
        </div>
    @endif
@endsection
