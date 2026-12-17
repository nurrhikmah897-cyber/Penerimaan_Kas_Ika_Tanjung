@extends('layouts.app')

@section('judul', 'Data Pengguna')

@section('isi')
    <div class="row g-3 align-items-start">
        <div class="col-md-8">
            <form method="GET" action="{{ route('admin.users.index') }}" class="row g-2 mb-3 align-items-center">
                <div class="col-md-6">
                    <input class="form-control" type="search" name="cari" value="{{ request('cari') }}"
                           placeholder="Cari nama atau email">
                </div>
                <div class="col-md-3">
                    <select class="form-select" name="role" onchange="this.form.submit()">
                        <option value="">Semua Role</option>
                        @foreach (['admin' => 'Admin', 'kasir' => 'Kasir', 'pemilik' => 'Pemilik'] as $nilai => $label)
                            <option value="{{ $nilai }}" @selected(request('role') === $nilai)>{{ $label }}</option>
                        @endforeach
                    </select>
                </div>
            </form>

            <div class="card" style="border-color:#E3E0D8;border-radius:8px">
                <div class="table-responsive">
                    <table class="table table-sm align-middle mb-0">
                        <thead>
                            <tr><th>Nama</th><th>Email</th><th>Role</th><th>Status</th><th>Aksi</th></tr>
                        </thead>
                        <tbody>
                            @forelse ($pengguna as $p)
                                <tr>
                                    <td>{{ $p->name }}</td>
                                    <td>{{ $p->email }}</td>
                                    <td><span class="badge" style="background:#F1EFE9;color:#555;border:1px solid #E3E0D8">{{ ucfirst($p->role) }}</span></td>
                                    <td>
                                        <span class="badge" style="background:{{ $p->is_active ? '#E2F0E7' : '#F8E3DE' }};color:{{ $p->is_active ? '#116B45' : '#9C3A2B' }}">
                                            {{ $p->is_active ? 'Aktif' : 'Nonaktif' }}
                                        </span>
                                    </td>
                                    <td class="text-nowrap">
                                        <a href="{{ route('admin.users.edit', $p) }}">Ubah</a>
                                        <form method="POST" action="{{ route('admin.users.destroy', $p) }}" class="d-inline"
                                              onsubmit="return confirm('Hapus pengguna {{ $p->name }}?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-link btn-sm p-0 ms-2" style="color:#9C3A2B">Hapus</button>
                                        </form>
                                    </td>
                                </tr>
                            @empty
                                <tr><td colspan="5" class="text-muted">Tidak ada pengguna yang cocok.</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <div class="col-md-4">
            <div class="text-end mb-3">
                <a class="btn text-white fw-semibold" style="background:#116B45" href="{{ route('admin.users.index') }}">+ Tambah Pengguna</a>
            </div>
            <div class="card" style="border-color:#E3E0D8;border-radius:8px">
                <div class="card-body">
                    <h2 class="fs-6 fw-semibold mb-3">Tambah Pengguna</h2>
                    <form method="POST" action="{{ route('admin.users.store') }}">
                        @csrf
                        <input type="hidden" name="is_active" value="1">
                        <div class="mb-3">
                            <label class="form-label small" for="name">Nama</label>
                            <input class="form-control" id="name" name="name" value="{{ old('name') }}"
                                   placeholder="Masukkan nama lengkap" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small" for="email">Email</label>
                            <input class="form-control" id="email" type="email" name="email" value="{{ old('email') }}"
                                   placeholder="nama@tokoikatanjung.id" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small" for="password">Kata Sandi</label>
                            <input class="form-control" id="password" type="password" name="password"
                                   placeholder="Minimal 6 karakter" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label small" for="role">Role</label>
                            <select class="form-select" id="role" name="role" required>
                                @foreach (['kasir' => 'Kasir', 'admin' => 'Admin', 'pemilik' => 'Pemilik'] as $nilai => $label)
                                    <option value="{{ $nilai }}" @selected(old('role', 'kasir') === $nilai)>{{ $label }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="d-flex gap-2">
                            <button class="btn text-white fw-semibold flex-grow-1" style="background:#116B45" type="submit">Simpan</button>
                            <a class="btn btn-outline-secondary flex-grow-1" href="{{ route('admin.users.index') }}">Batal</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
