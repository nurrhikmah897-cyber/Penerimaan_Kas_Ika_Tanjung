@extends('layouts.app')

@section('judul', 'Ubah Pengguna')

@section('isi')
    <form method="POST" action="{{ route('admin.users.update', $pengguna) }}">
        @csrf
        @method('PUT')
    <div class="card" style="border-color:#E3E0D8;border-radius:8px;max-width:560px">
        <div class="card-body">
            <div class="mb-3">
                <label class="form-label" for="name">Nama</label>
                <input class="form-control" id="name" name="name" value="{{ old('name', $pengguna->name ?? '') }}" required>
            </div>
            <div class="mb-3">
                <label class="form-label" for="email">Email</label>
                <input class="form-control" id="email" type="email" name="email" value="{{ old('email', $pengguna->email ?? '') }}" required>
            </div>
            <div class="row g-3 mb-3">
                <div class="col-md-6">
                    <label class="form-label" for="role">Role</label>
                    <select class="form-select" id="role" name="role" required>
                        @foreach (['admin' => 'Admin', 'kasir' => 'Kasir', 'pemilik' => 'Pemilik'] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(old('role', $pengguna->role ?? 'kasir') === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label" for="is_active">Status</label>
                    <select class="form-select" id="is_active" name="is_active" required>
                        <option value="1" @selected((string) old('is_active', isset($pengguna) ? (int) $pengguna->is_active : 1) === '1')>Aktif</option>
                        <option value="0" @selected((string) old('is_active', isset($pengguna) ? (int) $pengguna->is_active : 1) === '0')>Nonaktif</option>
                    </select>
                </div>
            </div>
            <div class="mb-3">
                <label class="form-label" for="password">Kata Sandi</label>
                <input class="form-control" id="password" type="password" name="password"
                       placeholder="{{ isset($pengguna) ? 'Kosongkan jika tidak diganti' : 'Minimal 6 karakter' }}"
                       @if (!isset($pengguna)) required @endif>
            </div>
            <button class="btn text-white fw-semibold" style="background:#116B45" type="submit">Simpan</button>
            <a class="btn btn-outline-secondary" href="{{ route('admin.users.index') }}">Batal</a>
        </div>
    </div>
    </form>
@endsection
