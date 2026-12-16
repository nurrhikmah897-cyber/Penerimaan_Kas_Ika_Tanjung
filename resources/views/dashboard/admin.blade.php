@extends('layouts.app')

@section('judul', 'Dashboard Admin')

@section('isi')

    <div class="ringkasan">
        @foreach ($ringkasan as $label => $nilai)
            <div class="kotak">
                <div class="label">{{ $label }}</div>
                <div class="nilai">{{ $nilai }}</div>
            </div>
        @endforeach
    </div>

    <div class="panel">
        <h2>Pengguna Terakhir</h2>
        <table>
            <tr><th>Nama</th><th>Email</th><th>Role</th></tr>
            @forelse ($penggunaTerakhir as $pengguna)
                <tr>
                    <td>{{ $pengguna->name }}</td>
                    <td>{{ $pengguna->email }}</td>
                    <td>{{ ucfirst($pengguna->role) }}</td>
                </tr>
            @empty
                <tr><td colspan="3" class="kosong">Belum ada pengguna.</td></tr>
            @endforelse
        </table>
    </div>
@endsection
