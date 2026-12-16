# Forward Chaining

Disusun dari tabel proposal: fakta F1-F12, kondisi sementara G1-G5, hasil akhir P1-P12, dan rule R1-R12.

## Fakta

| Kode | Fakta |
| --- | --- |
| F1 | Metode pembayaran tunai |
| F2 | Metode pembayaran transfer |
| F3 | Metode pembayaran QRIS |
| F4 | Pembayaran sebagian |
| F5 | Tidak ada pembayaran |
| F6 | Jumlah pembayaran = total transaksi |
| F7 | Jumlah pembayaran < total transaksi |
| F8 | Terdapat pembayaran sebelumnya |
| F9 | Total pembayaran terkumpul = total transaksi |
| F10 | Sisa pembayaran > 0 |
| F11 | Sisa pembayaran = 0 |
| F12 | Jumlah atau akumulasi pembayaran > total transaksi |

## Kondisi sementara

| Kode | Kondisi |
| --- | --- |
| G1 | Transaksi memiliki pembayaran |
| G2 | Pembayaran masih kurang |
| G3 | Pembayaran memenuhi total |
| G4 | Transaksi dibayar bertahap |
| G5 | Akumulasi pembayaran memenuhi total |

## Hasil akhir

| Kode | Hasil akhir |
| --- | --- |
| P1 | Lunas melalui tunai |
| P2 | Lunas melalui transfer |
| P3 | Lunas melalui QRIS |
| P4 | Pembayaran sebagian melalui tunai |
| P5 | Pembayaran sebagian melalui transfer |
| P6 | Pembayaran sebagian melalui QRIS |
| P7 | Belum ada pembayaran |
| P8 | Pembayaran bertahap melalui tunai, masih ada sisa |
| P9 | Pembayaran bertahap melalui transfer, masih ada sisa |
| P10 | Pembayaran bertahap melalui QRIS, masih ada sisa |
| P11 | Lunas setelah pembayaran bertahap |
| P12 | Pembayaran melebihi total transaksi |

## Rule IF-THEN

| Rule | IF | THEN |
| --- | --- | --- |
| R1 | IF metode pembayaran tunai dan jumlah pembayaran = total transaksi | P1 |
| R2 | IF metode pembayaran transfer dan jumlah pembayaran = total transaksi | P2 |
| R3 | IF metode pembayaran QRIS dan jumlah pembayaran = total transaksi | P3 |
| R4 | IF metode pembayaran tunai, jumlah pembayaran > 0 dan < total transaksi, serta tidak terdapat pembayaran sebelumnya | P4 |
| R5 | IF metode pembayaran transfer, jumlah pembayaran > 0 dan < total transaksi, serta tidak terdapat pembayaran sebelumnya | P5 |
| R6 | IF metode pembayaran QRIS, jumlah pembayaran > 0 dan < total transaksi, serta tidak terdapat pembayaran sebelumnya | P6 |
| R7 | IF tidak terdapat pembayaran pada transaksi | P7 |
| R8 | IF metode pembayaran tunai, terdapat pembayaran sebelumnya, dan akumulasi pembayaran < total transaksi | P8 |
| R9 | IF metode pembayaran transfer, terdapat pembayaran sebelumnya, dan akumulasi pembayaran < total transaksi | P9 |
| R10 | IF metode pembayaran QRIS, terdapat pembayaran sebelumnya, dan akumulasi pembayaran < total transaksi | P10 |
| R11 | IF terdapat pembayaran sebelumnya dan akumulasi pembayaran = total transaksi | P11 |
| R12 | IF jumlah atau akumulasi pembayaran > total transaksi | P12 |

Catatan: contoh penerapan di proposal perlu dicocokkan lagi dengan tabel ini sebelum dijadikan data seeder, karena kode rule dan kesimpulannya belum sinkron.
