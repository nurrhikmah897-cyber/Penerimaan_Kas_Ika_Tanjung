@extends('layouts.app')

@section('judul', 'Dashboard')

@section('isi')
    <div class="row g-3 mb-3">
        @foreach ($ringkasan as $label => $nilai)
            <div class="col-md-3">
                <div class="card h-100" style="border-color:#E3E0D8;border-radius:8px">
                    <div class="card-body">
                        <div class="text-muted small mb-1">{{ $label }}</div>
                        <div class="fs-4 fw-bold">{{ $nilai }}</div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    <div class="row g-3 mb-3">
        <div class="col-md-6">
            <div class="card h-100" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="fs-6 fw-semibold mb-0">Pengguna Terakhir</h2>
                        <a href="{{ route('admin.users.index') }}" class="small">Kelola</a>
                    </div>
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>Nama</th><th>Email</th><th>Role</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($penggunaTerakhir as $pengguna)
                                <tr>
                                    <td>{{ $pengguna->name }}</td>
                                    <td>{{ $pengguna->email }}</td>
                                    <td><span class="badge" style="background:#F1EFE9;color:#555;border:1px solid #E3E0D8">{{ ucfirst($pengguna->role) }}</span></td>
                                </tr>
                            @empty
                                <tr><td colspan="3" class="text-muted">Belum ada pengguna.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card h-100" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-center mb-3">
                        <h2 class="fs-6 fw-semibold mb-0">Rule Terakhir Diubah</h2>
                        <a href="{{ route('admin.knowledge-base.rules') }}" class="small">Lihat Semua</a>
                    </div>
                    <table class="table table-sm align-middle mb-0">
                        <tbody>
                            @forelse ($ruleTerakhir as $rule)
                                <tr>
                                    <td>{{ $rule->kode_rule }} &rarr; {{ $rule->kesimpulan_kode }} {{ $rule->conclusion?->nama_kesimpulan }}</td>
                                    <td class="text-end text-muted">{{ $rule->updated_at->format('d/m/Y') }}</td>
                                </tr>
                            @empty
                                <tr><td class="text-muted">Belum ada rule.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    @php
        $totalKas7Hari = collect($kas7Hari)->sum('total');
        $maksKas = max(collect($kas7Hari)->max('total'), 1);
    @endphp
    <div class="card" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <div class="d-flex justify-content-between align-items-center mb-3">
                <h2 class="fs-6 fw-semibold mb-0">Kas Masuk 7 Hari Terakhir</h2>
                <span class="small text-muted">Total: Rp{{ number_format($totalKas7Hari, 0, ',', '.') }}</span>
            </div>
            <div class="d-flex align-items-end justify-content-around" style="height:140px">
                @foreach ($kas7Hari as $hari)
                    <div class="text-center">
                        <div class="small text-muted mb-1">
                            @if ($hari['total'] >= 1000000)
                                Rp{{ number_format($hari['total'] / 1000000, 1, ',', '.') }}jt
                            @elseif ($hari['total'] > 0)
                                Rp{{ number_format($hari['total'] / 1000, 0, ',', '.') }}rb
                            @else
                                Rp0
                            @endif
                        </div>
                        <div class="mx-auto" style="width:36px;border-radius:6px;background:#116B45;height:{{ max(4, round($hari['total'] / $maksKas * 78)) }}px"></div>
                        <div class="small mt-2">{{ $hari['label'] }}</div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>
@endsection
