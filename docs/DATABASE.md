# Rancangan Database

## users
Pengguna sistem. Kolom utama: `id`, `name`, `email`, `password`,
`role` (admin/kasir/pemilik), `is_active`, timestamps.

## transactions
Transaksi penjualan. Kolom utama: `id`, `kode_transaksi` (unik),
`tanggal_transaksi`, `nama_pelanggan`, `no_whatsapp_pelanggan` (boleh
kosong), `keterangan`, `total_transaksi`, `status_pembayaran`
(belum_bayar/pembayaran_sebagian/lunas), `kesimpulan_kode` (P1-P12,
boleh kosong sebelum dihitung), `user_id` (kasir yang mencatat),
timestamps.

## payments
Pembayaran untuk satu transaksi, bisa lebih dari satu tahap. Kolom
utama: `id`, `transaction_id`, `user_id` (yang menerima pembayaran),
`tanggal_pembayaran`, `metode` (tunai/transfer/qris),
`jumlah_pembayaran`, timestamps.

Sisa pembayaran tidak disimpan sebagai kolom utama; dihitung dari
`total_transaksi` dikurangi jumlah seluruh `payments`.

## facts
Fakta Forward Chaining F1-F12. Kolom utama: `id`, `kode_fakta` (unik),
`nama_fakta`, `keterangan`, timestamps.

## conclusions
Hasil akhir P1-P12. Kolom utama: `id`, `kode_kesimpulan` (unik),
`nama_kesimpulan`, `keterangan`, timestamps.

## rules
Rule IF-THEN R1-R12. Kolom utama: `id`, `kode_rule` (unik),
`kondisi` (teks IF), `kesimpulan_kode` (mengarah ke conclusions),
`aktif`, timestamps.

## rule_conditions
Kondisi penyusun satu rule. Kolom utama: `id`, `rule_id`,
`kode_fakta` (mengarah ke facts), timestamps.

## whatsapp_notifications
Riwayat notifikasi ke Pemilik. Kolom utama: `id`, `transaction_id`,
`no_whatsapp_tujuan`, `isi_pesan`, `status` (terkirim/gagal),
`dikirim_pada`, timestamps.

## Relasi

- Satu user (kasir) mencatat banyak transactions.
- Satu transaction memiliki banyak payments.
- Satu user menerima banyak payments.
- Satu conclusion dipakai banyak rules dan transactions.
- Satu rule memiliki banyak rule_conditions.
- Satu fact dipakai banyak rule_conditions.
- Satu transaction memiliki banyak whatsapp_notifications.
