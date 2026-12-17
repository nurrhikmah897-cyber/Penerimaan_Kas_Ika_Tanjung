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

    <div class="card" style="border-color:#E3E0D8;border-radius:8px;max-width:640px">
        <div class="card-body">
            <h2 class="fs-6 fw-semibold mb-3">{{ $rule ? 'Ubah Rule' : 'Tambah Rule' }}</h2>
            <form method="POST" action="{{ $rule ? route('admin.knowledge-base.rules.update', $rule) : route('admin.knowledge-base.rules.store') }}">
                @csrf
                @if ($rule) @method('PUT') @endif
                <div class="row g-3 mb-3">
                    <div class="col-md-4">
                        <label class="form-label small" for="kode_rule">Kode Rule</label>
                        <input class="form-control" id="kode_rule" name="kode_rule" value="{{ old('kode_rule', $rule->kode_rule ?? '') }}" placeholder="R13" required>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label small" for="kesimpulan_kode">THEN (kesimpulan)</label>
                        <select class="form-select" id="kesimpulan_kode" name="kesimpulan_kode" required>
                            @foreach ($hasilAkhir as $h)
                                <option value="{{ $h->kode_kesimpulan }}" @selected(old('kesimpulan_kode', $rule->kesimpulan_kode ?? '') === $h->kode_kesimpulan)>
                                    {{ $h->kode_kesimpulan }} {{ $h->nama_kesimpulan }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="mb-3">
                    <label class="form-label small" for="kondisi">IF (kondisi)</label>
                    <textarea class="form-control" id="kondisi" name="kondisi" rows="2" required>{{ old('kondisi', $rule->kondisi ?? '') }}</textarea>
                </div>
                <label class="form-label small">Fakta Penyusun</label>
                <div class="row mb-3">
                    @foreach ($fakta as $f)
                        <div class="col-md-6">
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" name="kode_fakta[]" value="{{ $f->kode_fakta }}"
                                       id="fakta-{{ $f->kode_fakta }}"
                                       @checked(in_array($f->kode_fakta, old('kode_fakta', $rule ? $rule->conditions->pluck('kode_fakta')->all() : [])))>
                                <label class="form-check-label small" for="fakta-{{ $f->kode_fakta }}">{{ $f->kode_fakta }} {{ $f->nama_fakta }}</label>
                            </div>
                        </div>
                    @endforeach
                </div>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="checkbox" name="aktif" value="1" id="aktif"
                           @checked(old('aktif', $rule->aktif ?? true))>
                    <label class="form-check-label small" for="aktif">Rule aktif</label>
                </div>
                <button class="btn text-white fw-semibold" style="background:#116B45" type="submit">Simpan</button>
                <a class="btn btn-outline-secondary" href="{{ route('admin.knowledge-base.rules') }}">Batal</a>
            </form>
        </div>
    </div>
@endsection
