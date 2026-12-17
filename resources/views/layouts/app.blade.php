<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('judul', 'Dashboard') - Penerimaan Kas Ika Tanjung</title>
    <link rel="icon" href="{{ asset('images/logo-ika-tanjung.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', Arial, sans-serif; background: #F7F5F0; color: #222; font-size: 14px; }
        a { color: #116B45; text-decoration: none; }
        .sidebar { position: fixed; left: 0; top: 0; bottom: 0; width: 240px; background: #fff; border-right: 1px solid #E3E0D8; padding: 20px 16px; }
        .sidebar .toko { font-size: 15px; font-weight: 700; color: #222; }
        .sidebar .sub { color: #777; font-size: 12px; margin: 2px 0 24px; }
        .sidebar a.menu { display: block; padding: 9px 10px; border-radius: 6px; color: #333; margin-bottom: 2px; }
        .sidebar a.menu.aktif { background: #116B45; color: #fff; font-weight: 600; }
        .konten { margin-left: 240px; padding: 0 28px 32px; }
        .header { display: flex; justify-content: space-between; align-items: center; padding: 18px 0; border-bottom: 1px solid #E3E0D8; margin-bottom: 22px; }
        .header h1 { font-size: 21px; margin: 0; font-weight: 600; }
        .pengguna { color: #555; }
        button.keluar, button.utama { background: #116B45; color: #fff; border: 0; border-radius: 6px; padding: 8px 16px; cursor: pointer; font: inherit; }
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
        .sukses { background: #E2F0E7; color: #1F6B4A; border-radius: 6px; padding: 10px 12px; margin-bottom: 16px; }
        .error { background: #F8E3DE; color: #9C3A2B; border-radius: 6px; padding: 10px 12px; margin-bottom: 16px; }
        .filter { display: flex; gap: 10px; margin-bottom: 16px; flex-wrap: wrap; }
        .filter input, .filter select, .form input, .form select, .form textarea { padding: 9px 11px; border: 1px solid #D8D4CA; border-radius: 6px; font: inherit; background: #fff; }
        .form label { display: block; margin: 14px 0 6px; font-weight: 500; }
        .form input, .form select, .form textarea { width: 100%; }
        .tombol { display: inline-block; background: #116B45; color: #fff; border: 0; border-radius: 6px; padding: 9px 16px; cursor: pointer; font: inherit; font-weight: 600; }
        .tombol.putih { background: #fff; color: #333; border: 1px solid #E3E0D8; font-weight: 400; }
        .tombol.merah { background: #fff; color: #9C3A2B; border: 1px solid #E3B7AE; font-weight: 400; padding: 5px 10px; }
        .baris-atas { display: flex; justify-content: space-between; align-items: center; margin-bottom: 16px; }
        .dua-kolom { display: grid; grid-template-columns: 2fr 1fr; gap: 16px; align-items: start; }
        .detail td:first-child { color: #777; width: 180px; }
        .radio label { display: inline-block; margin-right: 16px; font-weight: 400; }
        .radio input { width: auto; }

        .topbar-mobile { display: none; }
        .overlay { display: none; }
        img { max-width: 100%; }
        .table-responsive { overflow-x: auto; -webkit-overflow-scrolling: touch; }
        .panel, .card { overflow-x: auto; }
        @media (max-width: 991.98px) {
            .ringkasan { grid-template-columns: repeat(2, 1fr); }
            .dua-kolom { grid-template-columns: 1fr; }
        }
        @media (max-width: 767.98px) {
            body { font-size: 14px; }
            .topbar-mobile {
                display: flex; align-items: center; gap: 12px;
                position: sticky; top: 0; z-index: 1030;
                background: #fff; border-bottom: 1px solid #E3E0D8;
                padding: 10px 16px;
            }
            .topbar-mobile img { width: 96px; height: auto; }
            .topbar-mobile .nama-toko { font-weight: 700; font-size: 14px; }
            .tombol-menu {
                margin-left: auto; background: #116B45; color: #fff; border: 0;
                border-radius: 6px; padding: 8px 14px; font: inherit; font-weight: 600; cursor: pointer;
            }
            .sidebar {
                width: 260px; max-width: 82vw; z-index: 1040;
                transform: translateX(-100%); transition: transform .25s ease;
                overflow-y: auto; box-shadow: 2px 0 12px rgba(0,0,0,.12);
            }
            .sidebar.terbuka { transform: translateX(0); }
            .overlay {
                display: block; position: fixed; inset: 0; z-index: 1035;
                background: rgba(0,0,0,.35); opacity: 0; pointer-events: none;
                transition: opacity .25s ease;
            }
            .overlay.terbuka { opacity: 1; pointer-events: auto; }
            .konten { margin-left: 0; padding: 0 16px 28px; }
            .header { flex-wrap: wrap; gap: 10px; padding: 14px 0; margin-bottom: 16px; }
            .header h1 { font-size: 19px; }
            .pengguna { font-size: 13px; }
            button.keluar { margin-left: 8px; padding: 7px 12px; }
            .ringkasan { grid-template-columns: repeat(2, 1fr); gap: 10px; }
            .kotak { padding: 13px; }
            .kotak .nilai { font-size: 17px; word-break: break-word; }
            .panel { padding: 14px; }
            .baris-atas { flex-wrap: wrap; gap: 10px; }
            .detail td:first-child { width: auto; }
            table { min-width: 560px; }
            .row > .col { flex: 0 0 50%; max-width: 50%; }
            .btn, .tombol { min-height: 40px; }
            input, select, textarea { font-size: 16px; }
        }
        @media (max-width: 400px) {
            .ringkasan { grid-template-columns: 1fr 1fr; }
            .kotak .nilai { font-size: 16px; }
        }
    </style>
</head>
<body>
    
    <div class="topbar-mobile">
        <img src="{{ asset('images/logo-ika-tanjung.svg') }}" alt="Logo Toko Ika Tanjung">
        <span class="nama-toko">Toko Ika Tanjung</span>
        <button class="tombol-menu" type="button" id="tombolMenu" aria-label="Buka menu">Menu</button>
    </div>
    <div class="overlay" id="overlayMenu"></div>
    <aside class="sidebar" id="sidebar">
        <img src="{{ asset('images/logo-ika-tanjung.svg') }}" alt="Logo Toko Ika Tanjung" style="width:170px;max-width:100%;height:auto;display:block;margin-bottom:6px">
        <div class="toko">Toko Ika Tanjung</div>
        <div class="sub">Desa Tanjung, Bajuin</div>
        @php $role = auth()->user()->role; @endphp
        @if ($role !== 'kasir')
            <a class="menu {{ request()->routeIs($role.'.dashboard') ? 'aktif' : '' }}" href="{{ route($role.'.dashboard') }}">Dashboard</a>
        @endif
        @if ($role === 'admin')
            <a class="menu {{ request()->routeIs('admin.users.*') ? 'aktif' : '' }}" href="{{ route('admin.users.index') }}">Data Pengguna</a>
            <div style="color:#888;font-size:12px;margin:16px 10px 6px">Knowledge Base</div>
            <a class="menu {{ request()->routeIs('admin.knowledge-base.facts') ? 'aktif' : '' }}" href="{{ route('admin.knowledge-base.facts') }}" style="padding-left:22px">Fakta</a>
            <a class="menu {{ request()->routeIs('admin.knowledge-base.rules*') ? 'aktif' : '' }}" href="{{ route('admin.knowledge-base.rules') }}" style="padding-left:22px">Rule IF-THEN</a>
            <a class="menu {{ request()->routeIs('admin.knowledge-base.conclusions') ? 'aktif' : '' }}" href="{{ route('admin.knowledge-base.conclusions') }}" style="padding-left:22px">Hasil Akhir</a>
            <a class="menu {{ request()->routeIs('admin.transactions.*') ? 'aktif' : '' }}" href="{{ route('admin.transactions.index') }}" style="margin-top:10px">Data Transaksi</a>
        @elseif ($role === 'kasir')
            <a class="menu {{ request()->routeIs('kasir.dashboard') ? 'aktif' : '' }}" href="{{ route('kasir.dashboard') }}">Transaksi &amp; Pembayaran</a>
            <a class="menu {{ request()->routeIs('kasir.transactions.create') ? 'aktif' : '' }}" href="{{ route('kasir.transactions.create') }}">Tambah Transaksi</a>
            <a class="menu {{ request()->routeIs('kasir.payments.index') ? 'aktif' : '' }}" href="{{ route('kasir.payments.index') }}">Riwayat Pembayaran</a>
        @else
            <a class="menu {{ request()->routeIs('pemilik.transactions.*') ? 'aktif' : '' }}" href="{{ route('pemilik.transactions.index') }}">Data Transaksi</a>
            <a class="menu {{ request()->routeIs('pemilik.report') ? 'aktif' : '' }}" href="{{ route('pemilik.report') }}">Laporan Penerimaan Kas</a>
            <a class="menu {{ request()->routeIs('pemilik.notifications*') ? 'aktif' : '' }}" href="{{ route('pemilik.notifications') }}">Notifikasi WhatsApp</a>
        @endif
        <div style="position:absolute;bottom:18px;left:16px;color:#888;font-size:12px">Kab. Tanah Laut, Kalsel</div>
    </aside>

    <main class="konten">
        <div class="header">
            <h1>@yield('judul', 'Dashboard')</h1>
            <div>
                <span class="pengguna">{{ auth()->user()->name }} <span class="badge" style="background:#F1EFE9;color:#555;border:1px solid #E3E0D8">{{ ucfirst(auth()->user()->role) }}</span></span>
                <form method="POST" action="{{ route('logout') }}" style="display:inline">
                    @csrf
                    <button class="keluar" type="submit">Keluar</button>
                </form>
            </div>
        </div>

        @if (session('sukses'))
            <div class="sukses">{{ session('sukses') }}</div>
        @endif
        @if (session('error'))
            <div class="error">{{ session('error') }}</div>
        @endif
        @if ($errors->any())
            <div class="error">{{ $errors->first() }}</div>
        @endif

        @yield('isi')
    </main>

<script>
    (function () {
        var sidebar = document.getElementById('sidebar');
        var overlay = document.getElementById('overlayMenu');
        var tombol = document.getElementById('tombolMenu');
        function tutup() { sidebar.classList.remove('terbuka'); overlay.classList.remove('terbuka'); }
        tombol.addEventListener('click', function () {
            sidebar.classList.toggle('terbuka');
            overlay.classList.toggle('terbuka');
        });
        overlay.addEventListener('click', tutup);
        sidebar.querySelectorAll('a.menu').forEach(function (a) { a.addEventListener('click', tutup); });
    })();
</script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
