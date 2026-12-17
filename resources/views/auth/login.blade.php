<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Penerimaan Kas Ika Tanjung</title>
    <link rel="icon" href="{{ asset('images/logo-ika-tanjung.svg') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        html, body { height: 100%; }
        body { font-family: 'Plus Jakarta Sans', Arial, sans-serif; background: #F7F5F0; color: #222; }
        .panel-kiri { background: #116B45; color: #fff; height: 100dvh; overflow: hidden; padding: 36px 42px; display: flex; flex-direction: column; }
        .panel-kiri .atas, .panel-kiri .bawah { font-size: 13px; opacity: .92; }
        .panel-kiri .tengah { margin-top: auto; margin-bottom: auto; max-width: 430px; }
        .panel-kiri .kecil { font-size: 14px; margin-bottom: 8px; }
        .panel-kiri h1 { font-size: 27px; font-weight: 700; margin-bottom: 14px; }
        .panel-kiri p { font-size: 14px; line-height: 1.65; opacity: .94; }
        .panel-kanan { height: 100dvh; overflow: hidden; display: flex; align-items: center; justify-content: center; padding: 32px; }
        .kartu-login { width: 100%; max-width: 390px; border: 1px solid #ECE9E1; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,.05); }
        .kartu-login .card-body { padding: 30px; }
        .kartu-login h2 { font-size: 21px; font-weight: 700; margin-bottom: 22px; }
        .form-label { font-size: 13px; font-weight: 500; }
        .form-control { font-size: 14px; padding: 9px 12px; border-color: #DDD9CF; border-radius: 7px; }
        .form-control:focus { border-color: #116B45; box-shadow: 0 0 0 .2rem rgba(17,107,69,.15); }
        .btn-masuk { background: #116B45; border-color: #116B45; color: #fff; font-weight: 600; padding: 10px; border-radius: 7px; }
        .btn-masuk:hover { background: #0D5A3A; border-color: #0D5A3A; color: #fff; }
        .catatan { color: #777; font-size: 12px; line-height: 1.6; margin-top: 18px; }
        @media (max-width: 767.98px) {
            body { height: 100dvh; overflow: hidden; }
            .container-fluid, .row { height: 100dvh; }
            .panel-kiri { height: auto; flex: 0 0 auto; padding: 22px 22px 20px; justify-content: flex-start; }
            .panel-kiri .atas, .panel-kiri .bawah { font-size: 12px; }
            .panel-kiri .bawah { margin-top: 18px; }
            .panel-kiri .kotak-logo { margin-top: 18px !important; padding: 8px 12px !important; }
            .panel-kiri .kotak-logo img { width: 140px !important; }
            .panel-kiri .tengah { margin: 20px 0 0; }
            .panel-kiri .kecil { font-size: 13px; margin-bottom: 6px; }
            .panel-kiri h1 { font-size: 22px; margin-bottom: 10px; }
            .panel-kiri p { font-size: 13px; line-height: 1.65; margin-bottom: 0; }
            .panel-kanan { height: auto; flex: 1 1 auto; padding: 20px 16px; align-items: center; }
            .kartu-login .card-body { padding: 22px; }
            .kartu-login h2 { margin-bottom: 16px; }
            .form-control { font-size: 16px; }
        }
    </style>
</head>
<body>
    <div class="container-fluid p-0">
        <div class="row g-0">
            <section class="col-md-6 panel-kiri">
                <div class="atas">Desa Tanjung, Bajuin, Tanah Laut</div>
                <div class="kotak-logo" style="background:#fff;border-radius:10px;padding:14px 18px;width:fit-content;margin-top:26px"><img src="{{ asset('images/logo-ika-tanjung.svg') }}" alt="Logo Toko Ika Tanjung" style="width:230px;max-width:100%;height:auto;display:block"></div>
                <div class="tengah">
                    <div class="kecil">Sistem Penerimaan Kas</div>
                    <h1>Toko Ika Tanjung</h1>
                    <p>Sistem ini digunakan untuk mencatat transaksi penjualan, memantau pembayaran bertahap, serta menyusun laporan penerimaan kas toko.</p>
                </div>
                <div class="bawah">Kalimantan Selatan</div>
            </section>

            <section class="col-md-6 panel-kanan">
                <div class="card kartu-login">
                    <div class="card-body">
                        <h2>Masuk</h2>

                        @if ($errors->any())
                            <div class="alert alert-danger py-2" role="alert">{{ $errors->first() }}</div>
                        @endif

                        <form method="POST" action="{{ route('login.process') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label" for="email">Email</label>
                                <input class="form-control" id="email" type="email" name="email"
                                       value="{{ old('email') }}" placeholder="nama@tokoikatanjung.id" required autofocus>
                            </div>
                            <div class="mb-3">
                                <label class="form-label" for="password">Kata Sandi</label>
                                <input class="form-control" id="password" type="password" name="password"
                                       placeholder="Masukkan kata sandi" required>
                            </div>
                            <button class="btn btn-masuk w-100" type="submit">Masuk</button>
                            <p class="catatan mb-0">Akun dibuat oleh Admin. Hubungi Admin jika lupa kata sandi.</p>
                        </form>
                    </div>
                </div>
            </section>
        </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
