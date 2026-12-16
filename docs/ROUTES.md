# Rencana Routes

## Umum
- `GET /login` — halaman login
- `POST /login` — proses login
- `POST /logout` — keluar
- `GET /dashboard` — diarahkan ke dashboard sesuai role

## Admin
- `GET /admin/dashboard`
- `resource /admin/users` — kelola pengguna
- `resource /admin/facts` — kelola fakta
- `resource /admin/rules` — kelola rule IF-THEN
- `resource /admin/conclusions` — kelola hasil akhir
- `GET /admin/transactions` — lihat transaksi

## Kasir
- `GET /kasir/dashboard`
- `resource /kasir/transactions` — kelola transaksi
- `POST /kasir/transactions/{transaction}/payments` — tambah pembayaran
- `GET /kasir/payments` — riwayat pembayaran

## Pemilik
- `GET /pemilik/dashboard`
- `GET /pemilik/transactions` — lihat transaksi
- `GET /pemilik/reports` — laporan penerimaan kas
- `GET /pemilik/reports/print` — cetak laporan
- `GET /pemilik/whatsapp-notifications` — riwayat notifikasi
