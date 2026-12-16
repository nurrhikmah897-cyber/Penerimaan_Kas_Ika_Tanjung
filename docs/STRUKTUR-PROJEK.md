# Struktur Projek

```text
Penerimaan_Kas_Ika_Tanjung/
|-- app/
|   |-- Http/Controllers/
|   |   |-- Admin/       Pengguna dan Knowledge Base
|   |   |-- Kasir/       Transaksi dan pembayaran
|   |   `-- Pemilik/     Laporan dan notifikasi
|   |-- Models/          User, Transaction, Payment, Fact, Rule,
|   |                    RuleCondition, Conclusion, WhatsappNotification
|   `-- Services/        ForwardChainingService dan
|                        WhatsappNotificationService
|-- database/
|   |-- migrations/
|   `-- seeders/         Data awal fakta, rule, dan hasil akhir
|-- docs/                Dokumen rancangan projek ini
|-- resources/views/
|   |-- auth/            Login
|   |-- admin/
|   |-- kasir/
|   |-- pemilik/
|   `-- layouts/
`-- routes/
```

Folder di atas disiapkan sebagai penanda struktur. Isi aplikasi Laravel
(controller, model, migration, dan tampilan) dibuat bertahap mengikuti
urutan di README.

## Pembagian halaman

### Admin
- Dashboard
- Data Pengguna
- Knowledge Base: Fakta, Rule IF-THEN, Hasil Akhir
- Data Transaksi (lihat saja)

### Kasir
- Dashboard
- Data Transaksi
- Tambah Transaksi
- Detail Transaksi dan Tambah Pembayaran
- Riwayat Pembayaran

### Pemilik
- Dashboard
- Data Transaksi (lihat saja)
- Laporan Penerimaan Kas
- Notifikasi WhatsApp

Tampilan memakai hijau tua solid #1F6B4A, latar krem #F7F5F0, dan font
Plus Jakarta Sans, tanpa gradient dan tanpa emoji.
