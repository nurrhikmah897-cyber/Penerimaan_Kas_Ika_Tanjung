@extends('layouts.app')

@section('judul', 'Notifikasi WhatsApp')

@section('isi')
    <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body small">
            Notifikasi dikirim otomatis ke WhatsApp Pemilik setiap transaksi atau pembayaran berhasil disimpan.
        </div>
    </div>

    <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead>
                    <tr><th>Waktu Kirim</th><th>No. Transaksi</th><th>Isi Ringkasan</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($notifikasi as $n)
                        <tr>
                            <td>{{ ($n->dikirim_pada ?? $n->created_at)->format('d/m/Y H:i') }}</td>
                            <td>{{ $n->transaction?->kode_transaksi }}</td>
                            <td class="small">{{ $n->isi_pesan }}</td>
                            <td>
                                <span class="badge" style="background:{{ $n->status === 'terkirim' ? '#E2F0E7' : '#F8E3DE' }};color:{{ $n->status === 'terkirim' ? '#116B45' : '#9C3A2B' }}">
                                    {{ ucfirst($n->status) }}
                                </span>
                            </td>
                            <td>
                                @if ($n->status === 'gagal')
                                    <form method="POST" action="{{ route('pemilik.notifications.resend', $n) }}">
                                        @csrf
                                        <button type="submit" class="btn btn-link btn-sm p-0">Kirim Ulang</button>
                                    </form>
                                @else
                                    <span class="text-muted">&mdash;</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="5" class="text-muted">Belum ada notifikasi WhatsApp.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

    <p class="small text-muted">Jika pengiriman gagal, data transaksi tetap tersimpan dan dapat dilihat melalui website.</p>
    {{ $notifikasi->links() }}
@endsection
