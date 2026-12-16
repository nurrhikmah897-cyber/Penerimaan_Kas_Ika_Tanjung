# Penerimaan Kas Ika Tanjung

Sistem penerimaan kas berbasis website untuk Toko Ika Tanjung, Desa Tanjung,
Bajuin, Tanah Laut. Sistem mencatat transaksi dan pembayaran, menentukan
kondisi pembayaran dengan metode Forward Chaining, dan mengirim notifikasi
WhatsApp kepada Pemilik.

## Pengguna

- **Admin** — mengelola pengguna dan Knowledge Base (fakta, rule IF-THEN,
  hasil akhir).
- **Kasir** — mencatat transaksi, pembayaran awal, dan pembayaran lanjutan.
- **Pemilik** — memantau transaksi, laporan penerimaan kas, dan notifikasi
  WhatsApp.

## Metode pembayaran

Tunai, transfer, QRIS, dan pembayaran sebagian/bertahap.

Kondisi pembayaran yang dihasilkan Forward Chaining: Belum Bayar,
Pembayaran Sebagian, Lunas, termasuk kesimpulan berkode P1-P12 dari
rule R1-R12. Rinciannya ada di `docs/FORWARD-CHAINING.md`.

## Teknologi rencana

- Laravel (PHP 8.3)
- MySQL
- Blade untuk tampilan
- Fonnte untuk notifikasi WhatsApp ke Pemilik

## Status

Struktur awal projek. Folder dan dokumen rancangan sudah disiapkan;
aplikasi Laravel-nya belum dibuat, jadi projek ini belum bisa dijalankan.

Urutan pengerjaan berikutnya:

1. Membuat aplikasi Laravel di folder ini.
2. Membuat migration dan model sesuai `docs/DATABASE.md`.
3. Membuat login dan pembatasan akses berdasarkan role.
4. Membuat halaman kasir, admin, lalu pemilik.
5. Menghubungkan Forward Chaining dan notifikasi WhatsApp.

## Dokumen

- `docs/STRUKTUR-PROJEK.md` — susunan folder dan pembagian halaman.
- `docs/DATABASE.md` — rancangan tabel dan relasi.
- `docs/FORWARD-CHAINING.md` — fakta F1-F12, kondisi sementara G1-G5,
  rule R1-R12, dan hasil akhir P1-P12.
- `docs/ROUTES.md` — rencana alamat halaman berdasarkan role.
