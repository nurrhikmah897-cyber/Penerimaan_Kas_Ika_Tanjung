<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Masuk - Penerimaan Kas Ika Tanjung</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <style>
        * { box-sizing: border-box; }
        body { margin: 0; font-family: 'Plus Jakarta Sans', Arial, sans-serif; background: #F7F5F0; color: #222; font-size: 14px; }
        .bungkus { display: grid; grid-template-columns: 1fr 1fr; min-height: 100vh; }
        .kiri { background: #1F6B4A; color: #fff; padding: 56px; display: flex; flex-direction: column; justify-content: center; }
        .kiri h1 { font-size: 30px; margin: 0 0 6px; }
        .kiri .sub { font-size: 16px; opacity: .85; margin-bottom: 18px; }
        .kiri p { line-height: 1.6; opacity: .9; max-width: 420px; }
        .kanan { display: flex; align-items: center; justify-content: center; padding: 40px; }
        form { width: 100%; max-width: 380px; }
        form h2 { font-size: 22px; margin: 0 0 22px; }
        label { display: block; margin-bottom: 6px; font-weight: 500; }
        input[type=email], input[type=password] { width: 100%; padding: 10px 12px; border: 1px solid #D8D4CA; border-radius: 6px; margin-bottom: 16px; font: inherit; background: #fff; }
        button { width: 100%; background: #1F6B4A; color: #fff; border: 0; border-radius: 6px; padding: 11px; font: inherit; font-weight: 600; cursor: pointer; }
        .catatan { color: #777; font-size: 12px; margin-top: 16px; }
        .error { background: #F8E3DE; color: #9C3A2B; border-radius: 6px; padding: 10px 12px; margin-bottom: 16px; }
    </style>
</head>
<body>
    <div class="bungkus">
        <section class="kiri">
            <h1>Toko Ika Tanjung</h1>
            <div class="sub">Sistem Penerimaan Kas</div>
            <p>Sistem untuk mencatat transaksi, pembayaran, dan laporan kas toko.</p>
        </section>
        <section class="kanan">
            <form method="POST" action="{{ route('login.process') }}">
                @csrf
                <h2>Masuk</h2>

                @if ($errors->any())
                    <div class="error">{{ $errors->first() }}</div>
                @endif

                <label for="email">Email</label>
                <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus>

                <label for="password">Kata Sandi</label>
                <input id="password" type="password" name="password" required>

                <button type="submit">Masuk</button>
                <p class="catatan">Akun dibuat oleh Admin. Hubungi Admin jika lupa kata sandi.</p>
            </form>
        </section>
    </div>
</body>
</html>
