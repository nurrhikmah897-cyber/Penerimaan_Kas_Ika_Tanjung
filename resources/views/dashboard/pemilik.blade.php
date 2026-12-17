@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
    <div class="row g-3 mb-3">
        @foreach ($ringkasan as $label => $nilai)
            <div class="col-md-3">
                <div class="card h-100" style="border-color:#E3E0D8;border-radius:8px">
                    <div class="card-body">
                        <div class="text-muted small mb-1">{{ $label }}</div>
                        <div class="fs-5 fw-bold text-end">{{ $nilai }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fs-6 fw-semibold mb-0">Transaksi yang Masih Memiliki Sisa</h2>
                <a href="#" class="small">Lihat Semua</a>
            </div>
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr>
                        <th>No. Transaksi</th><th>Pelanggan</th>
                        <th class="text-end">Total</th><th class="text-end">Dibayar</th>
                        <th class="text-end">Sisa</th><th>Kondisi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($transaksiBersisa as $transaksi)
                        <tr>
                            <td>{{ $transaksi->kode_transaksi }}</td>
                            <td>{{ $transaksi->nama_pelanggan }}</td>
                            <td class="text-end">Rp{{ number_format($transaksi->total_transaksi, 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($transaksi->totalDibayar(), 0, ',', '.') }}</td>
                            <td class="text-end">Rp{{ number_format($transaksi->sisaPembayaran(), 0, ',', '.') }}</td>
                            <td>
                                <span class="badge {{ $transaksi->status_pembayaran }}">
                                    {{ ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'][$transaksi->status_pembayaran] }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="text-muted">Tidak ada transaksi yang masih memiliki sisa.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-2">
                <h2 class="fs-6 fw-semibold mb-0">Notifikasi WhatsApp Terakhir</h2>
                <a href="#" class="small">Lihat Riwayat</a>
            </div>
            @forelse ($notifikasiTerakhir as $notifikasi)
                @php $status = $notifikasi->transaction?->status_pembayaran; @endphp
                <div class="d-flex justify-content-between align-items-start py-2" style="border-top:1px solid #ECE9E1">
                    <div>
                        <div class="small">
                            <span class="text-muted">{{ ($notifikasi->dikirim_pada ?? $notifikasi->created_at)->format('H:i') }}</span>
                            <span class="fw-semibold">{{ $notifikasi->transaction?->kode_transaksi }}</span>
                            @if ($status)
                                <span style="color:{{ ['belum_bayar' => '#9C3A2B', 'pembayaran_sebagian' => '#8A6414', 'lunas' => '#116B45'][$status] }}">
                                    {{ ['belum_bayar' => 'Belum Bayar', 'pembayaran_sebagian' => 'Pembayaran Sebagian', 'lunas' => 'Lunas'][$status] }}
                                </span>
                            @endif
                        </div>
                        <div class="small text-muted">{{ $notifikasi->isi_pesan }}</div>
                    </div>
                    <span class="badge" style="background:{{ $notifikasi->status === 'terkirim' ? '#E2F0E7' : '#F8E3DE' }};color:{{ $notifikasi->status === 'terkirim' ? '#116B45' : '#9C3A2B' }}">
                        {{ ucfirst($notifikasi->status) }}
                    </span>
                </div>
            @empty
                <p class="text-muted small mb-0 pt-2">Belum ada notifikasi WhatsApp terkirim.</p>
            @endforelse
        </div>
    </div>
@endsection
