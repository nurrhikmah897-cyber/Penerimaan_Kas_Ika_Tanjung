@extends('layouts.app')

@section('judul', 'Knowledge Base')

@section('isi')
    <div class="d-flex gap-4 mb-3 small">
        <a href="{{ route('admin.knowledge-base.facts') }}"
           style="{{ request()->routeIs('admin.knowledge-base.facts') ? 'color:#116B45;font-weight:600;border-bottom:2px solid #116B45' : 'color:#555' }};padding-bottom:4px">Fakta (F1&ndash;F12)</a>
        <a href="{{ route('admin.knowledge-base.rules') }}"
           style="{{ request()->routeIs('admin.knowledge-base.rules*') ? 'color:#116B45;font-weight:600;border-bottom:2px solid #116B45' : 'color:#555' }};padding-bottom:4px">Rule IF&ndash;THEN</a>
        <a href="{{ route('admin.knowledge-base.conclusions') }}"
           style="{{ request()->routeIs('admin.knowledge-base.conclusions') ? 'color:#116B45;font-weight:600;border-bottom:2px solid #116B45' : 'color:#555' }};padding-bottom:4px">Hasil Akhir (P1&ndash;P12)</a>
    </div>

    <div class="card mb-3" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <h2 class="fs-6 fw-semibold mb-3">Daftar Fakta (F1&ndash;F12)</h2>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Kode</th><th>Fakta</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @foreach ($fakta as $f)
                        <tr><td>{{ $f->kode_fakta }}</td><td>{{ $f->nama_fakta }}</td><td class="text-muted">{{ $f->keterangan }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>

    <div class="card" id="hasil-akhir" style="border-color:#E3E0D8;border-radius:8px">
        <div class="card-body">
            <h2 class="fs-6 fw-semibold mb-3">Hasil Akhir (Kesimpulan)</h2>
            <table class="table table-sm align-middle mb-0">
                <thead><tr><th>Kode</th><th>Hasil Akhir</th><th>Keterangan</th></tr></thead>
                <tbody>
                    @foreach ($hasilAkhir as $h)
                        <tr><td>{{ $h->kode_kesimpulan }}</td><td>{{ $h->nama_kesimpulan }}</td><td class="text-muted">{{ $h->keterangan }}</td></tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
@endsection
