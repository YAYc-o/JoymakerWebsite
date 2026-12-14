| Role | Email | Password |

| Admin | `admin@joymaker.test` | `password` |
| Pabrik | `pabrik@joymaker.test` | `password` |
| Penjual | `penjual@joymaker.test` | `password` |
| Pelanggan | `pelanggan@joymaker.test` | `password` |
## Fitur Preorder Barang Khusus

Fitur preorder menggunakan tabel baru `preorders`. Setelah mengambil versi project terbaru, jalankan perintah berikut dari folder project:

```bash
php artisan migrate
php artisan storage:link
php artisan optimize:clear
```

Alur preorder: pelanggan mengirim spesifikasi dan memilih Penjual, Penjual menyetujui serta menetapkan harga, pelanggan mengunggah bukti DP 50%, Penjual memvalidasi dan meneruskan pesanan ke Pabrik, Pabrik memperbarui proses produksi dan pengiriman, Penjual mengonfirmasi penerimaan serta kesiapan barang, lalu pelanggan mengunggah bukti pelunasan dan Penjual menyelesaikan pesanan.

Bukti pembayaran berupa gambar JPG, PNG, atau format gambar lain yang didukung Laravel dengan ukuran maksimal 2 MB. Fitur ini mencatat bukti dan validasi pembayaran secara manual, bukan integrasi payment gateway.
