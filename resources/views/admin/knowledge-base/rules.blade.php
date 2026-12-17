@extends('layouts.app')

@section('judul', 'Knowledge Base')

@section('isi')
    <div class="d-flex justify-content-between align-items-start">
        <div class="flex-grow-1">
    <div class="d-flex gap-4 mb-3 small">
        <a href="{{ route('admin.knowledge-base.facts') }}"
           style="{{ request()->routeIs('admin.knowledge-base.facts') ? 'color:#116B45;font-weight:600;border-bottom:2px solid #116B45' : 'color:#555' }};padding-bottom:4px">Fakta (F1&ndash;F12)</a>
        <a href="{{ route('admin.knowledge-base.rules') }}"
           style="{{ request()->routeIs('admin.knowledge-base.rules*') ? 'color:#116B45;font-weight:600;border-bottom:2px solid #116B45' : 'color:#555' }};padding-bottom:4px">Rule IF&ndash;THEN</a>
        <a href="{{ route('admin.knowledge-base.conclusions') }}"
           style="{{ request()->routeIs('admin.knowledge-base.conclusions') ? 'color:#116B45;font-weight:600;border-bottom:2px solid #116B45' : 'color:#555' }};padding-bottom:4px">Hasil Akhir (P1&ndash;P12)</a>
    </div>
        </div>
        <a class="btn text-white fw-semibold" style="background:#116B45" href="{{ route('admin.knowledge-base.rules.create') }}">+ Tambah Rule</a>
    </div>

    <div class="card" style="border-color:#E3E0D8;border-radius:8px">
        <div class="table-responsive">
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Kode</th><th>IF (kondisi)</th><th>THEN (kesimpulan)</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($rules as $rule)
                        <tr>
                            <td>{{ $rule->kode_rule }}</td>
                            <td>{{ $rule->kondisi }}</td>
                            <td>{{ $rule->kesimpulan_kode }} {{ $rule->conclusion?->nama_kesimpulan }}</td>
                            <td class="text-nowrap">
                                <a href="{{ route('admin.knowledge-base.rules.edit', $rule) }}">Ubah</a>
                                <form method="POST" action="{{ route('admin.knowledge-base.rules.destroy', $rule) }}" class="d-inline"
                                      onsubmit="return confirm('Hapus rule {{ $rule->kode_rule }}?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-link btn-sm p-0 ms-2" style="color:#9C3A2B">Hapus</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="4" class="text-muted">Belum ada rule.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
