<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dashboard') - Penerimaan Kas Ika Tanjung</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', Arial, sans-serif; background: #F7F5F0; color: #222; font-size: 14px; }
        a { color: #1F6B4A; text-decoration: none; }
        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: 240px; background: #fff; border-right: 1px solid #E3E0D8; padding: 20px 16px; }
        .sidebar .toko { font-size: 17px; font-weight: 700; color: #1F6B4A; }
        .sidebar .sub { color: #777; font-size: 12px; margin: 2px 0 24px; }
        .sidebar a.menu { display: block; padding: 9px 10px; border-radius: 6px; color: #333; margin-bottom: 2px; }
        .sidebar a.menu.aktif { background: #EAF2ED; color: #1F6B4A; font-weight: 600; }
        .konten { margin-left: 240px; padding: 0 28px 32px; }
        .header { display: flex; justify-content: space-between; align-items: center; padding: 18px 0; border-bottom: 1px solid #E3E0D8; margin-bottom: 22px; }
        .header h1 { font-size: 21px; margin: 0; font-weight: 600; }
        .pengguna { color: #555; }
        button.keluar, button.utama { background: #1F6B4A; color: #fff; border: 0; border-radius: 6px; padding: 8px 16px; cursor: pointer; font: inherit; }
        button.keluar { background: #fff; color: #333; border: 1px solid #E3E0D8; margin-left: 12px; }
        .ringkasan { display: grid; grid-template-columns: repeat(4, 1fr); gap: 14px; margin-bottom: 22px; }
        .kotak { background: #fff; border: 1px solid #E3E0D8; border-radius: 8px; padding: 16px; }
        .kotak .label { color: #777; font-size: 12px; margin-bottom: 6px; }
        .kotak .nilai { font-size: 20px; font-weight: 700; }
        .panel { background: #fff; border: 1px solid #E3E0D8; border-radius: 8px; padding: 18px; }
        .panel h2 { font-size: 16px; margin: 0 0 14px; }
        table { width: 100%; border-collapse: collapse; }
        th { text-align: left; background: #F1EFE9; padding: 9px 10px; font-weight: 600; }
        td { padding: 9px 10px; border-top: 1px solid #ECE9E1; }
        .kanan { text-align: right; }
        .badge { display: inline-block; padding: 2px 9px; border-radius: 20px; font-size: 12px; }
        .badge.lunas { background: #E2F0E7; color: #1F6B4A; }
        .badge.pembayaran_sebagian { background: #FBF0D3; color: #8A6414; }
        .badge.belum_bayar { background: #F8E3DE; color: #9C3A2B; }
        .kosong { color: #888; padding: 14px 0; }
    </style>
</head>
<body>
    <aside class="sidebar">
        <div class="toko">Toko Ika Tanjung</div>
        <div class="sub">Sistem Penerimaan Kas</div>
        @php $role = auth()->user()->role; @endphp
        <a class="menu aktif" href="{{ route($role.'.dashboard') }}">Dashboard</a>
        @if ($role === 'admin')
            <a class="menu" href="#">Data Pengguna</a>
            <a class="menu" href="#">Knowledge Base</a>
            <a class="menu" href="#">Data Transaksi</a>
        @elseif ($role === 'kasir')
            <a class="menu" href="#">Data Transaksi</a>
            <a class="menu" href="#">Tambah Transaksi</a>
            <a class="menu" href="#">Riwayat Pembayaran</a>
        @else
            <a class="menu" href="#">Data Transaksi</a>
            <a class="menu" href="#">Laporan Penerimaan Kas</a>
            <a class="menu" href="#">Notifikasi WhatsApp</a>
        @endif
    </aside>

    <main class="konten">
        <div class="header">
            <h1>@yield('judul', 'Dashboard')</h1>
            <div>
                <span class="pengguna">{{ auth()->user()->name }} ({{ ucfirst(auth()->user()->role) }})</span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button class="keluar" type="submit">Keluar</button>
                </form>
            </div>
        </div>

        @yield('isi')
    </main>
</body>
</html>
